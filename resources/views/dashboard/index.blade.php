@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <div class="welcome-card" style="margin-bottom: 20px;">
        <h1>My Dashboard</h1>
        <p>Track your test performance and progress.</p>
        @if(session('success'))
            <div style="background: rgba(34,197,94,0.15); border: 1px solid var(--success); color: var(--success); padding: 10px 16px; border-radius: 8px; margin-top: 12px; font-size: 0.9rem;">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div style="background: rgba(239,68,68,0.15); border: 1px solid var(--danger); color: var(--danger); padding: 10px 16px; border-radius: 8px; margin-top: 12px; font-size: 0.9rem;">✗ {{ session('error') }}</div>
        @endif
        <form action="{{ route('dashboard.name') }}" method="POST" style="margin-top: 15px; display: flex; justify-content: center; gap: 10px;">
            @csrf
            <input type="text" name="name" placeholder="Enter your name" style="padding: 10px; border-radius: 6px; border: 1px solid var(--border-color); background: var(--bg-color); color: white;" value="{{ $savedName }}">
            <button type="submit" class="btn-primary" style="width: auto; padding: 10px 20px;">Save Name</button>
        </form>
    </div>

    <!-- Overall Stats -->
    <div class="stat-grid">
        <div class="stat-card">
            <h3>Tests Taken</h3>
            <div class="value">{{ $totalTests }}</div>
        </div>
        <div class="stat-card">
            <h3>Questions Answered</h3>
            <div class="value">{{ $totalAnswered }}</div>
        </div>
        <div class="stat-card">
            <h3>Average Score</h3>
            <div class="value">{{ round($avgScore, 1) }}%</div>
        </div>
        <div class="stat-card">
            <h3>Highest Score</h3>
            <div class="value">{{ round($bestScore, 1) }}%</div>
        </div>
    </div>

    <!-- Score Progress Bars -->
    <div style="background: var(--card-bg); border-radius: 16px; padding: 28px; margin-top: 30px; border: 1px solid var(--border-color);">
        <h2 style="margin: 0 0 22px 0; font-size: 1.2rem; font-weight: 600;">📈 Score Tracker by Course</h2>
        @if(count($progressByCategory) > 0)
            @foreach($progressByCategory as $cid => $p)
                @php
                    $color = $p['category']->color ?? '#6366f1';
                    $avg   = $p['avg_score'];
                    $best  = $p['best_score'];
                    $label = ($p['category']->course_code ?? '') . ' — ' . ($p['category']->name ?? '');
                    $avgColor  = $avg  >= 70 ? '#22c55e' : ($avg  >= 50 ? '#eab308' : '#ef4444');
                    $bestColor = $best >= 70 ? '#22c55e' : ($best >= 50 ? '#eab308' : '#ef4444');
                @endphp
                <div style="margin-bottom: 22px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span style="font-weight: 600; font-size: 0.92rem;">{{ $label }}</span>
                        <div style="display: flex; gap: 14px; font-size: 0.82rem;">
                            <span style="color: var(--text-muted);">Avg: <strong style="color: {{ $avgColor }};">{{ $avg }}%</strong></span>
                            <span style="color: var(--text-muted);">Best: <strong style="color: {{ $bestColor }};">{{ $best }}%</strong></span>
                            <span style="color: var(--text-muted);">{{ $p['total_answered'] }} Qs</span>
                        </div>
                    </div>
                    <!-- Best score bar (background) -->
                    <div style="position: relative; background: rgba(255,255,255,0.06); border-radius: 99px; height: 10px; overflow: hidden;">
                        <div style="position: absolute; top: 0; left: 0; height: 100%; width: {{ min($best, 100) }}%; background: {{ $color }}22; border-radius: 99px;"></div>
                        <div style="position: absolute; top: 0; left: 0; height: 100%; width: {{ min($avg, 100) }}%; background: {{ $color }}; border-radius: 99px; transition: width 0.6s ease;"></div>
                    </div>
                </div>
            @endforeach
        @else
            <div style="text-align: center; padding: 40px 20px; color: var(--text-muted);">
                <div style="font-size: 2.5rem; margin-bottom: 10px;">📊</div>
                <p style="margin: 0;">No test history yet. Take a test to see your scores here!</p>
            </div>
        @endif
    </div>

    <!-- Per-Course Progress -->
    <h2 style="margin-top: 40px; margin-bottom: 20px;">Course Breakdown</h2>
    <div class="course-grid">
        @foreach($progressByCategory as $cid => $p)
        <div class="course-card" style="border-top: 4px solid {{ $p['category']->color }}; flex-direction: column; align-items: flex-start;">
            <h2 style="margin: 0 0 15px 0;">{{ $p['category']->course_code }} - {{ $p['category']->name }}</h2>
            <div style="display: flex; justify-content: space-between; width: 100%; margin-bottom: 10px;">
                <span style="color: var(--text-muted);">Avg Score</span>
                <strong style="color: {{ $p['avg_score'] >= 70 ? 'var(--success)' : ($p['avg_score'] >= 50 ? '#eab308' : 'var(--danger)') }}">{{ $p['avg_score'] }}%</strong>
            </div>
            <div style="display: flex; justify-content: space-between; width: 100%; margin-bottom: 10px;">
                <span style="color: var(--text-muted);">Best Score</span>
                <strong>{{ $p['best_score'] }}%</strong>
            </div>
            <div style="display: flex; justify-content: space-between; width: 100%;">
                <span style="color: var(--text-muted);">Questions Answered</span>
                <strong>{{ $p['total_answered'] }}</strong>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Recent History -->
    <h2 style="margin-top: 40px; margin-bottom: 20px;">Recent Tests</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Course</th>
                    <th>Section</th>
                    <th>Score</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentResults as $res)
                <tr>
                    <td>{{ $res->completed_at->format('M d, Y h:i A') }}</td>
                    <td>{{ $res->testSession->category->course_code ?? 'N/A' }}</td>
                    <td>{{ $res->testSession->section->name ?? 'All Topics' }}</td>
                    <td>
                        <strong style="color: {{ $res->percentage >= 70 ? 'var(--success)' : ($res->percentage >= 50 ? '#eab308' : 'var(--danger)') }}">
                            {{ round($res->percentage, 1) }}%
                        </strong>
                    </td>
                    <td><a href="{{ route('test.results', $res->id) }}" style="color: var(--primary); text-decoration: underline;">View</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted);">No tests taken yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

