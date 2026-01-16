<?php

namespace App\Repositories;

use App\DTO\ProductIndexFilters;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function paginate(ProductIndexFilters $filters): LengthAwarePaginator;
}
