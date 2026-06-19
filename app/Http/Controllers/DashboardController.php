<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\UserProgress;
use App\Models\TestResult;
use App\Models\TestSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->cookie('user_id', '');
        // Name can come from session (saved before any tests) or from existing progress rows
        $savedName = session('user_name', '');
        if (!$savedName && $uid) {
            $prog = UserProgress::where('user_identifier', $uid)->whereNotNull('user_name')->first();
            $savedName = $prog?->user_name ?? '';
        }

        $categories = Category::withCount('questions')->get();

        // Per-category progress for this user
        $progressByCategory = [];
        if ($uid) {
            $rows = UserProgress::with(['category', 'section'])
                ->where('user_identifier', $uid)
                ->get();

            foreach ($rows as $row) {
                $cid = $row->category_id;
                if (!isset($progressByCategory[$cid])) {
                    $progressByCategory[$cid] = [
                        'category'        => $row->category,
                        'total_attempts'  => 0,
                        'best_score'      => 0,
                        'avg_score'       => 0,
                        'total_answered'  => 0,
                        'total_correct'   => 0,
                        'sections'        => [],
                    ];
                }
                $p = &$progressByCategory[$cid];
                $p['total_attempts'] += $row->total_attempts;
                $p['best_score']      = max($p['best_score'], $row->best_score);
                $p['total_answered'] += $row->total_questions_answered;
                $p['total_correct']  += $row->total_correct;
                if ($row->section_id) {
                    $p['sections'][] = $row;
                }
            }
            // Recalculate averages
            foreach ($progressByCategory as &$p) {
                $p['avg_score'] = $p['total_answered'] > 0
                    ? round(($p['total_correct'] / $p['total_answered']) * 100, 1)
                    : 0;
            }
        }

        // Recent test results (last 20)
        $recentResults = [];
        if ($uid) {
            $recentResults = TestResult::with(['testSession.category', 'testSession.section'])
                ->whereHas('testSession', fn($q) => $q->where('user_identifier', $uid))
                ->orderByDesc('completed_at')
                ->limit(20)
                ->get();
        }

        // Overall stats
        $totalTests    = $uid ? TestSession::where('user_identifier', $uid)->where('status', 'completed')->count() : 0;
        $avgScore      = $uid ? (TestResult::whereHas('testSession', fn($q) => $q->where('user_identifier', $uid))->avg('percentage') ?? 0) : 0;
        $totalAnswered = $uid ? (UserProgress::where('user_identifier', $uid)->sum('total_questions_answered')) : 0;
        $bestScore     = $uid ? (UserProgress::where('user_identifier', $uid)->max('best_score') ?? 0) : 0;

        return view('dashboard.index', compact(
            'categories', 'progressByCategory', 'recentResults',
            'totalTests', 'avgScore', 'totalAnswered', 'bestScore', 'uid', 'savedName'
        ));
    }

    public function setName(Request $request)
    {
        $name = trim($request->input('name', ''));
        if ($name === '') {
            return back()->with('error', 'Please enter a name.');
        }
        $uid = $request->cookie('user_id', '');
        // Store in session so it persists even before any tests are taken
        session(['user_name' => $name]);
        // Also update any existing progress rows
        if ($uid) {
            UserProgress::where('user_identifier', $uid)->update(['user_name' => $name]);
        }
        return back()->with('success', 'Name saved!');
    }
}
