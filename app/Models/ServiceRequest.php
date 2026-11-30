<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $fillable = [
        'user_id', 'service_type', 'plan_id', 'plan_name',
        'plan_price', 'address', 'instructions',
    ];
}