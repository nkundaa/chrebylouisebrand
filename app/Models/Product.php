<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'colors'      => 'array',
            'color_names' => 'array',
            'sizes'       => 'array',
            'images'      => 'array',
            'in_stock'    => 'boolean',
            'is_new'      => 'boolean',
            'is_bestseller' => 'boolean',
        ];
    }
}
