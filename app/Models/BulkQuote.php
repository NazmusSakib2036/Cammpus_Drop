<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BulkQuote extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote_number',
        'user_id',
        'contact_name',
        'phone',
        'email',
        'university',
        'organization_name',
        'product_type',
        'fabric_preference',
        'quantity',
        'estimated_unit_price',
        'quoted_unit_price',
        'event_date',
        'notes',
        'admin_response',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'estimated_unit_price' => 'decimal:2',
            'quoted_unit_price' => 'decimal:2',
            'event_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30',
            'quoted' => 'bg-cyan-50 text-cyan-700 border-cyan-200 dark:bg-cyan-500/15 dark:text-cyan-300 dark:border-cyan-500/30',
            'approved', 'converted' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30',
            'closed' => 'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700',
            default => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300',
        };
    }
}
