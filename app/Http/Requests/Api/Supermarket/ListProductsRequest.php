<?php

namespace App\Http\Requests\Api\Supermarket;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates query parameters for filtering, sorting, and paginating supermarket products.
 *
 * @see \App\Http\Controllers\Api\V1\Supermarket\ProductController::index()
 */
class ListProductsRequest extends FormRequest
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
     * Prepare the data for validation by normalizing boolean query parameters.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('in_stock')) {
            $this->merge([
                'in_stock' => filter_var($this->input('in_stock'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'search'      => ['nullable', 'string', 'max:100'],
            'in_stock'    => ['nullable', 'boolean'],
            'per_page'    => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}