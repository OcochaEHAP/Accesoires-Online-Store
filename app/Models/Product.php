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
        // 'image',

        'sku',
        // 'featured',
        'has_variants',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sell_price' => 'decimal:2',
        'featured' => 'boolean',
        'available' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function variants(): HasMany {
        return $this->hasMany(ProductVariant::class);
    }

   public static function generateUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {

        $slug = Str::slug($name);

        $originalSlug = $slug;

        $count = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {

            $slug = $originalSlug . '-' . $count;

            $count++;
        }

        return $slug;
    }



    /**
     * The price to actually charge: sale price if set and lower, else regular price.
     */
    public function getFinalPriceAttribute(): float
    {
        if ($this->sell_price && $this->sell_price < $this->price) {
            return (float) $this->sell_price;
        }

        return (float) $this->price;
    }

    public function getIsOnSaleAttribute(): bool
    {
        return $this->sell_price !== null && $this->sell_price < $this->price;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image
            ? asset('storage/products/' . $this->image)
            : null;
    }

    public function getInStockAttribute(): bool
    {
        return $this->stock > 0;
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('available', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
}
