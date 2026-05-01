<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:category_events,id'],
            'village_id' => ['nullable', 'exists:village_details,id'],
            'name' => ['required', 'string', 'max:191'],
            'slug' => ['nullable', 'string', 'max:191', 'unique:events,slug'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'location' => ['required', 'string'],
            'date_event' => ['required', 'date'],
            'date_event_end' => ['nullable', 'date', 'after_or_equal:date_event'],
            'duration' => ['nullable', 'string', 'max:100'],
            'itinerary' => ['nullable', 'string'],
            'inclusion' => ['nullable', 'string'],
            'exclusion' => ['nullable', 'string'],
            'additional' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'is_free' => ['boolean'],
            'is_active' => ['boolean'],
            'default_img' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'meta_title' => ['nullable', 'string', 'max:191'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ];
    }
}
