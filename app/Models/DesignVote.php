<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesignVote extends Model
{
    use HasFactory;

    protected $fillable = [
        'design_id',
        'user_id',
        'vote_type',
        'comment',
    ];

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

