@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%); min-height: 100vh; padding: 40px 0;">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <h3 class="fw-bold mb-4 p-3 rounded" style="color: #2c3e50; background: linear-gradient(135deg, #e0c3fc 0%, #f5e5e0 100%); border-radius: 15px; padding: 15px;">
                👀 Review Questions
            </h3>

            @foreach($exam->sections as $section)
            <div class="card mb-4 shadow-lg border-0">
                <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold">📖 {{ $section->title }}</h5>
                </div>

                <div class="card-body p-4">
                    @foreach($section->questions as $qIndex => $q)
                    <div class="p-4 mb-3" style="background: linear-gradient(135deg, #e0c3fc 0%, #f5e5e0 100%); border-radius: 15px;">
                        <p class="fw-bold mb-3" style="color: #2c3e50; font-size: 1rem;">
                            <strong>Q{{ $qIndex + 1 }}.</strong> {{ $q->question_text }}
                        </p>
                        <ul class="list-unstyled">
                            @foreach($q->options as $o)
                            <li class="p-2 mb-2" style="background: white; border-radius: 8px; border-left: 4px solid {{ $o->is_correct ? '#27ae60' : '#e8ecf1' }};">
                                {{ $o->option_text }}
                                @if($o->is_correct)
                                    <span style="color: #27ae60; font-weight: 700;"> ✅ Correct Answer</span>
                                @endif
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>
@endsection
