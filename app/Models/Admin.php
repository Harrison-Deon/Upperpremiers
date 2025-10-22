<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = [
        'email',
        'password',
        'last_login',
    ];

    protected $casts = [
        'last_login' => 'datetime',
    ];

    // Hide password when serializing
    protected $hidden = [
        'password',
    ];
}
