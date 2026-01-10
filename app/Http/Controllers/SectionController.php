<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function create($examId)
    {
        $exam = Exam::findOrFail($examId);
        return view('exam.sections', compact('exam'));
    }

    public function store(Request $request, $examId)
    {
        foreach ($request->sections as $section) {
            Section::create([
                'exam_id' => $examId,
                'title' => $section['title'],
                'question_limit' => $section['question_limit'],
            ]);
        }

        return redirect("/exam/{$examId}/questions");
    }
}
