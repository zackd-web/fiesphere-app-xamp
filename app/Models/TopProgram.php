<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopProgram extends Model
{
    protected $table = 'top_programs';
    
    protected $fillable = [
    'title',
    'description',
    'benefits',
    'is_popular',
    'image'
];

    protected $casts = [
        'benefits' => 'array',
        'is_popular' => 'boolean',
    ];
}
