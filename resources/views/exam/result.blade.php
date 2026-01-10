@extends('layouts.app')

@section('content')
<div class="row justify-content-center" style="background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%); min-height: 100vh; padding: 40px 0;">
    <div class="col-md-8">
        <!-- Display Errors -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: white;">
                <strong>⚠️ Error!</strong>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (isset($exam) && isset($student))
            <!-- Display Result -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h3 class="mb-0" style="font-weight: 700;">📊 Exam Result</h3>
                </div>
                <div class="card-body p-5">
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1"><small>EXAM NAME</small></p>
                            <p class="fw-bold" style="color: #2c3e50; font-size: 1.1rem;">{{ $exam->exam_type }}</p>
                            <p class="text-muted mb-1 mt-3"><small>EXAM CODE</small></p>
                            <p class="fw-bold" style="color: #667eea; font-size: 1.1rem;">{{ $exam->exam_code }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1"><small>ROLL NUMBER</small></p>
                            <p class="fw-bold" style="color: #2c3e50; font-size: 1.1rem;">{{ $student->roll_no }}</p>
                            <p class="text-muted mb-1 mt-3"><small>STUDENT NAME</small></p>
                            <p class="fw-bold" style="color: #f5576c; font-size: 1.1rem;">{{ $student->name }}</p>
                        </div>
                    </div>

                    <hr style="border-top: 2px solid #e8ecf1;">

                    <div class="row text-center g-4 my-3">
                        <div class="col-md-4">
                            <div class="p-4" style="background: linear-gradient(135deg, #e0c3fc 0%, #f5e5e0 100%); border-radius: 15px;">
                                <h6 class="text-muted mb-2">TOTAL QUESTIONS</h6>
                                <h2 class="fw-bold" style="color: #667eea; font-size: 2.5rem;">{{ $total }}</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4" style="background: linear-gradient(135deg, #a1ffce 0%, #ffd89b 100%); border-radius: 15px;">
                                <h6 class="text-muted mb-2">CORRECT ANSWERS</h6>
                                <h2 class="fw-bold" style="color: #27ae60; font-size: 2.5rem;">{{ $correct }}</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); border-radius: 15px;">
                                <h6 class="text-muted mb-2">PERCENTAGE</h6>
                                <h2 class="fw-bold" style="color: #e67e22; font-size: 2.5rem;">{{ $percentage }}%</h2>
                            </div>
                        </div>
                    </div>

                    <hr style="border-top: 2px solid #e8ecf1;">

                    <div class="text-center mt-5">
                        <a href="{{ url('/exam/result') }}" class="btn btn-lg me-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 12px 30px; font-weight: 600; border-radius: 8px; cursor: pointer;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 20px rgba(102, 126, 234, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='';">
                            🔄 Check Another Result
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-lg" style="background: #e8ecf1; color: #2c3e50; border: none; padding: 12px 30px; font-weight: 600; border-radius: 8px; cursor: pointer;" onmouseover="this.style.backgroundColor='#d5dce0';" onmouseout="this.style.backgroundColor='#e8ecf1';">
                            🏠 Back to Home
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Show Search Form -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <h3 class="mb-0" style="font-weight: 700;">🔍 Check Result</h3>
                </div>
                <div class="card-body p-5">
                    <form method="GET" action="{{ route('exam.result.show') }}">
                        <div class="mb-4">
                            <label for="exam_code" class="form-label fw-bold" style="color: #2c3e50;">Exam Code</label>
                            <input type="text" id="exam_code" name="exam_code" class="form-control form-control-lg @error('exam_code') is-invalid @enderror"
                                   placeholder="Enter exam code" value="{{ old('exam_code') }}" required
                                   style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                            @error('exam_code')
                                <span class="invalid-feedback d-block mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label for="roll_no" class="form-label fw-bold" style="color: #2c3e50;">Roll Number</label>
                            <input type="text" id="roll_no" name="roll_no" class="form-control form-control-lg @error('roll_no') is-invalid @enderror"
                                   placeholder="Enter roll number" value="{{ old('roll_no') }}" required
                                   style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                            @error('roll_no')
                                <span class="invalid-feedback d-block mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; padding: 14px; font-weight: 600; border-radius: 10px; cursor: pointer;" onmouseover="this.style.boxShadow='0 10px 25px rgba(79, 172, 254, 0.4)';" onmouseout="this.style.boxShadow='';">
                                📊 View Result
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
