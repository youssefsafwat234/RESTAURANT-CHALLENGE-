<?php

namespace App\Http\Resources\Products;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'description' => $this->description,
            'price' => floatval($this->price),
            'cost_price' => floatval($this->cost_price),
            'available' => $this->available,
            'category' => new \App\Http\Resources\Categories\CategoryResource($this->whenLoaded('category')),
            'image_url' => $this->image_url,
            'is_active' => $this->is_active,
            'preparation_time' => $this->preparation_time,
            'profit_margin' => $this->calculateProfitMargin(),
            'stock_status' => $this->getStockStatus(),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Calculate profit margin percentage.
     *
     * @return float|null
     */
    private function calculateProfitMargin(): ?float
    {
        if (!$this->cost_price || $this->cost_price <= 0) {
            return null;
        }

        return round((($this->price - $this->cost_price) / $this->price) * 100, 2);
    }

    /**
     * Get stock status.
     *
     * @return string
     */
    private function getStockStatus(): string
    {
        return $this->resource->getStockStatus()->value;
    }
}
