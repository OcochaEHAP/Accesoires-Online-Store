<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'description',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Full URL to the category image (stored filename only in DB).
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image
            ? asset('storage/categories/' . $this->image)
            : null;
    }
}
