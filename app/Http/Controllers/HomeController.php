<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductListing;

class HomeController extends Controller
{
    public function index()
    {
        $hidden = ProductListing::where('is_listed', false)->pluck('product_id');

        $products = Product::whereNotIn('productID', $hidden)->orderBy('productName')->get();

        return view('home', compact('products'));
    }
}