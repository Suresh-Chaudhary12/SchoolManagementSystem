<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    protected $fillable = [
        'name',
        'school_id',
        'start_date',
        'end_date',
        'is_active',
    ];
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
    public function academicYears()
    {
        return $this->hasMany(AcademicYear::class);
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
