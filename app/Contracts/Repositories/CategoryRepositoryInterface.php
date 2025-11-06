<?php

namespace App\Contracts\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface CategoryRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get categories with relationships.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getWithRelations(int $perPage = 15): LengthAwarePaginator;

    /**
     * Get primary categories.
     *
     * @return Collection
     */
    public function getPrimaryCategories(): Collection;

    /**
     * Get sub-categories.
     *
     * @return Collection
     */
    public function getSubCategories(): Collection;

    /**
     * Get active categories.
     *
     * @return Collection
     */
    public function getActiveCategories(): Collection;
}

