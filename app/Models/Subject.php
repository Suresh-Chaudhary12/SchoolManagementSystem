<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{

    use HasFactory;

    protected $fillable = [
        'subject_name',
        'school_id',
        'code',
    ];

    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }
    public function schoolclasses()
    {
        return $this->belongsToMany(SchoolClass::class);
    }

    public function enrollments()
    {
        return $this->belongsToMany(Enrollment::class, 'enrollment_subjects');
    }
    public function Teachers()
    {
        return $this->belongsToMany(Teacher::class, 'subject_teachers');
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function examSubjects()
    {
        return $this->hasMany(ExamSubject::class);
    }
}
