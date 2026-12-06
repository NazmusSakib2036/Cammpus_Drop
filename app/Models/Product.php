<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'base_price',
        'default_model_type',
        'is_customizable',
        'min_bulk_quantity',
        'featured_image',
        'gallery_images',
        'specifications',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'is_customizable' => 'boolean',
            'is_active' => 'boolean',
            'gallery_images' => 'array',
            'specifications' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(ProductMaterial::class);
    }

    public function designs(): HasMany
    {
        return $this->hasMany(Design::class);
    }

    /**
     * Normalize stored image URLs so legacy localhost/subdirectory/Unsplash paths resolve cleanly.
     */
    public static function normalizeImageUrl(?string $url, ?string $fallbackModelType = null): ?string
    {
        if (empty($url)) {
            return $fallbackModelType ? \App\Services\ProductMockupGenerator::defaultImagePath($fallbackModelType) : null;
        }

        if (str_starts_with($url, 'data:image')) {
            return $url;
        }

        if (preg_match('~^https?://images\.unsplash\.com/~i', $url)) {
            return $fallbackModelType ? \App\Services\ProductMockupGenerator::defaultImagePath($fallbackModelType) : null;
        }

        // Rewrite legacy local/XAMPP/localhost absolute URLs containing uploads/ or images/
        if (preg_match('~^https?://(?:localhost|127\.0\.0\.1)(?::\d+)?(?:/[^?#]*?)?/(uploads|images)/(.*)$~i', $url, $m)) {
            $clean = $m[1] . '/' . $m[2];
        } elseif (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        } else {
            $clean = ltrim($url, '/');
        }

        $baseUrl = request()?->getBaseUrl() ?? '';
        if (!empty($baseUrl) && !str_starts_with($clean, ltrim($baseUrl, '/'))) {
            return rtrim($baseUrl, '/') . '/' . $clean;
        }

        return '/' . $clean;
    }

    public function getFallbackImageUrlAttribute(): string
    {
        return self::normalizeImageUrl(
            \App\Services\ProductMockupGenerator::defaultImagePath($this->default_model_type),
            $this->default_model_type
        );
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return self::normalizeImageUrl($this->featured_image, $this->default_model_type)
            ?? $this->fallback_image_url;
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(GroupCampaign::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews()->where('is_approved', true)->avg('rating') ?? 5.0, 1);
    }

    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->where('is_approved', true)->count();
    }
}

