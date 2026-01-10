@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 85vh; background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%);">
    <div class="col-md-7">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-2" style="color: #2c3e50;">
                📚 Sectional Exam System
            </h1>
            <p class="text-muted fs-5">
                Create exams, conduct tests, and view results with ease
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <a href="{{ url('/exam/create') }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); transition: all 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='';">
                        <div class="card-body text-center text-white p-4">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">📝</div>
                            <h5 class="card-title fw-bold">Create Exam</h5>
                            <p class="card-text small">Set up new exams with sections and questions</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-3">
                <a href="{{ url('/exam/resume') }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%); transition: all 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(245, 158, 11, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='';">
                        <div class="card-body text-center text-white p-4">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">🔄</div>
                            <h5 class="card-title fw-bold">Resume Exam</h5>
                            <p class="card-text small">Continue adding questions to existing exams</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-3">
                <a href="{{ url('/exam/start') }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); transition: all 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(245, 87, 108, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='';">
                        <div class="card-body text-center text-white p-4">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">▶️</div>
                            <h5 class="card-title fw-bold">Start Exam</h5>
                            <p class="card-text small">Take an exam and answer questions</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-3">
                <a href="{{ url('/exam/result') }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); transition: all 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(79, 172, 254, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='';">
                        <div class="card-body text-center text-white p-4">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">📊</div>
                            <h5 class="card-title fw-bold">Check Result</h5>
                            <p class="card-text small">View your exam scores and performance</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
