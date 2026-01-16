<?php

namespace App\Repositories;

use App\DTO\ProductIndexFilters;
use App\Enums\ProductSort;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function paginate(ProductIndexFilters $filters): LengthAwarePaginator
    {
        $query = Product::query();

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters->sort);

        return $query->paginate($filters->perPage)->withQueryString();
    }

    private function applyFilters(Builder $query, ProductIndexFilters $filters): void
    {
        $query->when($filters->query, function (Builder $builder, string $value): void {
            $builder->where('name', 'like', '%' . $value . '%');
        });

        $query->when($filters->priceFrom !== null, function (Builder $builder) use ($filters): void {
            $builder->where('price', '>=', $filters->priceFrom);
        });

        $query->when($filters->priceTo !== null, function (Builder $builder) use ($filters): void {
            $builder->where('price', '<=', $filters->priceTo);
        });

        $query->when($filters->categoryId !== null, function (Builder $builder) use ($filters): void {
            $builder->where('category_id', $filters->categoryId);
        });

        $query->when($filters->inStock !== null, function (Builder $builder) use ($filters): void {
            $builder->where('in_stock', $filters->inStock);
        });

        $query->when($filters->ratingFrom !== null, function (Builder $builder) use ($filters): void {
            $builder->where('rating', '>=', $filters->ratingFrom);
        });
    }

    private function applySorting(Builder $query, ?string $sort): void
    {
        $sort = $sort ?? ProductSort::Newest->value;

        switch ($sort) {
            case ProductSort::PriceAsc->value:
                $query->orderBy('price', 'asc');
                break;
            case ProductSort::PriceDesc->value:
                $query->orderBy('price', 'desc');
                break;
            case ProductSort::RatingDesc->value:
                $query->orderBy('rating', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
    }
}
