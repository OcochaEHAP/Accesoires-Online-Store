<?php

namespace App\Data;

use App\Http\Requests\StoreProductRequest;

class ProductData
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly float $costPrice,
        public readonly float $sellPrice,
        public readonly int $stock,
        public readonly ?string $sku,
        public readonly bool $isFeatured,
        public readonly bool $isActive,
    ) {}

    public static function fromRequest(StoreProductRequest $request): self
    {
        return new self(
            name: $request->string('name')->toString(),
            description: $request->input('description'),
            costPrice: (float) $request->input('cost_price'),
            sellPrice: (float) $request->input('sell_price'),
            stock: (int) $request->input('stock'),
            sku: $request->input('sku'),
            isFeatured: (bool) $request->boolean('is_featured'),
            isActive: (bool) $request->boolean('is_active'),
        );
    }
}
