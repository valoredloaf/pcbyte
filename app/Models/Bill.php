<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bill extends Model
{
    public const UNPAID = 'unpaid';
    public const PENDING_VERIFICATION = 'pending_verification';
    public const PAID = 'paid';
    public const OVERDUE = 'overdue';

    protected $fillable = [
        'user_id', 'type', 'subscription_id', 'order_id', 'service_request_id',
        'description', 'amount', 'period_start', 'period_end', 'due_date',
        'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Invoice number shown to the customer, for example INV-000042. */
    public function invoiceNumber(): string
    {
        return 'INV-' . str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }
}