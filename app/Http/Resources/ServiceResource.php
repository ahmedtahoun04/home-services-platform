<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'description' => $this->description,
            'price' => (float) $this->price,
            'rating' => (float) $this->rating,
            'is_active' => (bool) $this->is_active,
            'image_url' => $this->image_path ? asset('storage/'.$this->image_path) : null,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
