<?php

namespace App\Http\Resources\Branches;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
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
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'manager_name' => $this->manager_name,
            'retention_rate' => $this->retention_rate,
            'is_active' => $this->is_active,
            'opening_time' => $this->opening_time?->format('H:i'),
            'closing_time' => $this->closing_time?->format('H:i'),
            'is_open' => $this->isCurrentlyOpen(),
            'orders' => \App\Http\Resources\Orders\OrderResource::collection($this->whenLoaded('orders')),
            'orders_count' => $this->when(isset($this->orders_count), $this->orders_count),
            'total_revenue' => $this->when(isset($this->total_revenue), $this->total_revenue),
            'average_order_value' => $this->when(isset($this->average_order_value), $this->average_order_value),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Check if the branch is currently open.
     *
     * @return bool
     */
    private function isCurrentlyOpen(): bool
    {
        if (!$this->is_active || !$this->opening_time || !$this->closing_time) {
            return false;
        }

        $now = now()->format('H:i');
        $opening = (string)$this->opening_time;
        $closing = (string)$this->closing_time;

        // Handle overnight hours (e.g., 22:00 to 06:00)
        if ($closing < $opening) {
            return $now >= $opening || $now <= $closing;
        }

        return $now >= $opening && $now <= $closing;
    }
}

