<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupCampaignMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_campaign_id',
        'user_id',
        'size',
        'color',
        'quantity',
        'unit_price',
        'total_amount',
        'payment_status',
        'trx_id',
        'payment_method',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(GroupCampaign::class, 'group_campaign_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

