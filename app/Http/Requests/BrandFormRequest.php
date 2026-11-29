<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrandFormRequest extends FormRequest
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
        $brand = $this->route('brand');

        return [
            'uuid' => ['required', 'uuid', Rule::unique('brands', 'uuid')->ignore($brand)],

            'name' => ['required', 'string', 'max:255'],

            'image' => ['nullable', 'image'],
            'is_active' => ['nullable', 'boolean'],

        ];
    }
    protected function prepareForValidation(): void
    {
        $brand = $this->route('brand');
        $isActive = $this->input('is_active');

        if ($isActive === null || $isActive === '') {
            $isActive = $brand?->is_active ?? 1;
        }

        $this->merge([
            'uuid' => $brand?->uuid ?? (string) Str::uuid(),
            'is_active' => $isActive,
        ]);
    }
}
