<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function buyable(array $ids)
    {
        $hidden = ProductListing::where('is_listed', false)->pluck('product_id')->all();

        return Product::whereIn('productID', $ids)
            ->whereNotIn('productID', $hidden)
            ->get()
            ->keyBy('productID');
    }

    public function show(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $products = $this->buyable(array_keys($cart));

        $lines = [];
        $total = 0;
        foreach ($cart as $id => $qty) {
            $p = $products->get($id);
            if (! $p) {
                continue;
            }
            $sub = $p->sellingPrice * $qty;
            $total += $sub;
            $lines[] = ['id' => $id, 'name' => $p->productName, 'price' => $p->sellingPrice, 'qty' => $qty, 'sub' => $sub];
        }

        return view('cart', compact('lines', 'total'));
    }

    public function add(Request $request, int $id)
    {
        if (! $this->buyable([$id])->has($id)) {
            return back()->withErrors(['cart' => 'That product is not available.']);
        }

        $cart = $request->session()->get('cart', []);
        $cart[$id] = min(99, ($cart[$id] ?? 0) + 1);
        $request->session()->put('cart', $cart);

        return back()->with('status', 'Added to cart.');
    }

    public function update(Request $request)
    {
        $data = $request->validate(['qty' => 'required|array', 'qty.*' => 'integer|min:0|max:99']);

        $cart = [];
        foreach ($data['qty'] as $id => $qty) {
            if ((int) $qty > 0) {
                $cart[(int) $id] = (int) $qty;
            }
        }
        $request->session()->put('cart', $cart);

        return redirect()->route('cart')->with('status', 'Cart updated.');
    }

    public function remove(Request $request, int $id)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart');
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'fulfillment' => 'required|in:pickup,delivery',
            'delivery_address' => 'required_if:fulfillment,delivery|nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = $request->session()->get('cart', []);
        $products = $this->buyable(array_keys($cart));

        if ($products->isEmpty()) {
            return redirect()->route('cart')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $order = DB::transaction(function () use ($request, $data, $cart, $products) {
            $total = 0;
            foreach ($cart as $id => $qty) {
                if ($p = $products->get($id)) {
                    $total += $p->sellingPrice * $qty;
                }
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'fulfillment' => $data['fulfillment'],
                'delivery_address' => $data['fulfillment'] === 'delivery' ? $data['delivery_address'] : null,
                'total' => $total,
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart as $id => $qty) {
                if ($p = $products->get($id)) {
                    $order->items()->create([
                        'product_id' => $id,
                        'product_name' => $p->productName,
                        'unit_price' => $p->sellingPrice,
                        'quantity' => $qty,
                    ]);
                }
            }

            Bill::create([
                'user_id' => $request->user()->id,
                'type' => 'order',
                'order_id' => $order->id,
                'description' => 'Order #' . $order->id,
                'amount' => $total,
                'due_date' => now()->toDateString(),
                'status' => Bill::UNPAID,
            ]);

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('bills')->with('status', 'Order #' . $order->id . ' placed. Pay it below by cash or GCash.');
    }
}