<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admission_no',
        'guardian_name',
        'gender',
        'address',
        'dob',
        'guardian_contact',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }


      protected static function booted()
    {
        static::creating(function ($student) {

            if (empty($student->admission_no)) {

                $lastStudent = Student::latest('id')->first();

                $nextNumber = $lastStudent
                    ? ((int) substr($lastStudent->admission_no, -4)) + 1
                    : 1;

                $student->admission_no =
                    'ADM-' . date('Y') . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
