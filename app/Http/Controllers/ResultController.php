<?php
namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Student;
use App\Models\Answer;
use App\Models\Result;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function showResult(Request $request)
    {
        // If no query parameters, just show the search form
        if (!$request->has('exam_code') && !$request->has('roll_no')) {
            return view('exam.result');
        }

        // Validate the input
        $validated = $request->validate([
            'exam_code' => 'required|string',
            'roll_no' => 'required|string',
        ], [
            'exam_code.required' => 'Please enter exam code',
            'roll_no.required' => 'Please enter roll number',
        ]);

        // Find exam by code
        $exam = Exam::where('exam_code', $validated['exam_code'])->first();

        if (!$exam) {
            return back()->withErrors(['exam_code' => 'Invalid exam code. Please check and try again.']);
        }

        // Find student in this exam
        $student = Student::where('exam_id', $exam->id)
            ->where('roll_no', $validated['roll_no'])
            ->first();

        if (!$student) {
            return back()->withErrors(['roll_no' => 'No record found for this roll number in the exam.']);
        }

        // Check if exam has submitted
        if (!$student->submitted_at) {
            return back()->withErrors(['roll_no' => 'You have not submitted the exam yet.']);
        }

        // 🔒 RESULT VISIBILITY CHECK
        if (!$exam->isResultVisible()) {
            return view('exam.result-waiting', [
                'exam' => $exam,
                'message' => 'Thank you for appearing in the exam. Your result will be published soon.'
            ]);
        }

        // ✅ Calculate result
        $total = Answer::where('student_id', $student->id)->count();
        $correct = Answer::where('student_id', $student->id)
            ->where('is_correct', true)
            ->count();

        $percentage = $total > 0 ? round(($correct / $total) * 100, 2) : 0;

        return view('exam.result', compact(
            'exam',
            'student',
            'total',
            'correct',
            'percentage'
        ));
    }
}
