<?php

namespace App\Http\Resources\Orders;

use App\Http\Resources\Branches\BranchResource;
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
            'name' => $this->name,
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'status' => $this->status,
            'status_label' => $this->getStatusLabel(),
            'total_amount' => floatval($this->total_amount),
            'tax_amount' => floatval($this->tax_amount),
            'discount_amount' => floatval($this->discount_amount),
            'notes' => $this->notes,
            'branch_id' => $this->branch_id,
            'user_id' => $this->user_id,
            'branch' => new BranchResource($this->whenLoaded('branch')),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Get the status label.
     *
     * @return string|null
     */
    private function getStatusLabel(): ?string
    {
        return $this->getStatusEnum()?->getLabel() ?? ___('Unknown');
    }
}

