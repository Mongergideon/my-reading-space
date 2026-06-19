# Monger Reading Space

A free, open-source MCQ practice platform built for university students. Students can practise multiple-choice questions from their own course materials, get instant feedback with explanations, and track their performance over time. No account or sign-up is required.

Built by Monger Gideon — [mongergideontech.space](https://mongergideontech.space)

---

## Table of Contents

1. [How It Works](#how-it-works)
2. [Requirements](#requirements)
3. [Installation](#installation)
4. [Configuration](#configuration)
5. [Adding Your Own Courses](#adding-your-own-courses)
6. [Generating Questions with AI](#generating-questions-with-ai)
7. [Files You Will Edit](#files-you-will-edit)
8. [Project Structure](#project-structure)

---

## How It Works

Students visit the site, pick a course, choose a topic section and difficulty level, then answer a set of MCQs against a countdown timer. When they submit, they get a scored results page showing which questions they got right or wrong along with an explanation for each answer. A personal dashboard tracks average score, best score, and total questions answered per course over time. Identity is handled through a browser cookie — nothing is stored beyond that.

---

## Requirements

- XAMPP (Apache + MySQL) or any PHP + MySQL environment
- PHP 8.2 or higher
- Composer
- Python 3.10 or higher (only needed to generate questions with AI)

---

## Installation

### Step 1 — Clone the repository

Place the project inside your XAMPP `htdocs` folder:

```bash
git clone https://github.com/Mongergideon/my-reading-space.git C:/xampp/htdocs/my-reading-space
cd C:/xampp/htdocs/my-reading-space
```

### Step 2 — Install PHP dependencies

```bash
composer install
```

### Step 3 — Create the database

Open phpMyAdmin at `http://localhost/phpmyadmin` and create a new database. Name it whatever you want (e.g. `my_reading_space`).

### Step 4 — Copy the environment file

```bash
cp .env.example .env
```

Open `.env` and update the following values:

```env
APP_NAME="Monger Reading Space"
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_reading_space
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5 — Generate the application key

```bash
php artisan key:generate
```

### Step 6 — Run the migrations

This creates all the required database tables:

```bash
php artisan migrate
```

> Do not run `--seed` yet. You must add your course data first. See [Adding Your Own Courses](#adding-your-own-courses).

### Step 7 — Start the server

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

---

## Configuration

All environment configuration lives in `.env`. The values you are most likely to change:

| Key | What it controls |
|---|---|
| `APP_NAME` | The application name shown in the browser tab |
| `APP_URL` | The base URL of the app |
| `DB_DATABASE` | The name of your MySQL database |
| `DB_USERNAME` | Your MySQL username (default: `root`) |
| `DB_PASSWORD` | Your MySQL password (default: empty for XAMPP) |
| `SESSION_LIFETIME` | How long (minutes) before a session expires |

---

## Adding Your Own Courses

Courses are not pre-configured. You define the courses yourself, then supply a JSON file of questions for each one.

### Step 1 — Register your courses in the seeder

Open `database/seeders/CourseQuestionsSeeder.php` and edit the `$courses` array:

```php
$courses = [
    'ABC 101' => ['name' => 'Your Course Name', 'color' => '#6366f1', 'icon' => 'book'],
    'XYZ 202' => ['name' => 'Another Course',   'color' => '#14b8a6', 'icon' => 'book'],
];
```

- `'ABC 101'` is the course code shown on the site.
- `'name'` is the full course title.
- `'color'` is a hex colour used for the course card accent.
- `'icon'` can be any short label (currently cosmetic).

### Step 2 — Create the question JSON files

For each course you defined, create a JSON file inside `database/seeders/data/`. The filename must be the course code with no spaces, for example:

- `ABC 101` → `database/seeders/data/ABC101.json`
- `XYZ 202` → `database/seeders/data/XYZ202.json`

Each file must be a JSON array of question objects in this format:

```json
[
  {
    "section": "Topic Name",
    "question_text": "What is the question?",
    "option_A": "First option",
    "option_B": "Second option",
    "option_C": "Third option",
    "option_D": "Fourth option",
    "correct_answer": "B. Second option",
    "explanation": "Short explanation of why this is correct.",
    "difficulty": "easy",
    "image_path": null
  }
]
```

Valid values for `difficulty`: `easy`, `medium`, `hard`.  
`image_path` can be `null` or a relative path to an image inside `public/`.

### Step 3 — Seed the database

```bash
php artisan migrate:fresh --seed
```

> Warning: `migrate:fresh` drops all existing tables and recreates them. Only run this when you are ready to rebuild the entire database.

---

## Generating Questions with AI

The script `scripts/generate_all.py` uses the Google Gemini API to read your course material files (PDF, DOCX, PPTX, TXT) and automatically generate structured MCQ question files ready to be seeded into the database.

### Install Python dependencies

```bash
pip install google-genai pydantic

# For PDF support (recommended):
pip install pdfplumber pypdfium2

# For PowerPoint support:
pip install python-pptx

# For Word document support:
pip install python-docx

# For generating placeholder diagram images:
pip install matplotlib
```

### Get a Gemini API key

Create a free key at [aistudio.google.com](https://aistudio.google.com). The free tier is sufficient for generating thousands of questions.

### Configure the script

Open `scripts/generate_all.py` and edit the Config section near the top of the file:

```python
# Add an entry for each course you want to generate questions for.
# Key = course code, Value = full course name.
COURSES: Dict[str, str] = {
    "ABC 101": "Your Course Name",
    "XYZ 202": "Another Course",
}

# Path to the folder containing your course material files (PDFs, DOCX, etc.)
# Files must include the course code in their filename to be matched correctly.
# Example: "ABC101_lecture_notes.pdf" will be matched to "ABC 101".
SOURCE_DIR = r"C:\Users\YourName\Documents\school"

# Path to store generated question images (leave as-is if using this project's default structure).
PUBLIC_IMG_DIR = r"C:\xampp\htdocs\my-reading-space\public\images\questions"

# Path where the generated JSON question files will be saved.
OUTPUT_DIR = r"C:\xampp\htdocs\my-reading-space\database\seeders\data"

# How many questions to generate per course.
TOTAL_TARGET = 1000

# How many questions per API call. Keep this at 100.
BATCH_SIZE = 100
```

### Set your API key

In PowerShell:
```powershell
$env:GEMINI_API_KEY = "your-api-key-here"
```

In Command Prompt:
```cmd
set GEMINI_API_KEY=your-api-key-here
```

If you have multiple keys (to speed things up or stay within rate limits), provide them as a comma-separated list:
```powershell
$env:GEMINI_API_KEYS = "key1,key2,key3"
```

### Run the script

```bash
python scripts/generate_all.py
```

If no environment variable is set, the script will prompt you to enter your API key(s) manually.

The script will scan your `SOURCE_DIR` for files whose names contain the course code, extract their text, send it to Gemini in batches, and save the output to the `OUTPUT_DIR` folder. If the script is interrupted, it will resume from where it left off.

### After generation

Once the JSON files are saved, seed the database:

```bash
php artisan migrate:fresh --seed
```

---

## Files You Will Edit

Below is a complete list of files you are expected to edit when setting up or customising the platform.

| File | What to change |
|---|---|
| `.env` | Database name, credentials, app URL, app name |
| `database/seeders/CourseQuestionsSeeder.php` | Add your courses with their code, name, and colour |
| `database/seeders/data/COURSECODE.json` | Your question data — one file per course |
| `scripts/generate_all.py` | Course list, source directory, output directory, question target count |
| `resources/views/layouts/app.blade.php` | Site name and navigation links |
| `resources/views/test/start.blade.php` | Welcome heading text on the home page |

Files you should not need to touch under normal use:

- All migration files in `database/migrations/` — the schema is already complete.
- All controller files in `app/Http/Controllers/` — the logic handles all courses dynamically.
- All other Blade view files — they are generic and course-agnostic.

---

## Project Structure

```
my-reading-space/
|
|-- app/
|   |-- Http/Controllers/
|   |   |-- TestController.php        # Handles test start, question display, submission, results
|   |   `-- DashboardController.php   # Handles the student progress dashboard
|   `-- Models/
|       |-- Category.php              # Represents a course
|       |-- Section.php               # Represents a topic within a course
|       |-- Question.php              # Represents a single MCQ
|       |-- TestSession.php           # An active or completed test attempt
|       |-- TestResult.php            # The score and outcome of a test
|       |-- StudentAnswer.php         # The answer a student gave for each question
|       `-- UserProgress.php          # Aggregated stats per user per course
|
|-- database/
|   |-- migrations/                   # Database table definitions (do not edit)
|   `-- seeders/
|       |-- CourseQuestionsSeeder.php  # EDIT THIS — defines which courses exist
|       `-- data/                      # PLACE YOUR JSON FILES HERE
|           `-- COURSECODE.json        # One file per course
|
|-- resources/views/
|   |-- layouts/
|   |   `-- app.blade.php             # EDIT THIS — site name, navbar
|   `-- test/
|       |-- start.blade.php           # EDIT THIS — home page welcome text
|       |-- sections.blade.php        # Section and difficulty selector
|       |-- take.blade.php            # The test-taking interface
|       `-- results.blade.php         # Score and answer review page
|   `-- dashboard/
|       `-- index.blade.php           # Student progress dashboard
|
|-- routes/
|   `-- web.php                       # All URL route definitions
|
|-- scripts/
|   |-- generate_all.py               # EDIT THIS — AI question generator
|   `-- generate_questions.py         # Legacy manual question builder
|
|-- public/
|   |-- css/style.css                 # All custom styles
|   |-- js/app.js                     # Timer, answer auto-save, submit logic
|   `-- images/questions/             # Diagram images (generated, not committed)
|
|-- .env                              # EDIT THIS — environment and database config
|-- .env.example                      # Template for .env
`-- .gitignore                        # Excludes generated data and env files from git
```

---

## License

**Academic & Non-Commercial License** — free for students to use and study with, but commercial use or resale is strictly prohibited. See the `LICENSE` file for full details.

Built by Monger Gideon — [mongergideontech.space](https://mongergideontech.space)
