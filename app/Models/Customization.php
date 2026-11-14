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

    /**
     * Determine if this design was created in the 2D Studio.
     */
    public function is2D(): bool
    {
        $config = $this->config_json ?? [];
        return ($config['editor_type'] ?? null) === '2d'
            || !empty($config['front_canvas'])
            || !empty($config['back_canvas']);
    }

    /**
     * Get the direct re-editing URL for this customization.
     */
    public function getEditUrl(): string
    {
        if ($this->is2D()) {
            return route('editor.index', ['customization_id' => $this->id]);
        }
        return route('customizer.studio') . '?product_id=' . $this->product_id;
    }

    /**
     * Get studio type badge styling and label.
     */
    public function getTypeBadge(): array
    {
        if ($this->is2D()) {
            return [
                'type' => '2d',
                'label' => '2D Studio Pro',
                'icon' => '🎨',
                'bg' => 'bg-violet-500/15',
                'text' => 'text-violet-600 dark:text-violet-400',
                'border' => 'border-violet-500/30',
            ];
        }

        return [
            'type' => '3d',
            'label' => '3D Customizer',
            'icon' => '⚡',
            'bg' => 'bg-cyan-500/15',
            'text' => 'text-cyan-600 dark:text-cyan-400',
            'border' => 'border-cyan-500/30',
        ];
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

