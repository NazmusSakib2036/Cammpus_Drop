<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customization extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'design_id',
        'title',
        'config_json',
        'preview_front',
        'preview_back',
    ];

    protected function casts(): array
    {
        return [
            'config_json' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }

    public function getPreviewFrontUrlAttribute(): ?string
    {
        return $this->formatImageUrl($this->preview_front);
    }

    public function getPreviewBackUrlAttribute(): ?string
    {
        return $this->formatImageUrl($this->preview_back);
    }

    private function formatImageUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        if (str_starts_with($url, 'data:image') || str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        $clean = ltrim($url, '/');
        $baseUrl = request()->getBaseUrl(); // e.g. /Software_Engineering/Cammpus_Drop
        if (!empty($baseUrl) && !str_starts_with($clean, ltrim($baseUrl, '/'))) {
            return rtrim($baseUrl, '/') . '/' . $clean;
        }

        return '/' . $clean;
    }
}

