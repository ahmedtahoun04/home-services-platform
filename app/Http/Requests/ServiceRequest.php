<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    /** Access is already restricted by the 'admin' middleware on the routes. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // On create every main field is required; on update they are optional.
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'string', 'max:255'],
            'category' => [$required, 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => [$required, 'numeric', 'min:0', 'max:99999999'],
            // The rating column cannot be NULL (default 0): leave the field out
            // instead of sending null, otherwise the database would reject it.
            'rating' => ['sometimes', 'numeric', 'between:0,5'],
            'provider' => ['nullable', 'string', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'photo' => ['nullable', 'url:https', 'max:1500'],
            'experience' => ['nullable', 'integer', 'between:0,100'],
            'response_minutes' => ['nullable', 'integer', 'between:1,1440'],
            'languages' => ['nullable', 'array', 'max:15'],
            'languages.*' => ['string', 'max:30'],
            'areas' => ['nullable', 'array', 'max:39'],
            'areas.*' => ['string', Rule::in([...config('homely.districts'), 'All Istanbul'])],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
