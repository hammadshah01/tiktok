<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'tags',
        'description',
        'video',
        'publisher',
        'producer',
        'genre',
        'pg',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function likes()
    {
        return $this->hasMany(Like::class, 'video_id');
    }
    public function share()
    {
        return $this->hasMany(Share::class, 'video_id');
    }
    public function comment()
    {
        return $this->hasMany(Comment::class, 'video_id');
    }

    public function bookmark()
    {
        return $this->hasMany(Wishlist::class, 'video_id');
    }
}
