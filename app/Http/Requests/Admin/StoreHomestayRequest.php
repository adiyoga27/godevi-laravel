<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreHomestayRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:category_homestay,id'],
            'village_id' => ['nullable', 'exists:village_details,id'],
            'name' => ['required', 'string', 'max:191'],
            'slug' => ['nullable', 'string', 'max:191', 'unique:homestay,slug'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'facilities' => ['nullable', 'string'],
            'is_breakfast' => ['boolean'],
            'additional_activities' => ['nullable', 'string'],
            'owner_name' => ['required', 'string', 'max:100'],
            'check_in_time' => ['required', 'string', 'max:20'],
            'check_out_time' => ['required', 'string', 'max:20'],
            'additional_notes' => ['nullable', 'string'],
            'map_embed' => ['nullable', 'string'],
            'map_lat' => ['nullable', 'numeric'],
            'map_lng' => ['nullable', 'numeric'],
            'max_guests' => ['nullable', 'integer', 'min:1'],
            'default_img' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'meta_title' => ['nullable', 'string', 'max:191'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ];
    }
}
