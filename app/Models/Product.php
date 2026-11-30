<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $connection = 'mock_products';
    protected $table = 'product';
    protected $primaryKey = 'productID';
    public $timestamps = false;
    protected $fillable = ['productName', 'category', 'sellingPrice'];
}