<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
   
    // Allow mass assignment
    protected $fillable = [
      
        'images', // JSON array of uploaded images
    ];

    // Cast images column to array automatically
    protected $casts = [
        'images' => 'array',
    ];
}
