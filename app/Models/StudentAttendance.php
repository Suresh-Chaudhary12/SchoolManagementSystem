<?php

namespace App\Models;

use App\Models\Enrollment;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Model;

class StudentAttendance extends Model
{
  protected $fillable = [
    'enrollment_id',
    'teacher_id',
    'date',
    'status',
    'school_id',
    'remarks',
];

public function enrollment()
{
    return $this->belongsTo(Enrollment::class);
}

public function teacher()
{
    return $this->belongsTo(Teacher::class);
}
public function school()
    {
        return $this->belongsTo(School::class);
    }
}
