<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamSubject extends Model
{
     protected $fillable = [
        'exam_id',
        'subject_id',
        'teacher_id',
        'full_marks',
        'pass_marks',
        'school_id',
        'exam_date',
    ];
    protected $casts = [
    'exam_date' => 'date',
];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }
    protected static function booted(): void
{
    static::creating(function ($examSubject) {
        if (auth()->check() && empty($examSubject->school_id)) {
            $examSubject->school_id = auth()->user()->school_id;
        }
    });
}
}
