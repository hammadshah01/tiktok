<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Following extends Model
{
    protected $fillable = [
        'user_id',
        'follow_id'
    ];
    public function follower()
{
    return $this->belongsTo(User::class, 'follow_id');
}

}
