<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'exam_id',
        'section_id',
        'question_text',
        'question_type'
    ];

    // Question belongs to exam
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    // Question belongs to section
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    // Question has many options
    public function options()
    {
        return $this->hasMany(Option::class);
    }

    // Question has many answers
    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
