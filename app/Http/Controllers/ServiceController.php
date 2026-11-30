<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    private const TYPES = [
        'repair_in_store' => 'Repair (in-store)',
        'repair_home' => 'Repair (home service)',
        'pisowifi_repair' => 'PisoWiFi repair',
        'pisowifi_harvest' => 'PisoWiFi harvest',
    ];

    public function index()
    {
        return view('services', [
            'plans' => Plan::orderBy('price')->get(),
            'types' => self::TYPES,
        ]);
    }

    public function install(Request $request)
    {
        $data = $request->validate([
            'tier' => 'required|exists:plans,id',
            'install_address' => 'required|string|max:255',
        ]);
        $plan = Plan::findOrFail($data['tier']);
        ServiceRequest::create([
            'user_id' => Auth::id(),
            'service_type' => 'installation',
            'plan_id' => $plan->id,
            'plan_name' => $plan->name,
            'plan_price' => $plan->price,
            'address' => $data['install_address'],
        ]);

        return back()->with('status', 'Installation request saved.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_type' => 'required|in:' . implode(',', array_keys(self::TYPES)),
            'address' => 'nullable|required_unless:service_type,repair_in_store|string|max:255',
            'landmark' => 'nullable|string|max:2000',
        ]);
        ServiceRequest::create([
            'user_id' => Auth::id(),
            'service_type' => $data['service_type'],
            'address' => $data['address'] ?? null,
            'instructions' => $data['landmark'] ?? null,
        ]);

        return back()->with('status', 'Request submitted.');
    }
}