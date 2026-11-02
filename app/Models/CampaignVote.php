<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignVote extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_campaign_id',
        'user_id',
        'rank_1_design_id',
        'rank_2_design_id',
        'rank_3_design_id',
        'feedback',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(GroupCampaign::class, 'group_campaign_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rank1Design(): BelongsTo
    {
        return $this->belongsTo(Design::class, 'rank_1_design_id');
    }

    public function rank2Design(): BelongsTo
    {
        return $this->belongsTo(Design::class, 'rank_2_design_id');
    }

    public function rank3Design(): BelongsTo
    {
        return $this->belongsTo(Design::class, 'rank_3_design_id');
    }
}

