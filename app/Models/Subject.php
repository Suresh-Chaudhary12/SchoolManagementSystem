<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{

    use HasFactory;

    protected $fillable = [
        'subject_name',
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

    public function subjectTeachers()
    {
        return $this->hasMany(SubjectTeacher::class);
    }
    public function Teachers()
    {
        return $this->belongsToMany(Teacher::class, 'subject_teachers');
    }


    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function examSubjects()
    {
        return $this->hasMany(ExamSubject::class);
    }
}
