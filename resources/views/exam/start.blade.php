@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 90vh; background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%);">
    <div class="col-md-6">

        <div class="card shadow-lg border-0">
            <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <h3 class="text-center fw-bold mb-0">
                    ▶️ Start Exam
                </h3>
            </div>

            <div class="card-body p-5">

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0" role="alert" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: white;">
                        <strong>Error!</strong> {{ $errors->first() }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ url('/exam/start') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Exam Code</label>
                        <input type="text" name="exam_code" class="form-control form-control-lg" placeholder="Enter exam code" required
                               style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Exam Password</label>
                        <input type="password" name="exam_password" class="form-control form-control-lg" placeholder="Enter password" required
                               style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                    </div>

                    <hr style="border-top: 2px solid #e8ecf1;">

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Your Name</label>
                        <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter your full name" required
                               style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Roll Number</label>
                        <input type="text" name="roll_no" class="form-control form-control-lg" placeholder="Enter your roll number" required
                               style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; padding: 14px; font-weight: 600; border-radius: 10px; cursor: pointer;" onmouseover="this.style.boxShadow='0 10px 25px rgba(245, 87, 108, 0.4)';" onmouseout="this.style.boxShadow='';">
                            ▶️ Start Exam
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
