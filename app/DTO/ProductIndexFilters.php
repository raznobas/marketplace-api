<?php

namespace App\DTO;

class ProductIndexFilters
{
    public function __construct(
        public readonly ?string $query,
        public readonly ?float $priceFrom,
        public readonly ?float $priceTo,
        public readonly ?int $categoryId,
        public readonly ?bool $inStock,
        public readonly ?float $ratingFrom,
        public readonly ?string $sort,
        public readonly int $perPage,
    ) {
    }
}
