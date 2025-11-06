<?php

namespace App\DTOs;

class UserDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int    $id = null,
        public readonly ?string $name = null,
        public readonly ?string $email = null,
        public readonly ?string $password = null,
    )
    {
    }

    /**
     * Get the user data for creation.
     *
     * @return array
     */
    public function forCreation(): array
    {
        return $this->except(['id']);
    }

    /**
     * Get the user data for update.
     *
     * @return array
     */
    public function forUpdate(): array
    {
        return array_filter($this->except(['id']), fn($value) => $value !== null);
    }
}

