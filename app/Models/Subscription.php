<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'business_id', 'plan', 'price_paid', 'currency',
        'payment_method', 'payment_ref',
        'starts_at', 'ends_at', 'status',
        'cancelled_at', 'cancel_reason', 'created_by',
    ];

    protected $casts = [
        'starts_at'    => 'datetime',
        'ends_at'      => 'datetime',
        'cancelled_at' => 'datetime',
        'price_paid'   => 'float',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where(fn($q) =>
                         $q->whereNull('ends_at')
                           ->orWhere('ends_at', '>', now())
                     );
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
