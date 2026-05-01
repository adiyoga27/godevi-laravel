<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191', 'min:2'],
            'email' => ['required', 'email:rfc,dns', 'max:191'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'pax' => ['required', 'integer', 'min:1', 'max:100'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'special_note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
