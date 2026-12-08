<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\HarvestRecord;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ServiceRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function range(Request $request): array
    {
        $from = Carbon::parse($request->query('from', now()->startOfMonth()->toDateString()))->startOfDay();
        $to = Carbon::parse($request->query('to', now()->toDateString()))->endOfDay();

        return [$from, $to];
    }

    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);

        $paid = Payment::where('status', Payment::APPROVED)->whereBetween('verified_at', [$from, $to]);

        return view('admin.reports', [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'cash' => (clone $paid)->where('method', 'cash')->sum('amount'),
            'gcash' => (clone $paid)->where('method', 'gcash')->sum('amount'),
            'orders' => Order::whereBetween('created_at', [$from, $to])->where('status', '!=', 'cancelled')->count(),
            'requests' => ServiceRequest::whereBetween('created_at', [$from, $to])->count(),
            'harvest' => HarvestRecord::whereBetween('collected_at', [$from, $to])->sum('amount_collected'),
            'outstanding' => Bill::whereIn('status', [Bill::UNPAID, Bill::OVERDUE, Bill::PENDING_VERIFICATION])->sum('amount'),
            'overdue' => Bill::where('status', Bill::OVERDUE)->count(),
        ]);
    }

    public function export(Request $request)
    {
        [$from, $to] = $this->range($request);

        $payments = Payment::with(['bill', 'user'])
            ->where('status', Payment::APPROVED)
            ->whereBetween('verified_at', [$from, $to])
            ->orderBy('verified_at')
            ->get();

        return response()->streamDownload(function () use ($payments) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Invoice', 'Customer', 'Description', 'Method', 'Reference', 'Amount']);
            foreach ($payments as $p) {
                fputcsv($out, [
                    $p->verified_at?->format('Y-m-d H:i'),
                    $p->bill?->invoiceNumber(),
                    $p->user?->name,
                    $p->bill?->description,
                    $p->method,
                    $p->reference_number,
                    $p->amount,
                ]);
            }
            fclose($out);
        }, 'pcbyte-payments-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}