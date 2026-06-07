<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'stone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function userCards()
    {
        return $this->hasMany(UserCard::class);
    }

    public function gachaLogs()
    {
        return $this->hasMany(GachaLog::class);
    }
}