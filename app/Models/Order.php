<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number',
        'user_id',
        'supplier_id',
        'group_campaign_id',
        'order_type',
        'status',
        'subtotal',
        'discount',
        'shipping_fee',
        'tax',
        'total',
        'payment_status',
        'payment_method',
        'trx_id',
        'shipping_address',
        'billing_address',
        'notes',
        'qr_code_url',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'shipping_address' => 'array',
            'billing_address' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(GroupCampaign::class, 'group_campaign_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function shipment(): HasOne
    {
        return $this->hasOne(Shipment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function getFormattedStatusAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->status));
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'bg-gray-500/20 text-gray-400 border-gray-500/30',
            'pending_confirmation', 'awaiting_payment' => 'bg-amber-500/20 text-amber-400 border-amber-500/30',
            'payment_confirmed', 'design_approval' => 'bg-cyan-500/20 text-cyan-400 border-cyan-500/30',
            'supplier_assigned', 'production_started', 'quality_check' => 'bg-purple-500/20 text-purple-400 border-purple-500/30',
            'ready_for_dispatch', 'shipped' => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
            'delivered' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
            'cancelled', 'refund_requested', 'refunded' => 'bg-rose-500/20 text-rose-400 border-rose-500/30',
            default => 'bg-slate-500/20 text-slate-400 border-slate-500/30',
        };
    }
}

