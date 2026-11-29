<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryFormRequest extends FormRequest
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
        $category = $this->route('category');

        return [
            'uuid' => ['required', 'uuid', Rule::unique('categories', 'uuid')->ignore($category)],
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($category)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', 'in:0,1'],
            'popular' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keyword' => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $category = $this->route('category');
        $name = $this->input('name');

        $this->merge([
            'uuid' => $category?->uuid ?? (string) Str::uuid(),
            'slug' => is_string($name) ? Str::slug($name) : null,
            'popular' => $this->boolean('popular') ? 1 : 0,
        ]);
    }
}
