<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = [
        'student_id',
        'question_id',
        'selected_option_id',
        'is_correct'
    ];

    // Answer belongs to student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Answer belongs to question
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    // Selected option
    public function option()
    {
        return $this->belongsTo(Option::class, 'selected_option_id');
    }
}
