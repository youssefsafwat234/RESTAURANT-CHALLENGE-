<?php

namespace App\DTOs;

class ProductDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        public readonly ?float $price = null,
        public readonly ?float $cost_price = null,
        public readonly ?int $available = null,
        public readonly ?int $category_id = null,
        public readonly ?string $image_url = null,
        public readonly ?bool $is_active = null,
        public readonly ?int $preparation_time = null,
    ) {}

    /**
     * Get the product data for creation.
     *
     * @return array
     */
    public function forCreation(): array
    {
        return $this->except(['id']);
    }

    /**
     * Get the product data for update.
     *
     * @return array
     */
    public function forUpdate(): array
    {
        return array_filter($this->except(['id']), fn($value) => $value !== null);
    }
}
