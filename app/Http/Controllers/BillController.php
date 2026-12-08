<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Services\BillingService;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $bills = $request->user()->bills()
            ->with(['payments' => fn ($q) => $q->latest()])
            ->orderByRaw("FIELD(status, 'overdue', 'unpaid', 'pending_verification', 'paid')")
            ->orderBy('due_date')
            ->get();

        return view('bills', compact('bills'));
    }

    public function gcash(Request $request, Bill $bill, BillingService $billing)
    {
        abort_unless($bill->user_id === $request->user()->id, 403);

        if (! in_array($bill->status, [Bill::UNPAID, Bill::OVERDUE], true)) {
            return back()->withErrors(['reference_number' => 'This bill cannot be paid right now.']);
        }

        $data = $request->validate([
            'reference_number' => 'required|string|max:50|unique:payments,reference_number',
            'screenshot' => 'required|image|max:4096',
        ], [
            'reference_number.unique' => 'That GCash reference number was already used.',
        ]);

        $path = $request->file('screenshot')->store('gcash', 'public');
        $billing->submitGcash($bill, trim($data['reference_number']), $path);

        return back()->with('status', 'Payment sent. We will verify it shortly.');
    }
}