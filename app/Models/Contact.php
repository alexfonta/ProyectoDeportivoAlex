<?php

/**
 * @author Alex Fonta
 * @version 1.0
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
        'user_id',
    ];

    /**
     * Relación con el usuario (si está autenticado)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
