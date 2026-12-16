<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Only active services can be booked.
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')->where('is_active', true)],
            'provider_id' => ['nullable', 'integer'],
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'booking_time' => ['required', 'string', Rule::in([...config('homely.slots'), ...config('homely.legacy_slots')])],
            'address' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'district' => ['required', Rule::in(config('homely.districts'))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
