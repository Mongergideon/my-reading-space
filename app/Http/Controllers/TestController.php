<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Section;
use App\Models\Question;
use App\Models\TestSession;
use App\Models\TestResult;
use App\Models\StudentAnswer;
use App\Models\UserProgress;
use Illuminate\Http\Request;

class TestController extends Controller
{
    // ─── Home: course selector ────────────────────────────────────────────────
    public function index()
    {
        $categories = Category::withCount('questions')->get();
        return view('test.start', compact('categories'));
    }

    // ─── Section selector for a course ───────────────────────────────────────
    public function sections($categoryId)
    {
        $category = Category::with(['sections' => function ($q) {
            $q->withCount('questions')->orderBy('order');
        }])->findOrFail($categoryId);
        return view('test.sections', compact('category'));
    }

    // ─── Start a new test session ─────────────────────────────────────────────
    public function start(Request $request)
    {
        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'section_id'     => 'nullable|exists:sections,id',
            'difficulty'     => 'required|in:easy,medium,hard,all',
            'question_count' => 'required|integer|min:5|max:1000',
        ]);

        // Build base query
        $query = Question::where('category_id', $validated['category_id']);
        if (!empty($validated['section_id'])) {
            $query->where('section_id', $validated['section_id']);
        }
        if ($validated['difficulty'] !== 'all') {
            $query->where('difficulty', $validated['difficulty']);
        }

        $available = $query->count();
        $take      = min((int)$validated['question_count'], $available);

        if ($take === 0) {
            return back()->withErrors(['msg' => 'No questions available for this selection.']);
        }

        $questionIds = $query->inRandomOrder()->limit($take)->pluck('id')->toArray();

        $session = TestSession::create([
            'category_id'    => $validated['category_id'],
            'section_id'     => $validated['section_id'] ?? null,
            'user_identifier'=> $request->cookie('user_id', ''),
            'question_count' => count($questionIds),
            'question_ids'   => $questionIds,
            'time_limit'     => count($questionIds) * 54, // ~54 sec per question
            'started_at'     => now(),
            'status'         => 'active',
        ]);

        return redirect()->route('test.take', $session->id);
    }

    // ─── Take test ────────────────────────────────────────────────────────────
    public function take($sessionId)
    {
        $session = TestSession::with(['category', 'section'])->findOrFail($sessionId);

        if ($session->status !== 'active') {
            $result = $session->testResult;
            if ($result) {
                return redirect()->route('test.results', $result->id);
            }
            return redirect()->route('test.index');
        }

        // Always use the stored question IDs — no re-randomising
        $questions = Question::whereIn('id', $session->question_ids)
            ->orderByRaw('FIELD(id,' . implode(',', $session->question_ids) . ')')
            ->get();

        return view('test.take', compact('session', 'questions'));
    }

    // ─── Auto-save a single answer mid-test ──────────────────────────────────
    public function autosave(Request $request, $sessionId)
    {
        $session = TestSession::findOrFail($sessionId);
        if ($session->status !== 'active') {
            return response()->json(['ok' => false]);
        }
        // Simply return OK — real answers are held in localStorage on the client
        return response()->json(['ok' => true]);
    }

    // ─── Submit test ──────────────────────────────────────────────────────────
    public function submit(Request $request, $sessionId)
    {
        $session = TestSession::findOrFail($sessionId);

        if ($session->status !== 'active') {
            $result = $session->testResult;
            if ($result) {
                return redirect()->route('test.results', $result->id);
            }
            return redirect()->route('test.index');
        }

        $session->update(['status' => 'completed', 'completed_at' => now()]);

        $answers = $request->input('answers', []);

        // Use the STORED question IDs — same ones shown to user
        $questions = Question::whereIn('id', $session->question_ids)
            ->orderByRaw('FIELD(id,' . implode(',', $session->question_ids) . ')')
            ->get();

        $result = TestResult::create([
            'test_session_id'  => $session->id,
            'score'            => 0,
            'total_questions'  => $questions->count(),
            'percentage'       => 0,
            'time_taken'       => $request->input('time_taken', 0),
            'completed_at'     => now(),
        ]);

        $score = 0;
        foreach ($questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            $isCorrect  = $userAnswer === $question->correct_answer;
            if ($isCorrect) $score++;

            StudentAnswer::create([
                'test_result_id' => $result->id,
                'question_id'    => $question->id,
                'user_answer'    => $userAnswer,
                'correct_answer' => $question->correct_answer,
                'is_correct'     => $isCorrect,
            ]);
        }

        $total      = $questions->count();
        $percentage = $total > 0 ? round(($score / $total) * 100, 2) : 0;
        $result->update(['score' => $score, 'percentage' => $percentage]);

        // Update progress table
        $this->updateUserProgress($session, $percentage, $score, $total);

        return redirect()->route('test.results', $result->id);
    }

    // ─── Results page ─────────────────────────────────────────────────────────
    public function results($resultId)
    {
        $result = TestResult::with([
            'studentAnswers.question',
            'testSession.category',
            'testSession.section',
        ])->findOrFail($resultId);

        return view('test.results', compact('result'));
    }

    // ─── Private: update user_progress ───────────────────────────────────────
    private function updateUserProgress(TestSession $session, float $pct, int $score, int $total): void
    {
        $uid = $session->user_identifier;
        if (empty($uid)) return;

        $progress = UserProgress::firstOrCreate(
            [
                'user_identifier' => $uid,
                'category_id'     => $session->category_id,
                'section_id'      => $session->section_id,
            ],
            [
                'user_name'                 => '',
                'total_attempts'            => 0,
                'best_score'                => 0,
                'avg_score'                 => 0,
                'last_score'                => 0,
                'total_questions_answered'  => 0,
                'total_correct'             => 0,
            ]
        );

        $oldAttempts = $progress->total_attempts;
        $newAttempts = $oldAttempts + 1;
        $newAvg      = (($progress->avg_score * $oldAttempts) + $pct) / $newAttempts;

        $progress->update([
            'total_attempts'           => $newAttempts,
            'best_score'               => max($progress->best_score, $pct),
            'avg_score'                => round($newAvg, 2),
            'last_score'               => $pct,
            'total_questions_answered' => $progress->total_questions_answered + $total,
            'total_correct'            => $progress->total_correct + $score,
            'last_attempt_at'          => now(),
        ]);
    }
}
