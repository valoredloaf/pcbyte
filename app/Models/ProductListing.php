<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductListing extends Model
{
    protected $fillable = ['product_id', 'is_listed'];

    protected function casts(): array
    {
        return [
            'is_listed' => 'boolean',
        ];
    }
}