<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $filter = in_array($request->query('type'), ['orders', 'repairs', 'billings'], true) ? $request->query('type') : 'all';

        $rows = collect();

        if (in_array($filter, ['all', 'orders'], true)) {
            foreach ($user->orders()->with('items')->latest()->get() as $o) {
                $rows->push([
                    'title' => 'Order #' . $o->id,
                    'detail' => $o->items->map(fn ($i) => $i->quantity . ' x ' . $i->product_name)->implode(', ') . ' | ' . ucfirst($o->fulfillment),
                    'amount' => $o->total,
                    'status' => $o->status,
                    'date' => $o->created_at,
                ]);
            }
        }

        if (in_array($filter, ['all', 'repairs'], true)) {
            foreach ($user->serviceRequests()->latest()->get() as $s) {
                $rows->push([
                    'title' => Str::headline($s->service_type) . ($s->plan_name ? ' - ' . $s->plan_name : ''),
                    'detail' => $s->address ?: 'In store',
                    'amount' => $s->plan_price,
                    'status' => $s->status,
                    'date' => $s->created_at,
                ]);
            }
        }

        if (in_array($filter, ['all', 'billings'], true)) {
            foreach ($user->bills()->latest()->get() as $b) {
                $rows->push([
                    'title' => $b->invoiceNumber() . ' - ' . $b->description,
                    'detail' => 'Due ' . $b->due_date->format('M d, Y'),
                    'amount' => $b->amount,
                    'status' => $b->status,
                    'date' => $b->created_at,
                ]);
            }
        }

        $rows = $rows->sortByDesc('date')->values();

        return view('history', compact('rows', 'filter'));
    }
}