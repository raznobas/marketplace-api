<?php

namespace App\Http\Requests;

use App\DTO\ProductIndexFilters;
use App\Enums\ProductSort;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'price_to' => ['nullable', 'numeric', 'min:0', 'gte:price_from'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'in_stock' => ['nullable', 'boolean'],
            'rating_from' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'sort' => ['nullable', 'string', Rule::in(ProductSort::values())],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $input = $this->all();

        if (array_key_exists('in_stock', $input)) {
            $normalized = filter_var($input['in_stock'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($normalized !== null) {
                $input['in_stock'] = $normalized;
            }
        }

        foreach (['price_from', 'price_to', 'rating_from'] as $key) {
            if (
                array_key_exists($key, $input)
                && $input[$key] !== null
                && $input[$key] !== ''
                && is_numeric($input[$key])
            ) {
                $input[$key] = (float) $input[$key];
            }
        }

        if (
            array_key_exists('category_id', $input)
            && $input['category_id'] !== null
            && $input['category_id'] !== ''
            && is_numeric($input['category_id'])
        ) {
            $input['category_id'] = (int) $input['category_id'];
        }

        if (
            array_key_exists('per_page', $input)
            && $input['per_page'] !== null
            && $input['per_page'] !== ''
            && is_numeric($input['per_page'])
        ) {
            $input['per_page'] = (int) $input['per_page'];
        }

        $this->replace($input);
    }

    public function filters(): ProductIndexFilters
    {
        $data = $this->validated();

        return new ProductIndexFilters(
            query: $data['q'] ?? null,
            priceFrom: $data['price_from'] ?? null,
            priceTo: $data['price_to'] ?? null,
            categoryId: $data['category_id'] ?? null,
            inStock: $data['in_stock'] ?? null,
            ratingFrom: $data['rating_from'] ?? null,
            sort: $data['sort'] ?? null,
            perPage: $data['per_page'] ?? 15,
        );
    }
}
