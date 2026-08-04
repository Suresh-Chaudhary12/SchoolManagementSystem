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
}
