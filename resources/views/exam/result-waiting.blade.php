@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh; background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%);">
    <div class="col-md-7">

        <div class="card shadow-lg border-0">
            <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #ffa751 0%, #ffe259 100%);">
                <h3 class="text-center fw-bold mb-0">
                    ⏳ Result Pending
                </h3>
            </div>

            <div class="card-body p-5 text-center">

                <div style="font-size: 4rem; margin-bottom: 1.5rem;">✅</div>

                <h4 class="fw-bold mb-2" style="color: #2c3e50;">
                    Thank You for Appearing!
                </h4>

                <p class="text-muted fs-5 mb-4">
                    Your exam has been submitted successfully.
                </p>

                <hr style="border-top: 2px solid #e8ecf1;">

                <div class="alert alert-info border-0 mt-4" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #2c3e50; border-radius: 15px;">
                    <p class="fs-6 mb-0">
                        📢 <strong>The result has not been published yet.</strong>
                    </p>
                </div>

                @if($exam->result_publish_at)
                    <div class="p-4 mt-4" style="background: linear-gradient(135deg, #a1ffce 0%, #ffd89b 100%); border-radius: 15px;">
                        <h6 class="text-muted mb-2">Results will be available on:</h6>
                        <p class="fw-bold" style="color: #27ae60; font-size: 1.2rem;">
                            📅 {{ $exam->result_publish_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                @else
                    <div class="p-4 mt-4" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); border-radius: 15px;">
                        <p class="fw-semibold mb-0" style="color: #e67e22;">
                            ⏰ Please wait for the exam administrator to publish the result.
                        </p>
                    </div>
                @endif

                <p class="mt-5 text-muted small">
                    You may safely close this page.
                </p>

                <a href="{{ url('/') }}" class="btn btn-lg mt-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 12px 30px; font-weight: 600; border-radius: 8px; cursor: pointer;" onmouseover="this.style.boxShadow='0 10px 20px rgba(102, 126, 234, 0.3)';" onmouseout="this.style.boxShadow='';">
                    🏠 Back to Home
                </a>

            </div>
        </div>

    </div>
</div>
@endsection
