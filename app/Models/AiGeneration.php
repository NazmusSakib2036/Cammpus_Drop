<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiGeneration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'prompt',
        'enhanced_prompt',
        'category',
        'style',
        'primary_color',
        'secondary_color',
        'complexity',
        'theme',
        'generated_images',
        'selected_index',
        'credits_consumed',
        'provider',
        'status',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'generated_images' => 'array',
            'credits_consumed' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(AiGenerationLog::class);
    }
}

