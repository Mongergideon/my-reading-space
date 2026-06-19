import os
import json
import re
import datetime
import asyncio
import time
from typing import Optional, List, Dict, Any

# ─────────────────────────────────────────────────────────────────────────────
# Optional image stack
# ─────────────────────────────────────────────────────────────────────────────
HAVE_MATPLOTLIB = False
plt = None

try:
    import matplotlib
    matplotlib.use("Agg")
    import matplotlib.pyplot as plt  # type: ignore
    HAVE_MATPLOTLIB = True
except Exception:
    HAVE_MATPLOTLIB = False
    plt = None

try:
    import pdfplumber
except ImportError:
    pdfplumber = None

try:
    import pypdfium2 as pdfium
except ImportError:
    pdfium = None

try:
    from pptx import Presentation
except ImportError:
    Presentation = None

try:
    from docx import Document
except ImportError:
    Document = None

from google import genai
from google.genai import types
from pydantic import BaseModel


# ─── Pydantic Models ──────────────────────────────────────────────────────
class Question(BaseModel):
    section: str
    question_text: str
    option_A: str
    option_B: str
    option_C: str
    option_D: str
    correct_answer: str
    explanation: str
    difficulty: str
    needs_image: bool
    image_prompt: Optional[str] = None


class QuestionList(BaseModel):
    questions: List[Question]


# ─── Config ───────────────────────────────────────────────────────────────
COURSES: Dict[str, str] = {
    "CHM 102": "Organic Chemistry II",
    "PHY 102": "General Physics II",
    "MTH 102": "General Mathematics II",
    "COS 102": "Problem Solving & Algorithms",
    "COS 104": "Computer Hardware",
    "COS 106": "Computer Applications",
    "GNS 104": "Use of English II",
}

SOURCE_DIR = r"C:\Users\payha\OneDrive\Desktop\school"
PUBLIC_IMG_DIR = r"c:\xampp\htdocs\my-reading-space\public\images\questions"
OUTPUT_DIR = r"c:\xampp\htdocs\my-reading-space\database\seeders\data"

os.makedirs(PUBLIC_IMG_DIR, exist_ok=True)
os.makedirs(OUTPUT_DIR, exist_ok=True)

CUTOFF_DATE = datetime.datetime(2026, 4, 1).timestamp()
BATCH_SIZE = 100
TOTAL_TARGET = 1000
MAX_RETRIES = 6
MODEL_NAME = "gemini-2.5-flash"


# ─── Helpers ───────────────────────────────────────────────────────────────
def safe_print(msg: str) -> None:
    print(msg, flush=True)


def load_api_keys() -> List[str]:
    keys: List[str] = []

    raw = os.environ.get("GEMINI_API_KEYS", "").strip()
    if raw:
        keys.extend([k.strip() for k in raw.split(",") if k.strip()])

    if not keys:
        for i in range(1, 8):
            k = os.environ.get(f"GEMINI_API_KEY_{i}", "").strip()
            if k:
                keys.append(k)

    if not keys:
        k = os.environ.get("GEMINI_API_KEY", "").strip()
        if k:
            keys.append(k)

    if not keys:
        safe_print("Enter your Gemini API keys one per line. Press Enter on a blank line to finish.")
        while True:
            k = input(f"API key {len(keys) + 1}: ").strip()
            if not k:
                break
            keys.append(k)

    return keys


def get_retry_delay_seconds(exc: Exception, fallback: int = 60) -> int:
    msg = str(exc)

    patterns = [
        r"Please retry in ([0-9.]+)s",
        r"retryDelay['\"]?: ['\"]?([0-9.]+)s",
        r"retry after ([0-9.]+)s",
    ]

    for pattern in patterns:
        m = re.search(pattern, msg, flags=re.IGNORECASE)
        if m:
            try:
                return max(1, int(float(m.group(1))))
            except Exception:
                pass

    return fallback


def is_quota_error(exc: Exception) -> bool:
    msg = str(exc).lower()
    return any(
        token in msg
        for token in [
            "resource_exhausted",
            "quota exceeded",
            "rate limit",
            "rate-limited",
            "429",
            "too many requests",
            "generate_content_free_tier_requests",
        ]
    )


def is_unavailable_error(exc: Exception) -> bool:
    msg = str(exc).lower()
    return any(
        token in msg
        for token in [
            "503",
            "unavailable",
            "high demand",
            "service unavailable",
        ]
    )


def atomic_write_json(path: str, data: Any) -> None:
    tmp_path = f"{path}.tmp"
    with open(tmp_path, "w", encoding="utf-8") as f:
        json.dump(data, f, indent=2, ensure_ascii=False)
    os.replace(tmp_path, path)


def load_existing_questions(path: str) -> List[Dict[str, Any]]:
    if not os.path.exists(path):
        return []

    try:
        if os.path.getsize(path) == 0:
            return []

        with open(path, "r", encoding="utf-8") as f:
            data = json.load(f)

        if isinstance(data, list):
            return data
        return []
    except Exception:
        return []


def course_output_path(course: str) -> str:
    return os.path.join(OUTPUT_DIR, f"{course.replace(' ', '')}.json")


def course_matches_file(course: str, filepath: str) -> bool:
    upper_path = filepath.upper()
    course_code = course.replace(" ", "").upper()
    course_name = course.upper()
    return course_code in upper_path or course_name in upper_path


# ─── Text Extraction ──────────────────────────────────────────────────────
def extract_text(filepath: str) -> str:
    text = ""
    ext = filepath.lower().split(".")[-1]

    try:
        if ext == "pdf":
            if pdfium is not None:
                try:
                    pdf = pdfium.PdfDocument(filepath)
                    for page in pdf:
                        textpage = page.get_textpage()
                        extracted = textpage.get_text_bounded()
                        if extracted:
                            text += extracted + "\n"
                except Exception:
                    if pdfplumber is not None:
                        with pdfplumber.open(filepath) as pdf:
                            for page in pdf.pages:
                                extracted = page.extract_text()
                                if extracted:
                                    text += extracted + "\n"
            elif pdfplumber is not None:
                with pdfplumber.open(filepath) as pdf:
                    for page in pdf.pages:
                        extracted = page.extract_text()
                        if extracted:
                            text += extracted + "\n"

        elif ext == "pptx" and Presentation is not None:
            prs = Presentation(filepath)
            for slide in prs.slides:
                for shape in slide.shapes:
                    if hasattr(shape, "text"):
                        text += shape.text + "\n"

        elif ext == "docx" and Document is not None:
            doc = Document(filepath)
            for para in doc.paragraphs:
                text += para.text + "\n"

        elif ext == "txt":
            with open(filepath, "r", encoding="utf-8", errors="ignore") as f:
                text = f.read()

    except Exception as e:
        safe_print(f"  [ERROR] Reading {filepath}: {e}")

    return text


# ─── Placeholder Image Generator ──────────────────────────────────────────
def generate_placeholder_image(course: str, q_id: int, prompt: str) -> Optional[str]:
    if not HAVE_MATPLOTLIB or plt is None:
        return None

    filename = f"{course.replace(' ', '')}_AI_{q_id}.png"
    filepath = os.path.join(PUBLIC_IMG_DIR, filename)

    try:
        plt.figure(figsize=(6, 4))
        wrapped = "\n".join(
            [prompt[i:i + 40] for i in range(0, min(len(prompt), 200), 40)]
        )
        plt.text(0.5, 0.5, f"AI Image:\n{wrapped}", size=11, ha="center", va="center")
        plt.axis("off")
        plt.tight_layout()
        plt.savefig(filepath)
        plt.close()
        return f"images/questions/{filename}"
    except Exception as e:
        safe_print(f"  [WARN] Could not generate placeholder image for {course}: {e}")
        return None


def build_prompt(course: str, chunk: str) -> str:
    return f"""You are an academic question generator for Nigerian university students.

Read the material below and generate exactly {BATCH_SIZE} high-quality MCQs.

RULES:
- Questions must test real understanding, NOT fill-in-the-blank guessing.
- 4 options (A, B, C, D) per question, only one correct.
- Distractors must be plausible — related terms, common misconceptions, close-but-wrong values.
- Mix question types: definition, application, calculation, comparison, "which of the following", "what is the result of".
- Difficulty spread: ~30% easy, ~50% medium, ~20% hard.
- Short 1-2 sentence explanation for each correct answer.
- If a question involves a structure, diagram, graph, circuit, or process, set needs_image=true and write a clear image_prompt describing what to render.

Return valid JSON only.

Course: {course}
Material:
\"\"\"
{chunk[:35000]}
\"\"\"
"""


def extract_json_text(raw: str) -> str:
    raw = raw.strip()

    if raw.startswith("```"):
        raw = re.sub(r"^```(?:json)?\s*", "", raw.strip(), flags=re.IGNORECASE)
        raw = re.sub(r"\s*```$", "", raw.strip())

    # Try to isolate the first JSON object/array if there is extra text
    first_obj = raw.find("{")
    last_obj = raw.rfind("}")
    if first_obj != -1 and last_obj != -1 and last_obj > first_obj:
        raw = raw[first_obj:last_obj + 1]

    return raw.strip()


# ─── Batch Fetch ───────────────────────────────────────────────────────────
async def fetch_batch(client, course: str, chunk: str, batch_num: int, total_batches: int) -> List[Dict[str, Any]]:
    prompt = build_prompt(course, chunk)

    for attempt in range(1, MAX_RETRIES + 1):
        try:
            response = await client.aio.models.generate_content(
                model=MODEL_NAME,
                contents=prompt,
                config=types.GenerateContentConfig(
                    response_mime_type="application/json",
                    response_schema=QuestionList,
                    temperature=0.2,
                ),
            )

            parsed = getattr(response, "parsed", None)

            if parsed is not None:
                if isinstance(parsed, QuestionList):
                    questions = [q.model_dump() for q in parsed.questions]
                elif isinstance(parsed, dict):
                    questions = parsed.get("questions", [])
                else:
                    questions = getattr(parsed, "questions", [])
                    if isinstance(questions, list):
                        questions = [
                            q.model_dump() if hasattr(q, "model_dump") else q
                            for q in questions
                        ]
                    else:
                        questions = []
            else:
                raw = extract_json_text(response.text or "")
                data = json.loads(raw)
                questions = data.get("questions", [])

            if not questions:
                raise ValueError("Model returned no questions")

            safe_print(f"  [{course}] Batch {batch_num}/{total_batches} ✅ — {len(questions)} questions")
            return questions

        except json.JSONDecodeError as e:
            safe_print(f"  [{course}] Batch {batch_num} ❌ Bad JSON attempt {attempt}/{MAX_RETRIES}: {e}")
            if attempt < MAX_RETRIES:
                await asyncio.sleep(min(30, attempt * 5))
            else:
                return []

        except Exception as e:
            if is_quota_error(e):
                delay = get_retry_delay_seconds(e, fallback=60)
                raise RuntimeError(f"QUOTA:{delay}:{e}") from e

            wait = min(120, attempt * 15) if is_unavailable_error(e) else min(60, attempt * 5)

            safe_print(f"  [{course}] Batch {batch_num} ❌ Attempt {attempt}/{MAX_RETRIES}: {e}")

            if attempt < MAX_RETRIES:
                safe_print(f"  Retrying in {wait}s...")
                await asyncio.sleep(wait)
            else:
                safe_print(f"  [{course}] Batch {batch_num} — max retries hit, skipping.")
                return []

    return []


# ─── Per-Course Worker ────────────────────────────────────────────────────
async def generate_course(course_index: int, api_key: str, course: str, text: str) -> tuple[str, int]:
    safe_print(f"\n{'=' * 50}")
    safe_print(f"  STARTING: {course} — {COURSES[course]}")
    safe_print(f"{'=' * 50}")

    if len(text) < 100:
        text = (
            f"Introduction to {course} — {COURSES[course]}. "
            f"This course covers core university-level concepts in {COURSES[course]}. "
        ) * 60

    out_path = course_output_path(course)
    final_questions = load_existing_questions(out_path)

    if final_questions:
        safe_print(f"  [{course}] Resuming from existing file with {len(final_questions)} saved questions.")
    else:
        safe_print(f"  [{course}] No usable saved file found. Starting fresh.")

    start_batch = (len(final_questions) // BATCH_SIZE) + 1
    total_batches = TOTAL_TARGET // BATCH_SIZE

    if start_batch > total_batches:
        safe_print(f"  [{course}] Already complete. Nothing to do.")
        return course, len(final_questions)

    client = genai.Client(api_key=api_key)

    batch_num = start_batch
    while batch_num <= total_batches:
        start = ((batch_num - 1) * 3500) % max(1, len(text))
        chunk = text[start:] + text[:start]

        try:
            questions = await fetch_batch(client, course, chunk, batch_num, total_batches)

            if not questions:
                safe_print(f"  [{course}] Batch {batch_num} produced no questions. Retrying later...")
                await asyncio.sleep(60)
                continue

            for q in questions:
                img_path = None
                if q.get("needs_image") and q.get("image_prompt"):
                    img_path = generate_placeholder_image(
                        course, len(final_questions), q["image_prompt"]
                    )

                final_questions.append(
                    {
                        "section": q.get("section", "General"),
                        "question_text": q.get("question_text", ""),
                        "option_A": q.get("option_A", ""),
                        "option_B": q.get("option_B", ""),
                        "option_C": q.get("option_C", ""),
                        "option_D": q.get("option_D", ""),
                        "correct_answer": q.get("correct_answer", "A"),
                        "explanation": q.get("explanation", ""),
                        "difficulty": q.get("difficulty", "medium"),
                        "image_path": img_path,
                    }
                )

            atomic_write_json(out_path, final_questions)
            safe_print(f"  [{course}] Saved progress: {len(final_questions)} questions → {out_path}")
            batch_num += 1

        except RuntimeError as e:
            msg = str(e)

            if msg.startswith("QUOTA:"):
                try:
                    _, delay_str, raw_err = msg.split(":", 2)
                    delay = int(delay_str)
                except Exception:
                    delay = 60
                    raw_err = msg

                safe_print(f"  [{course}] Quota hit.")
                safe_print(f"  [{course}] Gemini says retry after about {delay}s.")
                safe_print(f"  [{course}] Error: {raw_err}")
                safe_print(f"  [{course}] Waiting before retrying the same batch...")
                await asyncio.sleep(delay)
                continue

            safe_print(f"  [{course}] Unexpected runtime error: {e}")
            await asyncio.sleep(5)

        except Exception as e:
            safe_print(f"  [{course}] Batch {batch_num} failed unexpectedly: {e}")
            await asyncio.sleep(5)

    safe_print(f"\n  ✅ {course} DONE — {len(final_questions)} questions → {out_path}")
    return course, len(final_questions)


# ─── Main ─────────────────────────────────────────────────────────────────
async def main():
    api_keys = load_api_keys()

    if len(api_keys) < len(COURSES):
        safe_print(f"Loaded {len(api_keys)} API key(s). You have {len(COURSES)} courses.")
        safe_print("Each course will use a key in order, and keys will repeat if there are fewer keys than courses.")
    else:
        safe_print(f"Loaded {len(api_keys)} API key(s).")

    safe_print("\nScanning files modified since April 1, 2026...")
    course_texts = {c: "" for c in COURSES}

    for root, dirs, files in os.walk(SOURCE_DIR):
        for file in files:
            filepath = os.path.join(root, file)
            try:
                if os.path.getmtime(filepath) >= CUTOFF_DATE:
                    for course in COURSES:
                        if course_matches_file(course, filepath):
                            safe_print(f"  Extracting: {file} → {course}")
                            course_texts[course] += extract_text(filepath) + "\n"
                            break
            except Exception:
                pass

    safe_print(f"\nLaunching {len(COURSES)} courses at the same time...\n")
    start_time = time.time()

    course_list = list(COURSES.keys())
    tasks = []
    for idx, course in enumerate(course_list):
        api_key = api_keys[idx % len(api_keys)]
        tasks.append(generate_course(idx, api_key, course, course_texts[course]))

    results = await asyncio.gather(*tasks)

    elapsed = time.time() - start_time
    safe_print(f"\n{'=' * 50}")
    safe_print(f"  ALL DONE in {elapsed:.1f} seconds ({elapsed / 60:.1f} mins)")
    safe_print(f"{'=' * 50}")

    for course, count in results:
        safe_print(f"  {course}: {count} questions")


if __name__ == "__main__":
    asyncio.run(main())