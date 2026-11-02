<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroupCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'club_id',
        'creator_id',
        'product_id',
        'design_id',
        'title',
        'slug',
        'description',
        'target_quantity',
        'current_quantity',
        'min_order_qty',
        'base_price',
        'tier_1_qty',
        'tier_1_price',
        'tier_2_qty',
        'tier_2_price',
        'tier_3_qty',
        'tier_3_price',
        'deadline',
        'status',
        'cover_image',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'tier_1_price' => 'decimal:2',
            'tier_2_price' => 'decimal:2',
            'tier_3_price' => 'decimal:2',
            'deadline' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(GroupCampaignMember::class);
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(CampaignCandidate::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(CampaignVote::class);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(SupplierQuotation::class);
    }

    public function getProgressPercentageAttribute(): int
    {
        if ($this->target_quantity <= 0) return 0;
        return min(100, (int) round(($this->current_quantity / $this->target_quantity) * 100));
    }

    public function getCurrentTierPriceAttribute(): float
    {
        if ($this->current_quantity >= $this->tier_3_qty) {
            return (float) $this->tier_3_price;
        } elseif ($this->current_quantity >= $this->tier_2_qty) {
            return (float) $this->tier_2_price;
        } elseif ($this->current_quantity >= $this->tier_1_qty) {
            return (float) $this->tier_1_price;
        }
        return (float) $this->base_price;
    }

    public function isExpired(): bool
    {
        return $this->deadline->isPast();
    }
}

