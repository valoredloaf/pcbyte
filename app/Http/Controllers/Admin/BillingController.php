<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Models\Subscription;
use App\Services\BillingService;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $bills = Bill::with('user')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('due_date')
            ->paginate(20)
            ->withQueryString();

        $subscriptions = Subscription::with(['user', 'plan'])->latest()->get();

        return view('admin.billing', compact('bills', 'subscriptions', 'status'));
    }

    public function cash(Request $request, Bill $bill, BillingService $billing)
    {
        if ($bill->status === Bill::PAID) {
            return back()->withErrors(['bill' => 'Already paid.']);
        }

        $billing->recordCash($bill, $request->user());

        return back()->with('status', $bill->invoiceNumber() . ' recorded as paid in cash.');
    }

    public function subscriptionStatus(Request $request, Subscription $subscription)
    {
        $data = $request->validate(['status' => 'required|in:suspended,active,cancelled']);

        $status = $data['status'];
        if ($status === 'active' && $subscription->bills()->where('status', Bill::OVERDUE)->exists()) {
            $status = 'overdue';
        }
        $subscription->update(['status' => $status]);

        return back()->with('status', 'Subscription updated.');
    }

    public function payments(Request $request)
    {
        $payments = Payment::with(['bill', 'user'])
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->latest()
            ->paginate(20);

        return view('admin.payments', compact('payments'));
    }

    public function approve(Request $request, Payment $payment, BillingService $billing)
    {
        if ($payment->status === Payment::PENDING) {
            $billing->approve($payment, $request->user());
        }

        return back()->with('status', 'Payment approved.');
    }

    public function reject(Request $request, Payment $payment, BillingService $billing)
    {
        $data = $request->validate(['reason' => 'nullable|string|max:255']);

        if ($payment->status === Payment::PENDING) {
            $billing->reject($payment, $request->user(), $data['reason'] ?? null);
        }

        return back()->with('status', 'Payment rejected.');
    }
}