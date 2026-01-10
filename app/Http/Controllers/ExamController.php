<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function create()
    {
        return view('exam.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'exam_type'         => 'required|string|max:100',
            'section_count'     => 'required|integer|min:1',
            'exam_code'         => 'required|string|max:50|unique:exams,exam_code',
            'exam_password'     => 'required|string|min:4',
            'duration_minutes' => 'required|integer|min:1',
            'start_at' => 'required|date|after_or_equal:now',
            'end_at'            => 'required|date|after:start_at',

            // Result options
            'is_result_published' => 'nullable',
            'result_publish_at'   => 'nullable|date|after:end_at',
        ]);

        /**
         * ❌ Prevent both manual + scheduled publish together
         */
        if (
            $request->filled('is_result_published') &&
            $request->filled('result_publish_at')
        ) {
            return back()
                ->withErrors([
                    'result_publish_at' =>
                        'You can either publish the result immediately or schedule it, not both.',
                ])
                ->withInput();
        }

        $exam = Exam::create([
            'organization_name' => $validated['organization_name'],
            'exam_type'         => $validated['exam_type'],
            'section_count'     => $validated['section_count'],
            'exam_code'         => strtoupper($validated['exam_code']),
            'exam_password'     => $validated['exam_password'], // ✅ no hash
            'duration_minutes' => $validated['duration_minutes'],
            'start_at'          => $validated['start_at'],
            'end_at'            => $validated['end_at'],

            'is_result_published' => $request->has('is_result_published'),
            'result_publish_at'   => $request->has('is_result_published')
                ? null
                : ($validated['result_publish_at'] ?? null),
        ]);

        return redirect("/exam/{$exam->id}/sections")
            ->with('success', 'Exam created successfully. Please add sections.');
    }

    public function showResume()
    {
        return view('exam.resume');
    }

    public function resumeExam(Request $request)
    {
        $validated = $request->validate([
            'exam_code'     => 'required|string|max:50',
            'exam_password' => 'required|string|min:4',
        ]);

        // Find exam by code and password
        $exam = Exam::where('exam_code', strtoupper($validated['exam_code']))
            ->where('exam_password', $validated['exam_password'])
            ->first();

        if (!$exam) {
            return back()
                ->withErrors([
                    'exam_code' => 'Invalid exam code or password. Please try again.',
                ])
                ->withInput();
        }

        // Check if exam already has sections
        if ($exam->sections()->count() > 0) {
            return redirect("/exam/{$exam->id}/questions")
                ->with('success', 'Exam resumed. Add more questions or review existing sections.');
        }

        // If no sections, redirect to create sections
        return redirect("/exam/{$exam->id}/sections")
            ->with('success', 'Exam resumed. Please add sections.');
    }
}
