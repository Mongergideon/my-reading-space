@extends('layouts.app')

@section('content')
<div class="test-start-container">
    <div class="welcome-card">
        <h1>Welcome to Monger Reading Space</h1>
        <p>Select a course to test your knowledge.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="course-grid">
        @foreach($categories as $category)
        <a href="{{ route('test.sections', $category->id) }}" class="course-card" style="border-top: 4px solid {{ $category->color }}">
            <div class="course-icon" style="background-color: {{ $category->color }}22; color: {{ $category->color }}">
                <!-- Offline SVG Icons based on course -->
                @if(strpos($category->course_code, 'CHM') !== false)
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.31"></path><path d="M14 9.3V1.99"></path><path d="M8.5 2h7"></path><path d="M14 9.3a6.5 6.5 0 1 1-4 0"></path><path d="M5.52 16h12.96"></path></svg>
                @elseif(strpos($category->course_code, 'PHY') !== false)
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                @elseif(strpos($category->course_code, 'MTH') !== false)
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M19 5h-2l-3.56 12.83a1 1 0 0 1-1.92.11L8 5H5"></path></svg>
                @elseif(strpos($category->course_code, 'COS') !== false)
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="3" x2="9" y2="21"></line></svg>
                @else
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                @endif
            </div>
            <div class="course-info">
                <h2>{{ $category->course_code }}</h2>
                <h3>{{ $category->name }}</h3>
                <span class="q-count">{{ $category->questions_count }} Questions Available</span>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
