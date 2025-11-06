<?php

namespace App\Repositories;

use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    /**
     * Get categories with relationships.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getWithRelations(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['parent', 'children', 'products'])
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get primary categories.
     *
     * @return Collection
     */
    public function getPrimaryCategories(): Collection
    {
        return $this->model->whereNull('parent_id')->get();
    }

    /**
     * Get sub-categories.
     *
     * @return Collection
     */
    public function getSubCategories(): Collection
    {
        return $this->model->whereNotNull('parent_id')->get();
    }

    /**
     * Get active categories.
     *
     * @return Collection
     */
    public function getActiveCategories(): Collection
    {
        return $this->model->where('is_active', true)->get();
    }
}

