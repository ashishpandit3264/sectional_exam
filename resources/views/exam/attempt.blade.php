@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%); min-height: 100vh; padding: 30px 0;">
    <!-- Timer Alert -->
    <div class="alert alert-warning text-center fw-bold border-0 mb-4 mx-3" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #e67e22; border-radius: 15px; padding: 15px;">
        ⏱️ Time Remaining: <span id="timer" style="font-size: 1.3rem; font-weight: 700;"></span>
    </div>

    <div class="container">
        <form method="POST" action="{{ url('/exam/submit') }}" id="examForm">
            @csrf

            <input type="hidden" name="student_id" value="{{ $student->id }}">

            @foreach($exam->sections as $sectionIndex => $section)
            <div class="card mb-4 shadow-lg border-0">
                <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold">📖 {{ $section->title }} (Question {{ $sectionIndex + 1 }} of {{ count($exam->sections) }})</h5>
                </div>

                <div class="card-body p-5">
                    @foreach($section->questions as $qIndex => $question)
                        <div class="mb-5 p-4" style="background: linear-gradient(135deg, #e0c3fc 0%, #f5e5e0 100%); border-radius: 15px;">
                            <p class="fw-bold mb-3" style="color: #2c3e50; font-size: 1.1rem;">
                                <strong>Q{{ $qIndex + 1 }}.</strong> {{ $question->question_text }}
                            </p>

                            @foreach($question->options as $option)
                                <div class="form-check mb-3 p-3" style="background: white; border-radius: 10px; border: 2px solid #e8ecf1;">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="answers[{{ $question->id }}]"
                                           value="{{ $option->id }}"
                                           id="option_{{ $option->id }}"
                                           style="cursor: pointer;">
                                    <label class="form-check-label w-100" for="option_{{ $option->id }}" style="cursor: pointer; color: #2c3e50;">
                                        {{ $option->option_text }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        @if($qIndex < count($section->questions) - 1)
                            <hr style="border-top: 2px solid #e8ecf1; margin: 30px 0;">
                        @endif
                    @endforeach
                </div>
            </div>
            @endforeach

            <div class="d-grid gap-2 mb-5">
                <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #27ae60 0%, #16a085 100%); color: white; border: none; padding: 14px; font-weight: 600; border-radius: 10px; cursor: pointer;" onmouseover="this.style.boxShadow='0 10px 25px rgba(39, 174, 96, 0.4)';" onmouseout="this.style.boxShadow='';">
                    ✅ Submit Exam
                </button>
            </div>

        </form>
    </div>
</div>

<script>
let time = {{ $remainingSeconds }};

const timer = setInterval(() => {
    if (time <= 0) {
        clearInterval(timer);
        alert('Time is up! Your exam will be submitted automatically.');
        document.getElementById('examForm').submit();
    }

    let hours = Math.floor(time / 3600);
    let min = Math.floor((time % 3600) / 60);
    let sec = time % 60;

    let timeDisplay = '';
    if (hours > 0) {
        timeDisplay = `${hours}h ${min}m ${sec.toString().padStart(2,'0')}s`;
    } else {
        timeDisplay = `${min}m ${sec.toString().padStart(2,'0')}s`;
    }

    document.getElementById('timer').innerText = timeDisplay;

    // Change color when time is running out
    const timerElement = document.getElementById('timer').parentElement;
    if (time <= 300) { // 5 minutes
        timerElement.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%)';
        timerElement.style.color = 'white';
    }

    time--;
}, 1000);
</script>

@endsection
