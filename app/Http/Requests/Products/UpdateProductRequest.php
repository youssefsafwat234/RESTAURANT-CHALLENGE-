<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
        $productId = $this->route('product');

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('products', 'name')->ignore($productId)
            ],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'price' => ['sometimes', 'numeric', 'min:0', 'max:99999.99'],
            'cost_price' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:99999.99'],
            'available' => ['sometimes', 'integer', 'min:0', 'max:99999'],
            'category_id' => ['sometimes', 'nullable', 'integer', Rule::exists('categories', 'id')->where('is_active', true)],
            'category' => ['sometimes', 'string', 'max:100'],
            'image_url' => ['sometimes', 'nullable', 'url', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
            'preparation_time' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:300'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'cost_price' => ___('cost price'),
            'image_url' => ___('image URL'),
            'is_active' => ___('active status'),
            'preparation_time' => ___('preparation time'),
            'category_id' => ___('category'),
        ];
    }
}

