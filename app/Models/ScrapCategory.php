<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScrapCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}