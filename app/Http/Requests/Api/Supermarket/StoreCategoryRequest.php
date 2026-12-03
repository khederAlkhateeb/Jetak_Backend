<?php

namespace App\Http\Requests\Api\Supermarket;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates incoming data for creating a new product category.
 *
 * @see \App\Http\Controllers\Api\V1\Supermarket\CategoryController::store()
 */
class StoreCategoryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ];
    }
}