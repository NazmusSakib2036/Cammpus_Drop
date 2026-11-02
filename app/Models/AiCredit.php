<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiCredit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'total_used',
        'tier',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

