<?php

namespace App\Http\Requests\Product;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CreateProductFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'uuid' => ['required', 'uuid', Rule::unique('products', 'uuid')->ignore($product)],
            'category_id' => ['required', 'integer'],
            'brand_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'min:3', 'max:255', Rule::unique('products', 'name')->ignore($product)],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($product)],
            'small_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'original_price' => ['required', 'integer'],
            'selling_price' => ['required', 'integer'],
            'image' => ['nullable', 'image'],
            'quantity' => ['required', 'integer'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keyword' => ['nullable', 'string'],
            'is_trending' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],

        ];
    }
    protected function prepareForValidation(): void
    {
        $product = $this->route('product');
        $name = $this->input('name');
        $isTrending = $this->input('is_trending');
        $isActive = $this->input('is_active');

        if ($isTrending === null || $isTrending === '') {
            $isTrending = $product?->is_trending ?? 1;
        }


        if ($isActive === null || $isActive === '') {
            $isActive = $product?->is_active ?? 1;
        }

        $this->merge([
            'uuid' => $category?->uuid ?? (string) Str::uuid(),
            'slug' => is_string($name) ? Str::slug($name) : null,
            'is_trending' => $isTrending,
            'is_active' => $isActive,
        ]);
    }
}
