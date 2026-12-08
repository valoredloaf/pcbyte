<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = User::where('role', 'technician')
            ->withCount([
                'assignedRequests as open_jobs' => fn ($q) => $q->whereIn('status', ['pending', 'in_progress']),
                'assignedRequests as done_jobs' => fn ($q) => $q->where('status', 'completed'),
            ])
            ->orderBy('name')
            ->get();

        return view('admin.technicians', compact('technicians'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|exists:users,email'], [
            'email.exists' => 'No account has that email. Ask them to register first.',
        ]);

        $user = User::where('email', $data['email'])->first();

        if ($user->role === 'admin') {
            return back()->withErrors(['email' => 'That account is an admin.']);
        }

        $user->forceFill(['role' => 'technician'])->save();

        return back()->with('status', $user->name . ' is now a technician.');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'technician') {
            $user->forceFill(['role' => 'customer'])->save();
        }

        return back()->with('status', 'Technician removed.');
    }
}