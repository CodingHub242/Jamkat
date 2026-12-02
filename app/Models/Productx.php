<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    //protected $table = 'products';

    use HasFactory;

     protected $fillable = [
        'prod_name',
        'serial',
        'images',
        'shelf_location',
        'expiry_date',
    ];
    protected $casts = ['images' => 'array'];
}
