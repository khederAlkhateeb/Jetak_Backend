<?php

namespace App\Http\Requests\Api\Supermarket;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates incoming payload data for updating an existing supermarket product,
 * its price, stock quantity, or category assignment.
 *
 * @see \App\Http\Controllers\Api\V1\Supermarket\ProductController::update()
 */
class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id'    => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'name'           => ['sometimes', 'required', 'string', 'max:255'],
            'price'          => ['sometimes', 'required', 'numeric', 'min:0.01', 'max:1000000'],
            'stock_quantity' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000000'],
            'image'        => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=100,min_height=100,max_width=4000,max_height=4000'],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }
}
