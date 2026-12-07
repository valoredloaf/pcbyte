<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Billing rules for PCByte.
 *
 * - Each customer is billed on the day of the month they were activated (the due date follows activation).
 * - A bill is created LEAD_DAYS before its due date, and covers one month starting on the due date.
 * - An unpaid bill becomes Overdue the day after its due date. Overdue never suspends a connection by itself.
 *   The admin suspends manually by setting the subscription status to "suspended".
 */
class BillingService
{
    /** How many days before the due date a bill is created. */
    public const LEAD_DAYS = 5;

    /** Start a customer's internet subscription and create the first bill. */
    public function activateSubscription(User $user, Plan $plan, ?Carbon $startDate = null, float $discount = 0): Subscription
    {
        $start = ($startDate ?? now())->copy()->startOfDay();

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'start_date' => $start,
            'amount' => $plan->price,
            'discount' => $discount,
            'status' => 'active',
            'next_billing_date' => $start, // first bill is due on the activation date
        ]);

        $this->generateDueBills();

        return $subscription;
    }

    /**
     * Create the bills that are due within the next LEAD_DAYS days. Safe to run any number of times.
     *
     * @return int number of new bills created
     */
    public function generateDueBills(?Carbon $today = null): int
    {
        $today = ($today ?? now())->copy()->startOfDay();
        $horizon = $today->copy()->addDays(self::LEAD_DAYS);
        $created = 0;

        $subscriptions = Subscription::with('plan')
            ->whereIn('status', ['active', 'overdue']) // suspended and cancelled connections are not billed
            ->whereNotNull('next_billing_date')
            ->whereDate('next_billing_date', '<=', $horizon->toDateString())
            ->get();

        foreach ($subscriptions as $subscription) {
            $anchorDay = ($subscription->start_date ?? $subscription->next_billing_date)->day;

            while ($subscription->next_billing_date && $subscription->next_billing_date->lte($horizon)) {
                $due = $subscription->next_billing_date->copy();

                if ($subscription->end_date && $due->gt($subscription->end_date)) {
                    break;
                }

                $periodEnd = $this->nextDueDate($due, $anchorDay)->subDay();

                $bill = Bill::firstOrCreate(
                    ['subscription_id' => $subscription->id, 'due_date' => $due->toDateString()],
                    [
                        'user_id' => $subscription->user_id,
                        'type' => 'subscription',
                        'description' => sprintf(
                            'Internet plan %s (%s to %s)',
                            $subscription->plan->name ?? 'subscription',
                            $due->format('M j, Y'),
                            $periodEnd->format('M j, Y')
                        ),
                        'amount' => $subscription->monthlyAmount(),
                        'period_start' => $due->toDateString(),
                        'period_end' => $periodEnd->toDateString(),
                        'status' => Bill::UNPAID,
                    ]
                );

                if ($bill->wasRecentlyCreated) {
                    $created++;
                }

                $subscription->next_billing_date = $this->nextDueDate($due, $anchorDay);
            }

            $subscription->save();
        }

        return $created;
    }

    /**
     * Mark unpaid bills past their due date as Overdue, and flag the subscriptions that have one.
     *
     * @return int number of bills marked overdue
     */
    public function markOverdue(?Carbon $today = null): int
    {
        $today = ($today ?? now())->copy()->startOfDay();

        $count = Bill::where('status', Bill::UNPAID)
            ->whereDate('due_date', '<', $today->toDateString())
            ->update(['status' => Bill::OVERDUE]);

        Subscription::where('status', 'active')
            ->whereHas('bills', fn ($q) => $q->where('status', Bill::OVERDUE))
            ->update(['status' => 'overdue']);

        return $count;
    }

    /** The customer sends a GCash payment. It waits for the admin to check it. */
    public function submitGcash(Bill $bill, string $referenceNumber, string $screenshotPath): Payment
    {
        return DB::transaction(function () use ($bill, $referenceNumber, $screenshotPath) {
            $payment = Payment::create([
                'bill_id' => $bill->id,
                'user_id' => $bill->user_id,
                'method' => 'gcash',
                'amount' => $bill->amount,
                'reference_number' => $referenceNumber, // a duplicate reference is rejected by the unique index
                'screenshot_path' => $screenshotPath,
                'status' => Payment::PENDING,
            ]);

            $bill->update(['status' => Bill::PENDING_VERIFICATION]);

            return $payment;
        });
    }

    /** The admin received cash (in store or from a technician) and records it. It counts as paid right away. */
    public function recordCash(Bill $bill, User $admin): Payment
    {
        return DB::transaction(function () use ($bill, $admin) {
            $payment = Payment::create([
                'bill_id' => $bill->id,
                'user_id' => $bill->user_id,
                'method' => 'cash',
                'amount' => $bill->amount,
                'status' => Payment::APPROVED,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            $this->markBillPaid($bill);

            return $payment;
        });
    }

    /** The admin checked the GCash screenshot and reference, and approves the payment. */
    public function approve(Payment $payment, User $admin): void
    {
        DB::transaction(function () use ($payment, $admin) {
            $payment->update([
                'status' => Payment::APPROVED,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            $this->markBillPaid($payment->bill);
        });
    }

    /** The admin rejects the payment. The bill goes back to unpaid, or overdue if its due date has passed. */
    public function reject(Payment $payment, User $admin, ?string $reason = null): void
    {
        DB::transaction(function () use ($payment, $admin, $reason) {
            $payment->update([
                'status' => Payment::REJECTED,
                'verified_by' => $admin->id,
                'verified_at' => now(),
                'notes' => $reason,
            ]);

            $bill = $payment->bill;
            $bill->update([
                'status' => $bill->due_date->lt(now()->startOfDay()) ? Bill::OVERDUE : Bill::UNPAID,
            ]);
        });
    }

    private function markBillPaid(Bill $bill): void
    {
        $bill->update(['status' => Bill::PAID, 'paid_at' => now()]);

        if ($bill->subscription) {
            $this->refreshSubscriptionStatus($bill->subscription);
        }
    }

    /** Active when nothing is overdue, Overdue while a bill is overdue. Suspended and cancelled are never changed here. */
    private function refreshSubscriptionStatus(Subscription $subscription): void
    {
        if (! in_array($subscription->status, ['active', 'overdue'], true)) {
            return;
        }

        $hasOverdue = $subscription->bills()->where('status', Bill::OVERDUE)->exists();

        $subscription->update(['status' => $hasOverdue ? 'overdue' : 'active']);
    }

    /** One month later, keeping the activation day (so a customer activated on the 31st is billed on the last day of short months). */
    private function nextDueDate(Carbon $due, int $anchorDay): Carbon
    {
        $next = $due->copy()->startOfMonth()->addMonth();

        return $next->day(min($anchorDay, $next->daysInMonth));
    }
}