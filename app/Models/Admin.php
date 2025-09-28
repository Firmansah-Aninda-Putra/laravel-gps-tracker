<?php
// File: app/Models/Admin.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'username',
        'password',
        'name',
        'gps_active',
        'latitude',
        'longitude',
        'last_updated',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'gps_active' => 'boolean',
        'last_updated' => 'datetime', // Menambahkan casting untuk last_updated
    ];
}