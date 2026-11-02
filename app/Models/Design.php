<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Design extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'club_id',
        'product_id',
        'title',
        'slug',
        'description',
        'preview_image',
        'print_file_url',
        'placement_data',
        'is_public',
        'is_approved_for_sale',
        'views_count',
        'likes_count',
        'sales_count',
    ];

    protected function casts(): array
    {
        return [
            'placement_data' => 'array',
            'is_public' => 'boolean',
            'is_approved_for_sale' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DesignVersion::class);
    }

    public function layers(): HasMany
    {
        return $this->hasMany(DesignLayer::class)->orderBy('layer_order');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(DesignVote::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function getUpvotesCountAttribute(): int
    {
        return $this->votes()->where('vote_type', 'up')->count();
    }

    public function getDownvotesCountAttribute(): int
    {
        return $this->votes()->where('vote_type', 'down')->count();
    }
}

