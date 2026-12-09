<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'dancers_needed',
        'musicians_needed',
        'helpers_needed',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'is_active' => 'boolean',
        'dancers_needed' => 'integer',
        'musicians_needed' => 'integer',
        'helpers_needed' => 'integer',
    ];
}
