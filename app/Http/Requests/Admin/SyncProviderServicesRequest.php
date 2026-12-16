<?php

namespace App\Http\Requests\Admin;

use App\Models\ProviderApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SyncProviderServicesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        $provider = $this->route('application');

        return [
            'service_ids' => ['sometimes', 'array'],
            'service_ids.*' => [
                'integer',
                Rule::exists('services', 'id')->where(fn ($query) => $query
                    ->where('is_active', true)->whereNull('provider_id')
                    ->where('category', $provider instanceof ProviderApplication ? $provider->service_category : null)),
            ],
        ];
    }
}
