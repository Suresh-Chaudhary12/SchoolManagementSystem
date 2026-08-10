<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'exam_name',
        'section_id',
        'academic_year_id',
        'start_date',
        'end_date',
        'school_id',
    ];


    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function examSubjects()
    {
        return $this->hasMany(ExamSubject::class);
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
