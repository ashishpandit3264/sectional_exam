<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'exam_id',
        'name',
        'roll_no',
        'started_at',
        'submitted_at'
    ];

    protected $casts = [
        'started_at'   => 'datetime',
        'submitted_at' => 'datetime',
    ];

    // Student belongs to exam
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    // Student has many answers
    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    // Student has one result
    public function result()
    {
        return $this->hasOne(Result::class);
    }
}
