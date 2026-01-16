<?php

namespace App\Services;

use App\DTO\ProductIndexFilters;
use App\Repositories\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function list(ProductIndexFilters $filters): LengthAwarePaginator
    {
        return $this->products->paginate($filters);
    }
}
