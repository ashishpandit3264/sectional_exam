@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #f5f7ff 0%, #e8f4f8 100%); min-height: 100vh; padding: 40px 0;">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 text-white p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h3 class="mb-0 fw-bold">📚 Create Sections</h3>
                </div>

                <div class="card-body p-5">
                    <form method="POST">
                        @csrf

                        <div class="row">
                            @for($i=1; $i <= $exam->section_count; $i++)
                            <div class="col-md-6 mb-4">
                                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #e0c3fc 0%, #f5e5e0 100%); border-radius: 15px;">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold mb-3" style="color: #667eea;">📖 Section {{ $i }}</h6>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold" style="color: #2c3e50;">Section Name</label>
                                            <input type="text" name="sections[{{ $i }}][title]" class="form-control form-control-sm"
                                                   placeholder="e.g. Verbal Ability" required
                                                   style="border: 2px solid #e8ecf1; border-radius: 8px; padding: 10px 12px;">
                                        </div>

                                        <div>
                                            <label class="form-label fw-bold" style="color: #2c3e50;">Number of Questions</label>
                                            <input type="number" name="sections[{{ $i }}][question_limit]" class="form-control form-control-sm"
                                                   placeholder="e.g. 20" min="1" required
                                                   style="border: 2px solid #e8ecf1; border-radius: 8px; padding: 10px 12px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endfor
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 14px; font-weight: 600; border-radius: 10px; cursor: pointer;" onmouseover="this.style.boxShadow='0 10px 25px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.boxShadow='';">
                                ✅ Save Sections
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
