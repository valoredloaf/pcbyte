<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductListing;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $products = Product::when($q !== '', fn ($query) => $query->where('productName', 'like', "%{$q}%")->orWhere('category', 'like', "%{$q}%"))
            ->orderBy('productName')
            ->get();

        $unlisted = ProductListing::where('is_listed', false)->pluck('product_id')->flip();

        return view('admin.products', compact('products', 'unlisted', 'q'));
    }

    public function toggle(int $id)
    {
        abort_unless(Product::where('productID', $id)->exists(), 404);

        $listing = ProductListing::firstOrNew(['product_id' => $id]);
        $listing->is_listed = ! ($listing->exists ? $listing->is_listed : true);
        $listing->save();

        return back()->with('status', 'Product is now ' . ($listing->is_listed ? 'Listed.' : 'Unlisted.'));
    }
}