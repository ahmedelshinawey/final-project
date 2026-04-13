<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'language',
        'theme'
    ];

    protected $hidden = [
        'password',
    ];

    // JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // Relations
    public function files()
    {
        return $this->hasMany(File::class, 'user_id', '_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'user_id', '_id');
    }

    public function summaries()
    {
        return $this->hasMany(Summary::class, 'user_id', '_id');
    }

    public function translations()
    {
        return $this->hasMany(Translation::class, 'user_id', '_id');
    }
}