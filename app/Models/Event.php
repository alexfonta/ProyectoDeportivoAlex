<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public function likes()
    {
        return $this->belongsToMany(User::class, 'event_user_likes')->withTimestamps();
    }

    public function players()
    {
        return $this->belongsToMany(Player::class, 'event_player')->withTimestamps();
    }
}
