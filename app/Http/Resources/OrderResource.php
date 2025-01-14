<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'user_id' => $this->user_id,
            'store_id' => $this->store_id,
            'store' => new StoreResource($this->store),
            'address_id' => $this->address_id,
            'address' => new AddressResource($this->address),
            'status_id' => $this->status_id,
            'status_name' => $this->status?->name,
            'total' => $this->total,
            'commission' => $this->commission,
            'order_products' => OrderProductResource::collection($this->orderProducts)
        ];
    }
}
