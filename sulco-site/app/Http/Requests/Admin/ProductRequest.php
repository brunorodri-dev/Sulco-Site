<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'genre' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'year' => ['required', 'integer', 'min:1900', 'max:'.now()->year],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'badge' => ['nullable', 'string', 'max:255'],
            'colors' => ['required', 'array', 'size:3'],
            'colors.*' => ['required', 'string', 'max:20'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'price' => str_replace(',', '.', (string) $this->input('price')),
        ]);
    }
}
