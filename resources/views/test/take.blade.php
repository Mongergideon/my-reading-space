@extends('layouts.app')

@section('content')
<div class="test-container" style="max-width: 900px; margin: 0 auto; display: flex; gap: 20px;">
    
    <!-- Sidebar Navigator -->
    <div class="question-navigator" style="width: 200px; flex-shrink: 0; background: var(--card-bg); padding: 20px; border-radius: 12px; border: 1px solid var(--border-color); height: fit-content;">
        <h3 style="margin-top: 0;">Questions</h3>
        <div id="nav-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
            @foreach($questions as $index => $q)
                <button type="button" onclick="jumpToQuestion({{ $index }})" class="nav-btn" id="nav-btn-{{ $index }}" style="width: 100%; aspect-ratio: 1; border-radius: 6px; border: 1px solid var(--border-color); background: var(--bg-color); color: var(--text-main); cursor: pointer; transition: all 0.2s;">
                    {{ $index + 1 }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Main Test Area -->
    <div class="test-main" style="flex: 1;">
        <div class="test-header" style="background: var(--card-bg); border: 1px solid var(--border-color); padding: 20px; border-radius: 12px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
            <div class="timer" id="timer" style="font-size: 1.5em; font-weight: bold; color: var(--primary);">--:--</div>
            <div class="progress-bar" style="flex: 1; margin: 0 20px; height: 10px; background: var(--bg-color); border-radius: 5px; overflow: hidden; border: 1px solid var(--border-color);">
                <div class="progress" id="progress" style="height: 100%; background: var(--primary); width: 0%; transition: width 0.3s;"></div>
            </div>
            <div class="progress-text" style="font-weight: bold;"><span id="current-q">1</span> / {{ count($questions) }}</div>
        </div>

        <form method="POST" action="{{ route('test.submit', $session->id) }}" id="testForm" class="test-form">
            @csrf
            <input type="hidden" name="time_taken" id="time_taken" value="0">

            <div id="questions-container">
                @foreach($questions as $index => $question)
                <div class="question-card" id="question-{{ $index }}" style="display: {{ $index === 0 ? 'block' : 'none' }};">
                    <div class="question-number" style="color: var(--text-muted); margin-bottom: 15px;">Question {{ $index + 1 }} of {{ count($questions) }}</div>
                    <h3 style="font-size: 1.3em; margin-bottom: 20px;">{!! nl2br(e($question->question_text)) !!}</h3>
                    
                    @if($question->image_path)
                        <img src="{{ asset($question->image_path) }}" alt="Question Image" style="max-width: 100%; border-radius: 8px; margin-bottom: 20px;">
                    @endif

                    <div class="options" style="display: flex; flex-direction: column; gap: 15px;">
                        @foreach(['A', 'B', 'C', 'D'] as $option)
                            <label class="option-label" style="display: flex; align-items: flex-start; gap: 15px; padding: 15px; border: 2px solid var(--border-color); border-radius: 8px; cursor: pointer; transition: all 0.2s;">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" class="option-input" style="display: none;" onchange="saveAnswer({{ $index }}, '{{ $question->id }}', '{{ $option }}')">
                                <span class="option-letter" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 2px solid var(--text-muted); border-radius: 6px; font-weight: bold;">{{ $option }}</span>
                                <span class="option-text" style="flex: 1; padding-top: 4px;">{{ $question->{'option_' . strtolower($option)} }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

            <div class="test-buttons" style="display: flex; gap: 15px; margin-top: 30px;">
                <button type="button" class="btn-secondary" id="prevBtn" onclick="previousQuestion()" style="flex: 1; display: none;">← Previous</button>
                <button type="button" class="btn-secondary" id="nextBtn" onclick="nextQuestion()" style="flex: 1;">Next →</button>
                <button type="submit" class="btn-primary" id="submitBtn" style="flex: 1; display: none; background: var(--success);">Submit Test</button>
            </div>
        </form>
    </div>
</div>

<style>
    .option-input:checked + .option-letter { background: var(--primary); color: #fff; border-color: var(--primary); }
    .option-label:has(.option-input:checked) { border-color: var(--primary); background: rgba(99, 102, 241, 0.1); }
    .nav-btn.answered { background: rgba(99, 102, 241, 0.2); border-color: var(--primary); color: var(--primary); }
    .nav-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }
</style>

<script>
    let currentQuestion = 0;
    const totalQuestions = {{ count($questions) }};
    let timeRemaining = {{ $session->time_limit }};
    const startTime = Date.now();
    const sessionId = {{ $session->id }};

    function showQuestion(index) {
        document.querySelectorAll('.question-card').forEach(card => card.style.display = 'none');
        document.getElementById('question-' + index).style.display = 'block';
        document.getElementById('current-q').textContent = index + 1;
        document.getElementById('progress').style.width = ((index + 1) / totalQuestions * 100) + '%';
        
        document.getElementById('prevBtn').style.display = index === 0 ? 'none' : 'block';
        document.getElementById('nextBtn').style.display = index === totalQuestions - 1 ? 'none' : 'block';
        document.getElementById('submitBtn').style.display = index === totalQuestions - 1 ? 'block' : 'none';

        // Update navigator
        document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));
        document.getElementById('nav-btn-' + index).classList.add('active');
        currentQuestion = index;
    }

    function jumpToQuestion(index) { showQuestion(index); }
    function nextQuestion() { if (currentQuestion < totalQuestions - 1) showQuestion(currentQuestion + 1); }
    function previousQuestion() { if (currentQuestion > 0) showQuestion(currentQuestion - 1); }

    // Save answer to localStorage and visually update navigator
    function saveAnswer(index, questionId, value) {
        const answers = JSON.parse(localStorage.getItem('test_session_' + sessionId) || '{}');
        answers[questionId] = value;
        localStorage.setItem('test_session_' + sessionId, JSON.stringify(answers));
        
        document.getElementById('nav-btn-' + index).classList.add('answered');

        // Ping server autosave (fire and forget)
        fetch(`{{ route('test.autosave', $session->id) }}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ question_id: questionId, value: value })
        });
    }

    // Restore answers from localStorage on page load
    function restoreAnswers() {
        const saved = JSON.parse(localStorage.getItem('test_session_' + sessionId) || '{}');
        for (const [qId, val] of Object.entries(saved)) {
            const radio = document.querySelector(`input[name="answers[${qId}]"][value="${val}"]`);
            if (radio) {
                radio.checked = true;
                // Find index from the card id
                const card = radio.closest('.question-card');
                if(card) {
                    const idx = card.id.replace('question-', '');
                    document.getElementById('nav-btn-' + idx).classList.add('answered');
                }
            }
        }
    }

    // Timer
    const timerInterval = setInterval(() => {
        timeRemaining--;
        const mins = Math.floor(timeRemaining / 60);
        const secs = timeRemaining % 60;
        document.getElementById('timer').textContent = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;

        if (timeRemaining <= 0) {
            clearInterval(timerInterval);
            document.getElementById('testForm').submit();
        }
    }, 1000);

    document.getElementById('testForm').addEventListener('submit', function() {
        document.getElementById('time_taken').value = Math.floor((Date.now() - startTime) / 1000);
        // Clean up localStorage on explicit submit
        localStorage.removeItem('test_session_' + sessionId);
    });

    restoreAnswers();
    showQuestion(0);
</script>
@endsection
