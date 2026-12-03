<?php

namespace App\Actions\V1\Supermarket;

use App\Models\Category;

/**
 * Handles the creation of a new supermarket product category.
 *
 * @see \App\Http\Controllers\Api\V1\Supermarket\CategoryController::store()
 */
class CreateCategoryAction
{
    /**
     * Persist a new category record in the database.
     *
     * @param  array{name: string}  $data
     * @return Category
     */
    public function execute(array $data): Category
    {
        return Category::create([
            'name'        => $data['name'],
        ]);
    }
}