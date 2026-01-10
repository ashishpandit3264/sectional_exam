@extends('layouts.app')

@section('content')
<div class="row justify-content-center" style="background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%); min-height: 100vh; padding: 40px 0;">
    <div class="col-md-9 col-lg-8">

        <div class="card shadow-lg border-0">
            <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h2 class="text-center fw-bold mb-0">
                    📝 Create New Exam
                </h2>
            </div>

            <div class="card-body p-5">

                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0" role="alert" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); color: white;">
                    <strong>Validation Error!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
@endif
                <form method="POST" action="{{ url('/exam/store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold" style="color: #2c3e50;">Organization Name</label>
                            <input type="text" name="organization_name" class="form-control form-control-lg"
                                   placeholder="Enter organization name" required
                                   style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold" style="color: #2c3e50;">Exam Type</label>
                            <input type="text" name="exam_type" class="form-control form-control-lg"
                                   placeholder="e.g. Aptitude Test" required
                                   style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Number of Sections</label>
                        <input type="number" name="section_count" class="form-control form-control-lg"
                              min="1" placeholder="e.g. 4" required
                              style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Max Candidates (Optional)</label>
                        <input type="number" name="max_candidates" class="form-control form-control-lg"
                               placeholder="Leave empty if unlimited"
                               style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold" style="color: #2c3e50;">Exam Code</label>
                            <input type="text" name="exam_code" class="form-control form-control-lg"
                                   placeholder="Unique exam code" required
                                   style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold" style="color: #2c3e50;">Exam Password</label>
                            <input type="password" name="exam_password" class="form-control form-control-lg"
                                   placeholder="Set exam password" required
                                   style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Exam Duration (in minutes)</label>
                        <input type="number" name="duration_minutes" class="form-control form-control-lg"
                               min="1" placeholder="e.g. 60" required
                               style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold" style="color: #2c3e50;">Start Date & Time</label>
                            <input type="datetime-local" name="start_at" class="form-control form-control-lg" required
                                   style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold" style="color: #2c3e50;">End Date & Time</label>
                            <input type="datetime-local" name="end_at" class="form-control form-control-lg" required
                                   style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                        </div>
                    </div>

                    <div class="form-check mb-4 p-3" style="background: #f0f4ff; border-radius: 10px;">
                        <input type="checkbox" name="is_result_published" class="form-check-input" value="1">
                        <label class="form-check-label fw-semibold" style="color: #2c3e50;">
                            ✅ Publish result immediately after exam
                        </label>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold" style="color: #2c3e50;">Result Publish Date & Time (Optional)</label>
                        <input type="datetime-local" name="result_publish_at" class="form-control form-control-lg"
                               style="border: 2px solid #e8ecf1; border-radius: 10px; padding: 12px 15px;">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 14px; font-weight: 600; border-radius: 10px; cursor: pointer;" onmouseover="this.style.boxShadow='0 10px 25px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.boxShadow='';">
                            🚀 Create Exam
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
