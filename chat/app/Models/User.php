<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;

class User extends Model implements Authenticatable
{
    use AuthenticatableTrait;

    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'auth_token',
        'token_expiry',
        'reset_token',
        'reset_token_expiry',
        'otp',
        'otp_expiry',
        'is_verified',
    ];

    protected $hidden = [
        'password',
        'auth_token',
        'reset_token',
        'otp',
    ];

    protected $casts = [
        'token_expiry' => 'datetime',
        'reset_token_expiry' => 'datetime',
        'otp_expiry' => 'datetime',
        'is_verified' => 'boolean',
    ];
}
