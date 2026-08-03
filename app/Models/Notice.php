<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = [
        'title',
        'content',
        'posted_by',
        'posted_date',
        'description',
    ];

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
