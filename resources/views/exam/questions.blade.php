@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%); min-height: 100vh; padding: 40px 0;">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold" style="color: #2c3e50;">
                    📝 Add Questions – {{ $exam->exam_type }}
                </h3>

                <a href="{{ url('/exam/'.$exam->id.'/questions/review') }}"
                   class="btn btn-lg" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; padding: 10px 20px; font-weight: 600; border-radius: 8px; cursor: pointer;" onmouseover="this.style.boxShadow='0 10px 20px rgba(245, 87, 108, 0.3)';" onmouseout="this.style.boxShadow='';">
                    👀 Review Questions
                </a>
            </div>

            <!-- Main Card -->
            <div class="card shadow-lg border-0">
                <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold">➕ Add New Question</h5>
                </div>

                <div class="card-body p-5">

                    <form id="questionForm">
                        @csrf

                        <!-- Section -->
                        <div class="mb-4">
                            <label for="sectionSelect" class="form-label fw-bold" style="color: #2c3e50;">Select Section</label>
                            <select name="section_id"
                                    id="sectionSelect"
                                    class="form-control form-control-lg"
                                    required
                                    style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                                <option value="" selected disabled>
                                    -- Select Section --
                                </option>

                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}"
                                        data-current="{{ $section->questions->count() }}"
                                        data-limit="{{ $section->question_limit }}">
                                        {{ $section->title }}
                                        ({{ $section->questions->count() }}/{{ $section->question_limit }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Progress -->
                        <div id="progressBox"
                             class="alert mb-4 border-0"
                             style="display:none; background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #2c3e50; border-radius: 15px; padding: 15px;"></div>

                        <!-- Question -->
                        <div class="mb-4">
                            <label for="question_text" class="form-label fw-bold" style="color: #2c3e50;">Question</label>
                            <textarea name="question_text"
                                      id="question_text"
                                      class="form-control form-control-lg"
                                      rows="3"
                                      placeholder="Enter the question text"
                                      required
                                      style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;"></textarea>
                        </div>

                        <!-- Options -->
                        <label class="form-label fw-bold mb-3" style="color: #2c3e50;">📋 Options (Select Correct Answer)</label>

                        @for($i = 0; $i < 4; $i++)
                            <div class="input-group mb-3">
                                <span class="input-group-text" style="background: linear-gradient(135deg, #e0c3fc 0%, #f5e5e0 100%); border: 2px solid #e8ecf1; border-radius: 10px 0 0 10px;">
                                    <input type="radio"
                                           name="correct_option"
                                           value="{{ $i }}"
                                           class="form-check-input"
                                           style="cursor: pointer;">
                                </span>
                                <input type="text"
                                       name="options[]"
                                       class="form-control form-control-lg"
                                       placeholder="Option {{ chr(65 + $i) }}"
                                       required
                                       style="border: 2px solid #e8ecf1; border-radius: 0 10px 10px 0; padding: 12px 15px;">
                            </div>
                        @endfor

                        <div class="d-grid mt-5">
                            <button id="submitBtn"
                                    type="submit"
                                    class="btn btn-lg"
                                    disabled
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 14px; font-weight: 600; border-radius: 10px; cursor: pointer;" onmouseover="this.style.boxShadow='0 10px 25px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.boxShadow='';">
                                ➕ Add Question
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
const sectionSelect = document.getElementById('sectionSelect');
const progressBox = document.getElementById('progressBox');
const submitBtn = document.getElementById('submitBtn');
const form = document.getElementById('questionForm');

function updateProgressUI(current, limit) {
    progressBox.style.display = 'block';
    progressBox.innerHTML =
        `<strong>📊 Questions added: ${current} / ${limit}</strong>`;

    if (current >= limit) {
        progressBox.style.background = 'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)';
        progressBox.style.color = '#e67e22';
        submitBtn.disabled = true;
        submitBtn.innerText = '✅ Section Complete';
    } else {
        progressBox.style.background = 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)';
        progressBox.style.color = '#2c3e50';
        submitBtn.disabled = false;
        submitBtn.innerText = '➕ Add Question';
    }
}

sectionSelect.addEventListener('change', function () {
    const option = this.options[this.selectedIndex];
    updateProgressUI(
        parseInt(option.dataset.current),
        parseInt(option.dataset.limit)
    );
});

form.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch("{{ url('/exam/'.$exam->id.'/questions/ajax') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('input[name=_token]').value
        },
        body: formData
    })
    .then(res => res.json())
    .then(() => {
        const option = sectionSelect.options[sectionSelect.selectedIndex];
        let current = parseInt(option.dataset.current);
        const limit = parseInt(option.dataset.limit);

        current++;
        option.dataset.current = current;

        updateProgressUI(current, limit);
        form.reset();
        sectionSelect.value = option.value;
    })
    .catch(() => alert('Error adding question'));
});
</script>
@endsection
    updateProgressUI(
        parseInt(option.dataset.current),
        parseInt(option.dataset.limit)
    );
});

form.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch("{{ url('/exam/'.$exam->id.'/questions/ajax') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('input[name=_token]').value
        },
        body: formData
    })
    .then(res => res.json())
    .then(() => {
        const option = sectionSelect.options[sectionSelect.selectedIndex];
        let current = parseInt(option.dataset.current);
        const limit = parseInt(option.dataset.limit);

        current++;
        option.dataset.current = current;

        updateProgressUI(current, limit);
        form.reset();
        sectionSelect.value = option.value;
    })
    .catch(() => alert('Error adding question'));
});
</script>
@endsection
