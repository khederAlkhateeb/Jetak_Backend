<?php

namespace App\Actions\V1\Supermarket;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Retrieves paginated supermarket products with category eager loading and stock filtering.
 *
 * @see \App\Http\Controllers\Api\V1\Supermarket\ProductController::index()
 */
class GetProductsAction
{
    /**
     * Execute the product listing query with optional filters including stock availability.
     *
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 15);
        $inStock = array_key_exists('in_stock', $filters) && $filters['in_stock'] !== null
            ? filter_var($filters['in_stock'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            : null;

        return Product::query()
            ->with(['category'])
            ->when(
                ! empty($filters['category_id']),
                fn ($query) => $query->where('category_id', $filters['category_id'])
            )
            ->when(
                ! empty($filters['search']),
                fn ($query) => $query->where('name', 'like', '%' . $filters['search'] . '%')
            )
            ->when(
                $inStock === true,
                fn ($query) => $query->where('stock_quantity', '>', 0)
            )
            ->when(
                $inStock === false,
                fn ($query) => $query->where('stock_quantity', '<=', 0)
            )
            ->latest()
            ->paginate($perPage);
    }
}