<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Video;

class Like extends Model
{
    protected $fillable = [
        'user_id',
        'video_id',
    ];

    // A like belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // A like belongs to a video
    public function video()
    {
        return $this->belongsTo(Video::class, 'video_id');
    }
}
