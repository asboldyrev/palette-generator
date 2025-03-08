<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    // Разрешаем массовое назначение полей token и email
    protected $fillable = [
        'token',
        'email',
    ];

    public static function generateToken()
    {
        return Str::random(60);
    }
}
