<?php

namespace App\DTOs;

class BranchDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $name = null,
        public readonly ?string $address = null,
        public readonly ?string $phone = null,
        public readonly ?string $email = null,
        public readonly ?string $manager_name = null,
        public readonly ?int $retention_rate = null,
        public readonly ?bool $is_active = null,
        public readonly ?string $opening_time = null,
        public readonly ?string $closing_time = null,
    ) {}

    /**
     * Get the branch data for creation.
     *
     * @return array
     */
    public function forCreation(): array
    {
        return $this->except(['id']);
    }

    /**
     * Get the branch data for update.
     *
     * @return array
     */
    public function forUpdate(): array
    {
        return array_filter($this->except(['id']), fn($value) => $value !== null);
    }
}


