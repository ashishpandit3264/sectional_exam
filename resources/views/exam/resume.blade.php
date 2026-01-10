@extends('layouts.app')

@section('content')
<div class="row justify-content-center" style="background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%); min-height: 100vh; padding: 40px 0;">
    <div class="col-md-6 col-lg-5">

        <div class="card shadow-lg border-0">
            <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h2 class="text-center fw-bold mb-0">
                    🔄 Resume Exam
                </h2>
                <p class="text-center mb-0 mt-2" style="font-size: 0.95rem; opacity: 0.9;">
                    Enter your exam details to continue adding questions
                </p>
            </div>

            <div class="card-body p-5">

                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0" role="alert" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: white;">
                    <strong>⚠️ Error!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form method="POST" action="{{ url('/exam/resume') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Exam Code</label>
                        <input type="text" name="exam_code" class="form-control form-control-lg"
                               placeholder="Enter your exam code"
                               value="{{ old('exam_code') }}"
                               required
                               style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                        <small class="text-muted d-block mt-2">
                            💡 The code you provided when creating the exam
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Exam Password</label>
                        <input type="password" name="exam_password" class="form-control form-control-lg"
                               placeholder="Enter your exam password"
                               required
                               style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                        <small class="text-muted d-block mt-2">
                            🔐 The password you set when creating the exam
                        </small>
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-lg fw-bold text-white"
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; padding: 12px; transition: all 0.3s;"
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 25px rgba(102, 126, 234, 0.4)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='';">
                            ✅ Resume Exam
                        </button>

                        <a href="{{ url('/') }}" class="btn btn-lg fw-bold text-white"
                           style="background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%); border: none; border-radius: 10px; padding: 12px; text-decoration: none; transition: all 0.3s;"
                           onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 25px rgba(159, 168, 218, 0.4)';"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='';">
                            ← Back to Home
                        </a>
                    </div>

                    <div class="alert alert-info mt-4 border-0" style="background: #e3f2fd; color: #1565c0; border-radius: 10px;">
                        <strong>ℹ️ Need Help?</strong>
                        <p class="mb-0 mt-2">
                            Don't have your exam code or password? You may have received it via email when you created the exam.
                            Contact your administrator if you need assistance.
                        </p>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
