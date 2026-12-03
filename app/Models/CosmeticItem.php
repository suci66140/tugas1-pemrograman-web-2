<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CosmeticItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'sku',
        'name',
        'shade_or_variant',
        'price',
        'stock',
        'expired_at',
    ];

    protected $casts = [
        'expired_at' => 'date',
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}