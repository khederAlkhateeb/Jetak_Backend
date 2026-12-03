<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\Supermarket\CreateCategoryAction;
use App\Actions\V1\Supermarket\GetCategoriesAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Supermarket\StoreCategoryRequest;
use App\Http\Resources\V1\Supermarket\CategoryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Manages supermarket product categories for clients and store administrators.
 *
 * @see \App\Models\Category
 */
class CategoryController extends Controller
{
    /**
     * @param  GetCategoriesAction  $getCategoriesAction
     * @param  CreateCategoryAction  $createCategoryAction
     */
    public function __construct(
        private readonly GetCategoriesAction $getCategoriesAction,
        private readonly CreateCategoryAction $createCategoryAction,
    ) {}

    /**
     * Display a listing of product categories.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $categories = $this->getCategoriesAction->execute(
            $request->only(['search'])
        );

        return $this->successResponse(
            data: [
                'categories' => CategoryResource::collection($categories),
            ],
            message: 'Categories retrieved successfully',
            code: 200,
            meta: [
                'total' => $categories->count(),
            ]
        );
    }

    /**
     * Store a newly created product category.
     *
     * @param  StoreCategoryRequest  $request
     * @return JsonResponse
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->createCategoryAction->execute($request->validated());

        return $this->successResponse(
            data: [
                'category' => new CategoryResource($category),
            ],
            message: 'Category created successfully',
            code: 201,
            meta: []
        );
    }
}