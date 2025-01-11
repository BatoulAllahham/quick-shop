<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_name' => $this->company_name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'address_description' => $this->address_description,
            'categories' => $this->main_categories_string
        ];
    }
}
