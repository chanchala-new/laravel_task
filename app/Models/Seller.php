<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
class Seller extends Model
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'email',
        'mobile_no',
        'country',
        'state',
        'skills',
        'password'
    ];

    protected $hidden = ['password','remember_token',];

    protected $casts = [
        'skills' => 'array',
    ];
}
