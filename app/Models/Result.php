<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'student_id',
        'exam_id',
        'total_questions',
        'correct_answers',
        'score'
    ];

    // Result belongs to student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Result belongs to exam
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
