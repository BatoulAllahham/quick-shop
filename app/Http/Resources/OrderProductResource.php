<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderProductResource extends JsonResource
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
            'product_id' => $this->product_id,
            'product_option_id' => $this->product_option_id,
            'name' => $this->product?->name,
            'option_name' => $this->option?->name,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'note' => $this->note,
            'total' => $this->price * $this->quantity,
        ];
    }
}
