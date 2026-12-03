<?php

namespace App\Actions\V1\Supermarket;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class GetCategoriesAction
{
    /**
     * Retrieve product categories ordered cleanly for clients.
     *
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): Collection
    {
        return Category::query()
            ->when(
                ! empty($filters['search']),
                fn ($query) => $query->where('name', 'like', '%' . $filters['search'] . '%')
            )
            ->orderBy('id')
            ->get();
    }
}