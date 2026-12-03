<?php

namespace App\Http\Resources\V1\Supermarket;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms a Product model instance into a standardized JSON structure.
 *
 * @see \App\Models\Product
 */
class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $stock_quantity = (int) ($this->stock_quantity ?? 0);

        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description ?? null,
            'price'       => (float) $this->price,
            'stock_quantity'       => $stock_quantity,
            'is_in_stock' => $stock_quantity > 0,
            'image'       => $this->image_url ?? null,
            'category'    => $this->whenLoaded('category', fn() => [
                'id'   => $this->category->id,
                'name' => $this->category->name,
            ]),
            'created_at'  => $this->created_at?->toIso8601String(),
        ];
    }
}
