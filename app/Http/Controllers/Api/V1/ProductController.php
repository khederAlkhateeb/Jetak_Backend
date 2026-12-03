<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\Supermarket\GetProductsAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Supermarket\ListProductsRequest;
use App\Http\Resources\V1\Supermarket\ProductResource;
use App\Actions\V1\Supermarket\CreateProductAction;
use App\Http\Requests\Api\Supermarket\StoreProductRequest;
use App\Actions\V1\Supermarket\UpdateProductAction;
use App\Http\Requests\Api\Supermarket\UpdateProductRequest;
use App\Models\Product;


/**
 * Manages supermarket products browsing and inventory operations.
 *
 * @see \App\Models\Product
 */
class ProductController extends Controller
{
    /**
     * @param  GetProductsAction  $getProductsAction
     * @param  CreateProductAction  $createProductAction
     * @param  UpdateProductAction  $updateProductAction
     */
    public function __construct(
        private readonly GetProductsAction $getProductsAction,
        private readonly CreateProductAction $createProductAction,
        private readonly UpdateProductAction $updateProductAction
    ) {}

    /**
     * Display a paginated list of available supermarket products.
     *
     * @param  ListProductsRequest  $request
     */
    public function index(ListProductsRequest $request)
    {
        $products = $this->getProductsAction->execute($request->validated());

        return $this->successResponse(
            data: [
                'products' => ProductResource::collection($products),
            ],
            message: 'Products retrieved successfully',
            code: 200,
            meta: [
                'total' => $products->total(),
                'per_page' => $products->perPage(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
            ]
        );
    }


    /**
     * Store a newly created product in the supermarket.
     *
     * @param  StoreProductRequest  $request
     */
    public function store(StoreProductRequest $request)
    {
        $product = $this->createProductAction->execute($request->validated());

        return $this->successResponse(
            data: [
                'product' => new ProductResource($product),
            ],
            message: 'Product created successfully',
            code: 201,
            meta: []
        );
    }


    /**
     * Update an existing product's details, price, or stock quantity.
     *
     * @param  UpdateProductRequest  $request
     * @param  Product  $product
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $updatedProduct = $this->updateProductAction->execute($product, $request->validated());

        return $this->successResponse(
            data: [
                'product' => new ProductResource($updatedProduct),
            ],
            message: 'Product updated successfully',
            code: 200,
            meta: []
        );
    }
}