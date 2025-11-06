<?php

namespace App\DTOs;

class AdminDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int    $id = null,
        public readonly ?string $name = null,
        public readonly ?string $email = null,
        public readonly ?string $password = null,
        public readonly ?bool   $is_active = null,
    )
    {
    }

    /**
     * Get the admin data for creation.
     *
     * @return array
     */
    public function forCreation(): array
    {
        return $this->except(['id', 'is_active']) + [
                'is_active' => $this->is_active ?? true,
            ];
    }

    /**
     * Get the admin data for update.
     *
     * @return array
     */
    public function forUpdate(): array
    {
        return array_filter($this->except(['id']), fn($value) => $value !== null);
    }
}

