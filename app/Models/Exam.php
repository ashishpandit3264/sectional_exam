<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Exam extends Model
{
    protected $fillable = [
        'organization_name',
        'exam_type',
        'section_count',
        'duration_minutes',
        'exam_code',
        'exam_password',
        'start_at',
        'end_at',
        'is_result_published',
        'result_publish_at',
    ];

    protected $casts = [
        'start_at'            => 'datetime',
        'end_at'              => 'datetime',
        'result_publish_at'   => 'datetime',
        'is_result_published' => 'boolean',
    ];

    /* =====================
       Relationships
    ====================== */

    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /* =====================
       Exam Helpers
    ====================== */

    public function hasStarted(): bool
    {
        return Carbon::now()->greaterThanOrEqualTo($this->start_at);
    }

    public function hasEnded(): bool
    {
        return Carbon::now()->greaterThan($this->end_at);
    }

    public function isResultVisible(): bool
    {
        if ($this->is_result_published) {
            return true;
        }

        if ($this->result_publish_at) {
            return now()->greaterThanOrEqualTo($this->result_publish_at);
        }

        return false;
    }

    public function resultStatus(): string
    {
        if ($this->is_result_published) {
            return 'Published';
        }

        if ($this->result_publish_at) {
            return 'Scheduled';
        }

        return 'Hidden';
    }
}
