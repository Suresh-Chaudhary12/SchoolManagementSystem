<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    //
    protected $fillable = [
        'user_id',
        'phone',
        'qualification',
        'joining_date',
        'address',
        'salary',
        'school_id',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_teachers');
    }
    public function classes()
    {
        return $this->hasMany(SchoolClass::class, 'class_teacher_id');
    }
    public function studentAttendances()
    {
        return $this->hasMany(StudentAttendance::class);
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function examSubjects()
    {
        return $this->hasMany(ExamSubject::class);
    }

    protected static function booted(): void
    {
        static::deleting(function ($teacher) {
            $teacher->user?->delete();
        });
    }
}
