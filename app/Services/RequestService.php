<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RequestService
{
    public function __construct(private BillingService $billing)
    {
    }

    public function setStatus(ServiceRequest $request, string $status): void
    {
        $was = $request->status;

        if ($was === 'completed' || $was === $status) {
            return;
        }

        DB::transaction(function () use ($request, $status) {
            $request->update(['status' => $status]);

            if ($status === 'completed' && $request->service_type === 'installation' && $request->user_id && $request->plan_id) {
                $plan = Plan::find($request->plan_id);
                $user = User::find($request->user_id);

                if ($plan && $user) {
                    $this->billing->activateSubscription($user, $plan);
                }
            }
        });
    }
}