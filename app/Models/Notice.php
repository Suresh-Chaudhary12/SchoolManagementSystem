<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = [
        'title',
        'content',
        'posted_by_user_id',
    ];

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by_user_id');
    }
}
