<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = [
        'exam_id',
        'title',
        'order_no',
        'question_limit'
    ];

    // Section belongs to exam
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    // Section has many questions
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
