<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'fabric_details',
        'sku',
        'selling_price',
        'marked_price',
        'stock_quantity',
        'images',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'selling_price' => 'decimal:2',
        'marked_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function getDiscountPercentageAttribute(): int
    {
        if ($this->marked_price > $this->selling_price && $this->marked_price > 0) {
            return (int) round((($this->marked_price - $this->selling_price) / $this->marked_price) * 100);
        }
        return 0;
    }

    public function getPrimaryImageAttribute(): string
    {
        if (is_array($this->images) && count($this->images) > 0) {
            return $this->images[0];
        }
        return 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&q=80';
    }

    public function getAvailableSizesAttribute(): array
    {
        return $this->variants->pluck('size')->unique()->values()->all();
    }

    public function getAvailableColorsAttribute(): array
    {
        return $this->variants->pluck('color')->unique()->values()->all();
    }

    public function getIsInStockAttribute(): bool
    {
        return $this->stock_quantity > 0 || $this->variants()->where('stock_quantity', '>', 0)->exists();
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }
}
