<?php

namespace App\Actions\V1\Supermarket;

use App\Models\Product;
use App\Services\ImageUploadService;
use Throwable;

class CreateProductAction
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService
    ) {}

    public function execute(array $data): Product
    {
        $imagePath = isset($data['image'])
            ? $this->imageUploadService->store($data['image'], 'products')
            : null;

        try {
            $product = Product::create([
                'category_id'    => $data['category_id'],
                'name'           => $data['name'],
                'price'          => round((float) $data['price'], 2),
                'stock_quantity' => (int) $data['stock_quantity'],
                'image'          => $imagePath,
            ]);
        } catch (Throwable $e) {
            // Don't leave an orphan file if the DB insert fails.
            $this->imageUploadService->delete($imagePath);
            throw $e;
        }

        return $product->load('category');
    }
}