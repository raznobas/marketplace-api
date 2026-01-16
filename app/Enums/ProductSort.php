<?php

namespace App\Enums;

enum ProductSort: string
{
    case PriceAsc = 'price_asc';
    case PriceDesc = 'price_desc';
    case RatingDesc = 'rating_desc';
    case Newest = 'newest';

    public static function values(): array
    {
        return array_map(static fn (self $sort) => $sort->value, self::cases());
    }
}
