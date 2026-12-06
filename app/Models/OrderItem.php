<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'design_id',
        'size',
        'color',
        'quantity',
        'unit_price',
        'total_price',
        'customization_data',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'quantity' => 'integer',
            'customization_data' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }

    public function getPreviewImageUrlAttribute(): string
    {
        // 1. Direct preview_front_url or preview_front in customization_data
        if (!empty($this->customization_data['preview_front_url'])) {
            return $this->customization_data['preview_front_url'];
        }
        if (!empty($this->customization_data['preview_front'])) {
            return $this->formatImageUrl($this->customization_data['preview_front']);
        }

        // 2. If customization_id is stored
        if (!empty($this->customization_data['customization_id'])) {
            $cust = Customization::find($this->customization_data['customization_id']);
            if ($cust && $cust->preview_front_url) {
                return $cust->preview_front_url;
            }
        }

        // 3. For orders where customization_data exists, resolve user's latest customization
        if (!empty($this->customization_data) && $this->order) {
            $cust = Customization::where('user_id', $this->order->user_id)
                ->where('product_id', $this->product_id)
                ->latest()
                ->first();
            if ($cust && $cust->preview_front_url) {
                return $cust->preview_front_url;
            }
        }

        // 4. Design preview if ordered via design
        if ($this->design && !empty($this->design->preview_image)) {
            return $this->formatImageUrl($this->design->preview_image);
        }

        // 5. Fallback to product featured image
        return $this->product?->featured_image_url ?? ($this->product?->featured_image ?? 'https://placehold.co/400x400/0f172a/6366f1?text=Merch+Item');
    }

    public function getDisplayTitleAttribute(): string
    {
        if (!empty($this->customization_data['title'])) {
            return $this->customization_data['title'];
        }
        if ($this->design && !empty($this->design->title)) {
            return $this->design->title;
        }
        return $this->product?->name ?? 'Merchandise Item';
    }

    public function getFabricNameAttribute(): ?string
    {
        return $this->customization_data['fabric_name'] ?? null;
    }

    public function getColorCmykAttribute(): string
    {
        return \App\Services\ColorConverter::formatCmyk($this->customization_data['product_color'] ?? $this->color);
    }

    public function getColorHexAttribute(): string
    {
        return \App\Services\ColorConverter::resolveHex($this->customization_data['product_color'] ?? $this->color);
    }

    public function getAiFileUrlAttribute(): ?string
    {
        $path = $this->customization_data['ai_print_file'] ?? null;
        if (!empty($path)) {
            return $this->formatImageUrl($path);
        }
        return null;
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
        $baseUrl = request()->getBaseUrl();
        if (!empty($baseUrl) && !str_starts_with($clean, ltrim($baseUrl, '/'))) {
            return rtrim($baseUrl, '/') . '/' . $clean;
        }

        return '/' . $clean;
    }
}

