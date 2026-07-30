<?php

namespace App\Models;

use Faker\Guesser\Name;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'cost_price',
        'sell_price',
        'stock',
        'available',

    ];


    public function product(): BelongsTo {
        return $this->belongsTo(Product::class);
    }
}
