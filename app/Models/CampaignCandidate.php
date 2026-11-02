<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignCandidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_campaign_id',
        'design_id',
        'score',
        'vote_count',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(GroupCampaign::class, 'group_campaign_id');
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }
}

