<?php

namespace App\Http\Controllers;

use App\Models\HarvestRecord;
use App\Models\ServiceRequest;
use App\Services\RequestService;
use Illuminate\Http\Request;

class TechnicianJobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = ServiceRequest::with(['user', 'harvestRecords'])
            ->where('assigned_to', $request->user()->id)
            ->orderByRaw("FIELD(status, 'in_progress', 'pending', 'completed', 'cancelled')")
            ->latest()
            ->get();

        return view('technician.jobs', compact('jobs'));
    }

    public function status(Request $request, ServiceRequest $serviceRequest, RequestService $requests)
    {
        abort_unless($serviceRequest->assigned_to === $request->user()->id, 403);

        $data = $request->validate(['status' => 'required|in:in_progress,completed']);
        $requests->setStatus($serviceRequest, $data['status']);

        return back()->with('status', 'Job updated.');
    }

    public function harvest(Request $request, ServiceRequest $serviceRequest)
    {
        abort_unless($serviceRequest->assigned_to === $request->user()->id, 403);

        $data = $request->validate(['amount_collected' => 'required|numeric|min:0|max:9999999', 'notes' => 'nullable|string|max:255']);

        HarvestRecord::create([
            'service_request_id' => $serviceRequest->id,
            'technician_id' => $request->user()->id,
            'amount_collected' => $data['amount_collected'],
            'collected_at' => now(),
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('status', 'Harvest recorded.');
    }
}