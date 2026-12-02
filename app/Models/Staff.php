<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Staff extends Model
{
    protected $table = 'users';
    use HasFactory;

    protected $fillable = 
    [
        'name', 
        'email', 
        'password',
        'phone',
        'role_position'
    ];

    protected $casts = ['avatar' => 'array'];
}
