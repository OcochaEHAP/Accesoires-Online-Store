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



 

    // convenience: get "Model: iPhone 13, Color: Blue" as an array
    public function optionsSummary(): array
    {
        return $this->optionValues
            ->load('option')
            ->groupBy(fn ($v) => $v->option->name)
            ->map(fn ($group) => $group->pluck('value')->first())
            ->toArray();
    }

    // auto-generate display name like "iPhone 13 / Blue"
    public function generateDisplayName(): string
    {
        return $this->optionValues
            ->sortBy(fn ($v) => $v->option->sort_order)
            ->pluck('value')
            ->implode(' / ');
    }
}
