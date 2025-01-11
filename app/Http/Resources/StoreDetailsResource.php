<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreDetailsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_name' => $this->company_name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'address_description' => $this->address_description,
            'main_categories' => $this->main_categories_string,
            'categories' => StoreCategoryCollection::collection($this->categories)
        ];
    }
}
