@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%); min-height: 100vh; padding: 40px 0;">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <h3 class="fw-bold mb-4 p-3 rounded" style="color: #2c3e50; background: linear-gradient(135deg, #e0c3fc 0%, #f5e5e0 100%); border-radius: 15px; padding: 15px;">
                👀 Review Questions – {{ $exam->exam_type }}
            </h3>

            @foreach($exam->sections as $section)
            <div class="card mb-4 shadow-lg border-0">
                <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold">📖 {{ $section->title }}</h5>
                </div>

                <div class="card-body p-4">
                    @foreach($section->questions as $question)
                    <div class="border-0 p-4 mb-4" id="question-{{ $question->id }}" style="background: linear-gradient(135deg, #e0c3fc 0%, #f5e5e0 100%); border-radius: 15px;">

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #2c3e50;">Question:</label>
                            <textarea class="form-control form-control-lg question-text border-0" style="background: white; border-radius: 10px; padding: 12px 15px;">
{{ $question->question_text }}</textarea>
                        </div>

                        @foreach($question->options as $index => $option)
                        <div class="input-group mb-2">
                            <span class="input-group-text" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); border: 2px solid #e8ecf1; border-radius: 10px 0 0 10px;">
                                <input type="radio"
                                       name="correct_{{ $question->id }}"
                                       value="{{ $index }}"
                                       {{ $option->is_correct ? 'checked' : '' }}
                                       class="form-check-input"
                                       style="cursor: pointer;">
                            </span>
                            <input type="text"
                                   class="form-control form-control-lg option-text"
                                   value="{{ $option->option_text }}"
                                   style="border: 2px solid #e8ecf1; border-radius: 0 10px 10px 0; padding: 12px 15px;">
                        </div>
                        @endforeach

                        <div class="mt-3 d-flex gap-2">
                            <button type="button" class="btn btn-sm" onclick="updateQuestion({{ $question->id }})"
                                    style="background: linear-gradient(135deg, #27ae60 0%, #16a085 100%); color: white; border: none; padding: 8px 16px; font-weight: 600; border-radius: 6px; cursor: pointer;" onmouseover="this.style.boxShadow='0 5px 15px rgba(39, 174, 96, 0.3)';" onmouseout="this.style.boxShadow='';">
                                ✅ Update
                            </button>

                            <button type="button" class="btn btn-sm" onclick="deleteQuestion({{ $question->id }})"
                                    style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: white; border: none; padding: 8px 16px; font-weight: 600; border-radius: 6px; cursor: pointer;" onmouseover="this.style.boxShadow='0 5px 15px rgba(255, 107, 107, 0.3)';" onmouseout="this.style.boxShadow='';">
                                🗑️ Delete
                            </button>
                        </div>

                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>

<script>
function updateQuestion(questionId) {
    const box = document.getElementById(`question-${questionId}`);
    const questionText = box.querySelector('.question-text').value;
    const options = [...box.querySelectorAll('.option-text')].map(o => o.value);
    const correct = box.querySelector('input[type=radio]:checked').value;

    fetch(`/question/${questionId}/update`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            question_text: questionText,
            options: options,
            correct_option: correct
        })
    })
    .then(res => res.json())
    .then(data => {
        alert('✅ ' + data.message);
    })
    .catch(err => alert('❌ Error updating question: ' + err.message));
}

function deleteQuestion(questionId) {
    if (!confirm('🗑️ Are you sure you want to delete this question?')) return;

    fetch(`/question/${questionId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(() => {
        document.getElementById(`question-${questionId}`).remove();
        alert('✅ Question deleted successfully!');
    })
    .catch(err => alert('❌ Error deleting question: ' + err.message));
}
</script>

@endsection
