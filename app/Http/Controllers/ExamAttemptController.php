<?php
namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Student;
use App\Models\Answer;
use App\Models\Option;
use Illuminate\Http\Request;

class ExamAttemptController extends Controller
{
    /**
     * Show start exam form
     */
    public function showStartForm()
    {
        return view('exam.start');
    }

    /**
     * Validate & start exam
     */
    public function startExam(Request $request)
    {
        $request->validate([
            'exam_code' => 'required',
            'exam_password' => 'required',
            'name' => 'required',
            'roll_no' => 'required',
        ]);

        $exam = Exam::where('exam_code', $request->exam_code)
            ->where('exam_password', $request->exam_password)
            ->first();

        if (!$exam) {
            return back()->withErrors('Invalid exam code or password');
        }

        // ✅ Check if exam has questions
        if ($exam->questions()->count() === 0) {
            return back()->withErrors('This exam has not been set up properly. No questions have been added yet. Please contact the administrator.');
        }

        // ⏱ Global exam time check
        if (now()->lt($exam->start_at) || now()->gt($exam->end_at)) {
            return back()->withErrors('Exam is not active at this time');
        }

        // 🚫 Prevent multiple attempts
        $alreadyAttempted = Student::where('exam_id', $exam->id)
            ->where('roll_no', $request->roll_no)
            ->exists();

        if ($alreadyAttempted) {
            return back()->withErrors('You have already attempted this exam');
        }

        // ✅ Create student attempt
        $student = Student::create([
            'exam_id' => $exam->id,
            'name' => $request->name,
            'roll_no' => $request->roll_no,
            'started_at' => now(),
        ]);

        return redirect("/exam/{$exam->id}/attempt/{$student->id}");
    }

    /**
     * Attempt exam page
     */
    public function attempt(Exam $exam, Student $student)
    {
        // ⏱ Calculate student end time
        $endTime = $student->started_at
            ->copy()
            ->addMinutes($exam->duration_minutes);

        if (now()->gt($endTime)) {
            return redirect('/')->withErrors('Exam time is over');
        }

        $remainingSeconds = now()->diffInSeconds($endTime);

        $exam->load('sections.questions.options');

        return view('exam.attempt', compact(
            'exam',
            'student',
            'remainingSeconds'
        ));
    }

    /**
     * Submit exam
     */
    public function submitExam(Request $request)
    {
        foreach ($request->answers ?? [] as $questionId => $optionId) {
            $isCorrect = Option::where('id', $optionId)->where('is_correct', true)->exists();

            Answer::create([
                'student_id' => $request->student_id,
                'question_id' => $questionId,
                'selected_option_id' => $optionId,
                'is_correct' => $isCorrect,
            ]);
        }

        $student = Student::findOrFail($request->student_id);
        $student->update(['submitted_at' => now()]);

        $exam = $student->exam;

        // 🔑 DECISION POINT
        if ($exam->isResultVisible()) {
            return redirect('/exam/result?exam_code=' . $exam->exam_code . '&roll_no=' . $student->roll_no);
        }

        // ❌ Result not published yet
        return view('exam.result-waiting', [
            'exam' => $exam,
            'student' => $student
        ]);
    }
}
