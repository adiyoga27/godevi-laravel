<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:category_packages,id'],
            'village_id' => ['nullable', 'exists:village_details,id'],
            'name' => ['required', 'string', 'max:191'],
            'slug' => ['nullable', 'string', 'max:191', 'unique:packages,slug'],
            'description' => ['nullable', 'string'],
            'itineraries' => ['nullable', 'string'],
            'inclusion' => ['nullable', 'string'],
            'exclusion' => ['nullable', 'string'],
            'terms' => ['nullable', 'string'],
            'duration' => ['nullable', 'string', 'max:100'],
            'preparation' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'min_persons' => ['nullable', 'integer', 'min:1'],
            'max_persons' => ['nullable', 'integer', 'min:1'],
            'default_img' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'meta_title' => ['nullable', 'string', 'max:191'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ];
    }
}
