<?php

namespace App\Actions\V1\Supermarket;

use App\Models\Product;
use App\Services\ImageUploadService;
use Illuminate\Http\UploadedFile;
use Throwable;

class UpdateProductAction
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService
    ) {}

    public function execute(Product $product, array $data): Product
    {
        $payload  = [];
        $oldImage = $product->image;
        $newImage = null;

        if (array_key_exists('category_id', $data)) {
            $payload['category_id'] = (int) $data['category_id'];
        }

        if (array_key_exists('name', $data)) {
            $payload['name'] = $data['name'];
        }

        if (array_key_exists('price', $data)) {
            $payload['price'] = round((float) $data['price'], 2);
        }

        if (array_key_exists('stock_quantity', $data)) {
            $payload['stock_quantity'] = (int) $data['stock_quantity'];
        }

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $newImage = $this->imageUploadService->store($data['image'], 'products');
            $payload['image'] = $newImage;
        } elseif (! empty($data['remove_image'])) {
            $payload['image'] = null;
        }

        try {
            if ($payload !== []) {
                $product->update($payload);
            }
        } catch (Throwable $e) {
            $this->imageUploadService->delete($newImage);
            throw $e;
        }

        // Remove the old file only after the DB update succeeded.
        if (array_key_exists('image', $payload)) {
            $this->imageUploadService->delete($oldImage);
        }

        return $product->fresh(['category']);
    }
}