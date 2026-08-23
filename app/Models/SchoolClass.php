<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $fillable = [
        'name',
        'teacher_id',
        'school_id',
    ];

    public function classTeacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subjects', 'school_class_id', 'subject_id');
    }
    public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}
public function school()
    {
        return $this->belongsTo(School::class);
    }

}