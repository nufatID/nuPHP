<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';

    protected $fillable = [
        'name',
        'username',
        'email',
        'password_hash',
        'role',
        'token',
    ];

    protected $hidden = [
        'password_hash',
        'token',
    ];
}
