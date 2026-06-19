@extends('layouts.app')

@section('content')
<div class="test-start-container">
    <div class="welcome-card" style="border-top: 4px solid {{ $category->color }}">
        <h1>{{ $category->course_code }} - {{ $category->name }}</h1>
        <p>Configure your test session below.</p>
    </div>

    <form method="POST" action="{{ route('test.start') }}" class="test-form">
        @csrf
        <input type="hidden" name="category_id" value="{{ $category->id }}">

        <div class="form-group">
            <label for="section_id">Select Topic/Section:</label>
            <select name="section_id" id="section_id">
                <option value="">All Topics</option>
                @foreach($category->sections as $section)
                    <option value="{{ $section->id }}">{{ $section->name }} ({{ $section->questions_count }} Qs)</option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <div class="form-group half">
                <label for="difficulty">Difficulty Level:</label>
                <select name="difficulty" id="difficulty" required>
                    <option value="all" selected>All Difficulties</option>
                    <option value="easy">Easy</option>
                    <option value="medium">Medium</option>
                    <option value="hard">Hard</option>
                </select>
            </div>

            <div class="form-group half">
                <label for="question_count">Number of Questions:</label>
                <select name="question_count" id="question_count" required>
                    <option value="10">10 Questions</option>
                    <option value="20">20 Questions</option>
                    <option value="30">30 Questions</option>
                    <option value="50" selected>50 Questions</option>
                    <option value="100">100 Questions</option>
                    <option value="1000">All Available</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <p class="info-text">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 5px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                Time limit is automatically calculated (approx. 54 seconds per question).
            </p>
        </div>

        <button type="submit" class="btn-primary" style="background-color: {{ $category->color }}">Start Test</button>
    </form>
</div>
@endsection
