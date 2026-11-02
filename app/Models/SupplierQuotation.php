<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierQuotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'order_id',
        'group_campaign_id',
        'unit_price',
        'total_price',
        'estimated_days',
        'sample_notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'estimated_days' => 'integer',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(GroupCampaign::class, 'group_campaign_id');
    }
}

