<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ServiceRequest;
use App\Models\Subscription;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'ordersToday' => Order::whereDate('created_at', today())->count(),
            'pendingRepairs' => ServiceRequest::where('status', 'pending')->count(),
            'unpaidBills' => Bill::whereIn('status', [Bill::UNPAID, Bill::OVERDUE])->count(),
            'activeSubs' => Subscription::whereIn('status', ['active', 'overdue'])->count(),
            'recentOrders' => Order::with('user')->latest()->take(6)->get(),
            'toVerify' => Payment::with('bill')->where('status', Payment::PENDING)->latest()->take(6)->get(),
        ]);
    }
}