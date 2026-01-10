<?php
namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function create($examId)
    {
        $exam = Exam::with('sections.questions')->findOrFail($examId);
        $sections = $exam->sections;

        return view('exam.questions', compact('exam', 'sections'));
    }

    public function store(Request $request, $examId)
    {
        $request->validate([
            'section_id' => 'required',
            'question_text' => 'required',
            'options' => 'required|array|min:2',
            'correct_option' => 'required',
        ]);

        $question = Question::create([
            'exam_id' => $examId,
            'section_id' => $request->section_id,
            'question_text' => $request->question_text,
            'question_type' => 'mcq',
        ]);

        foreach ($request->options as $index => $text) {
            Option::create([
                'question_id' => $question->id,
                'option_text' => $text,
                'is_correct' => $index == $request->correct_option,
            ]);
        }

        return back()->with('success', 'Question added');
    }

    public function storeAjax(Request $request, $examId)
    {
      $exam = \App\Models\Exam::findOrFail($examId);
      if ($exam->hasStarted()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Exam has already started. Editing is disabled.'
            ], 403);
        }
        $request->validate([
            'section_id' => 'required',
            'question_text' => 'required',
            'options' => 'required|array|min:2',
            'correct_option' => 'required|integer',
        ]);

        $section = \App\Models\Section::withCount('questions')
            ->findOrFail($request->section_id);

        // Safety check
        if ($section->questions_count >= $section->question_limit) {
            return response()->json([
                'status' => 'error',
                'message' => 'Section question limit reached'
            ], 422);
        }

        $question = \App\Models\Question::create([
            'exam_id' => $examId,
            'section_id' => $request->section_id,
            'question_text' => $request->question_text,
            'question_type' => 'mcq',
        ]);

        foreach ($request->options as $index => $text) {
            \App\Models\Option::create([
                'question_id' => $question->id,
                'option_text' => $text,
                'is_correct' => ($index == $request->correct_option),
            ]);
        }

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function review($examId)
    {
        $exam = Exam::with('sections.questions.options')->findOrFail($examId);
        return view('exam.questions-review', compact('exam'));
    }

    public function updateAjax(Request $request, \App\Models\Question $question)
    {
        $exam = $question->exam;

        // 🔒 Block editing if exam has started
        if ($exam->hasStarted()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Exam has already started. Editing is disabled.'
            ], 403);
        }

        // ✅ Validation
        $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'correct_option' => 'required|integer',
        ]);

        // ✅ Update question text
        $question->update([
            'question_text' => $request->question_text
        ]);

        // ✅ Update options
        foreach ($question->options as $index => $option) {
            $option->update([
                'option_text' => $request->options[$index],
                'is_correct' => ($index == $request->correct_option),
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Question updated successfully'
        ]);
    }

    public function destroyAjax(\App\Models\Question $question)
    {
        $exam = $question->exam;

        // 🔒 Block deletion if exam has started
        if ($exam->hasStarted()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Exam has already started. Deletion is disabled.'
            ], 403);
        }

        // ✅ Delete question (options will delete via cascade or relationship)
        $question->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Question deleted successfully'
        ]);
    }
}
