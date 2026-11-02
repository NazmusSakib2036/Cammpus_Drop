<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesignLayer extends Model
{
    use HasFactory;

    protected $fillable = [
        'design_id',
        'layer_type',
        'layer_order',
        'content',
        'properties',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
            'layer_order' => 'integer',
        ];
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }
}

