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
        'phone',
        'school_id',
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
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    protected static function booted(): void
    {
        static::deleting(function ($student) {
            $student->user?->delete();
        });
    }
}
