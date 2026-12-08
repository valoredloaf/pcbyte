<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HarvestRecord;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Services\RequestService;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function repairs(Request $request)
    {
        return $this->list($request, 'Repairs', ['repair_in_store', 'repair_home'], 'admin.repairs');
    }

    public function pisowifi(Request $request)
    {
        return $this->list($request, 'PisoWiFi', ['installation', 'pisowifi_repair', 'pisowifi_harvest'], 'admin.pisowifi');
    }

    private function list(Request $request, string $title, array $types, string $route)
    {
        $status = $request->query('status');

        $requests = ServiceRequest::with(['user', 'technician', 'harvestRecords'])
            ->whereIn('service_type', $types)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.requests', [
            'title' => $title,
            'route' => $route,
            'status' => $status,
            'requests' => $requests,
            'technicians' => User::where('role', 'technician')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, ServiceRequest $serviceRequest, RequestService $service)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'assigned_to' => 'nullable|exists:users,id',
            'scheduled_at' => 'nullable|date',
        ]);

        if (! empty($data['assigned_to']) && User::where('id', $data['assigned_to'])->where('role', 'technician')->doesntExist()) {
            return back()->withErrors(['assigned_to' => 'Pick a technician.']);
        }

        if ($serviceRequest->status !== 'completed') {
            $serviceRequest->update([
                'assigned_to' => $data['assigned_to'] ?? null,
                'scheduled_at' => $data['scheduled_at'] ?? null,
            ]);
            $service->setStatus($serviceRequest, $data['status']);
        }

        return back()->with('status', 'Request #' . $serviceRequest->id . ' saved.');
    }

    public function harvest(Request $request, ServiceRequest $serviceRequest)
    {
        $data = $request->validate(['amount_collected' => 'required|numeric|min:0|max:9999999', 'notes' => 'nullable|string|max:255']);

        HarvestRecord::create([
            'service_request_id' => $serviceRequest->id,
            'technician_id' => $serviceRequest->assigned_to,
            'amount_collected' => $data['amount_collected'],
            'collected_at' => now(),
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('status', 'Harvest recorded.');
    }
}