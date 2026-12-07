<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HarvestRecord extends Model
{
    protected $fillable = ['service_request_id', 'technician_id', 'amount_collected', 'collected_at', 'notes'];

    protected function casts(): array
    {
        return [
            'amount_collected' => 'decimal:2',
            'collected_at' => 'datetime',
        ];
    }

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}