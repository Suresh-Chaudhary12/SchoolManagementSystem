<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionRequest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'gender',
        'dob',
        'address',
        'guardian_name',
        'guardian_contact',
        'status',
        'remarks',
    ];
}
