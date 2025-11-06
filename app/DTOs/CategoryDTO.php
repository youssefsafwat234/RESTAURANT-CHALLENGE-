<?php

namespace App\DTOs;

class CategoryDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int    $id = null,
        public readonly ?string $name = null,
        public readonly ?string $slug = null,
        public readonly ?string $description = null,
        public readonly ?int    $parent_id = null,
        public readonly ?bool   $is_active = null,
        public readonly ?int    $sort_order = null,
    )
    {
    }

    /**
     * Get the category data for creation.
     *
     * @return array
     */
    public function forCreation(): array
    {
        return array_filter($this->except(['id']) + [
                'is_active' => $this->is_active ?? true,
                'sort_order' => $this->sort_order ?? 0,
            ], fn($value) => $value !== null);
    }

    /**
     * Get the category data for update.
     *
     * @return array
     */
    public function forUpdate(): array
    {
        return array_filter($this->except(['id']), fn($value) => $value !== null);
    }
}

