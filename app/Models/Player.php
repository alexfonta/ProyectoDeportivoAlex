<?php

/**
 * @author Alex Fonta
 * @version 1.0
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'name',
        'twitter',
        'instagram',
        'twitch',
        'photo',
        'visible',
        'age',
        'role',
    ];

    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_player')->withTimestamps();
    }
}
