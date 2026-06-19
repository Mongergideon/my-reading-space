@extends('layouts.app')

@section('content')
<div class="results-container" style="max-width: 900px; margin: 0 auto;">
    <div class="results-header" style="background: var(--card-bg); border: 1px solid var(--border-color); padding: 40px; border-radius: 12px; text-align: center; margin-bottom: 30px;">
        <h1 style="margin: 0 0 20px 0;">Test Completed!</h1>
        <div class="score-display" style="display: flex; align-items: center; justify-content: center; gap: 30px;">
            <div class="score-circle" style="width: 120px; height: 120px; border-radius: 50%; background: {{ $result->percentage >= 70 ? 'var(--success)' : ($result->percentage >= 50 ? '#eab308' : 'var(--danger)') }}; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 2.5em; font-weight: bold; border: 4px solid var(--card-bg); box-shadow: 0 0 0 4px {{ $result->percentage >= 70 ? 'var(--success)' : ($result->percentage >= 50 ? '#eab308' : 'var(--danger)') }};">
                {{ round($result->percentage) }}%
            </div>
            <div class="score-details" style="text-align: left;">
                <p style="margin: 5px 0; font-size: 1.2em;">Score: <strong>{{ $result->score }} / {{ $result->total_questions }}</strong></p>
                <p style="margin: 5px 0; font-size: 1.2em;">Time: <strong>{{ intdiv($result->time_taken, 60) }}m {{ $result->time_taken % 60 }}s</strong></p>
                <p style="margin: 5px 0; font-size: 1.2em; color: var(--text-muted);">Topic: {{ $result->testSession->category->course_code }} - {{ $result->testSession->section->name ?? 'All Topics' }}</p>
            </div>
        </div>
    </div>

    <div class="results-breakdown">
        <h2 style="border-bottom: 2px solid var(--border-color); padding-bottom: 10px; margin-bottom: 20px;">Review Answers</h2>

        @foreach($result->studentAnswers as $index => $answer)
        <div class="result-item" style="background: var(--card-bg); border: 1px solid var(--border-color); border-left: 5px solid {{ $answer->is_correct ? 'var(--success)' : 'var(--danger)' }}; padding: 20px; margin-bottom: 20px; border-radius: 8px;">
            
            <div class="result-header" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                <span style="background: var(--bg-color); border: 1px solid var(--border-color); padding: 5px 10px; border-radius: 4px; font-weight: bold;">Q{{ $index + 1 }}</span>
                <span style="font-weight: bold; color: {{ $answer->is_correct ? 'var(--success)' : 'var(--danger)' }};">
                    {{ $answer->is_correct ? 'Correct' : 'Incorrect' }}
                </span>
            </div>

            <div class="result-question" style="font-size: 1.1em; margin-bottom: 15px;">
                {!! nl2br(e($answer->question->question_text)) !!}
            </div>

            @if($answer->question->image_path)
                <img src="{{ asset($answer->question->image_path) }}" alt="Question Image" style="max-width: 100%; border-radius: 8px; margin-bottom: 15px;">
            @endif

            <div class="result-answers" style="background: var(--bg-color); padding: 15px; border-radius: 6px; border: 1px solid var(--border-color);">
                <div style="display: flex; gap: 10px; margin-bottom: {{ $answer->is_correct ? '0' : '10px' }}; align-items: center;">
                    <span style="color: var(--text-muted); width: 100px;">Your Answer:</span>
                    <strong style="background: {{ $answer->is_correct ? 'var(--success)' : 'var(--danger)' }}; color: #fff; padding: 2px 8px; border-radius: 4px;">{{ $answer->user_answer ?? '-' }}</strong>
                    <span style="flex: 1;">{{ $answer->user_answer ? $answer->question->{'option_' . strtolower($answer->user_answer)} : 'Not answered' }}</span>
                </div>

                @if(!$answer->is_correct)
                <div style="display: flex; gap: 10px; align-items: center;">
                    <span style="color: var(--text-muted); width: 100px;">Correct:</span>
                    <strong style="background: var(--success); color: #fff; padding: 2px 8px; border-radius: 4px;">{{ $answer->correct_answer }}</strong>
                    <span style="flex: 1;">{{ $answer->question->{'option_' . strtolower($answer->correct_answer)} }}</span>
                </div>
                @endif
            </div>

            @if($answer->question->explanation)
            <div class="explanation" style="margin-top: 15px; background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary); padding: 15px; border-radius: 4px;">
                <strong style="color: var(--primary);">Explanation:</strong>
                <p style="margin: 5px 0 0 0;">{!! nl2br(e($answer->question->explanation)) !!}</p>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <div style="text-align: center; margin-top: 40px; margin-bottom: 40px;">
        <a href="{{ route('dashboard') }}" class="btn-secondary" style="display: inline-block; margin-right: 15px;">View Dashboard</a>
        <a href="{{ route('test.sections', $result->testSession->category_id) }}" class="btn-primary" style="display: inline-block; width: auto; padding: 12px 30px;">Take Another Test</a>
    </div>
</div>
@endsection
