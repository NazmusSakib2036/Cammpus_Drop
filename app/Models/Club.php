<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'university_id',
        'leader_id',
        'name',
        'slug',
        'description',
        'category',
        'logo',
        'banner',
        'is_verified',
    ];

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ClubMember::class);
    }

    public function designs(): HasMany
    {
        return $this->hasMany(Design::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(GroupCampaign::class);
    }
}

