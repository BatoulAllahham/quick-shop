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
            'address_id' => $this->address_id,
            'status_is'=>$this->status_is,
            'total'=>$this->total,
            'commission'=>$this->commission,
            'order_products'=>OrderProductResource::collection($this->whenLoaded('orderProducts'))
            ];
    }
}
