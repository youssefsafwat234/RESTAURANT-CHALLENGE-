<?php

namespace App\DTOs;

class OrderDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int    $id = null,
        public readonly ?string $name = null,
        public readonly ?int    $branch_id = null,
        public readonly ?string $customer_name = null,
        public readonly ?string $customer_email = null,
        public readonly ?string $customer_phone = null,
        public readonly ?string $user_id = null,
        public readonly ?string $status = null,
        public readonly ?float  $total_amount = null,
        public readonly ?float  $tax_amount = null,
        public readonly ?float  $discount_amount = null,
        public readonly ?string $notes = null,
        public readonly ?array  $items = null,
    )
    {
    }

    /**
     * Get the order data for creation.
     *
     * @return array
     */
    public function forCreation(): array
    {
        return $this->except(['id', 'items']);
    }

    /**
     * Get the order data for update.
     *
     * @return array
     */
    public function forUpdate(): array
    {
        return array_filter($this->except(['id', 'items']), fn($value) => $value !== null);
    }

    /**
     * Get the order items data.
     *
     * @return array
     */
    public function getItems(): array
    {
        return $this->items ?? [];
    }
}


