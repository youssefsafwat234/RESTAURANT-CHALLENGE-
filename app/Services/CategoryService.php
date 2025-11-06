<?php

namespace App\Services;

use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\DTOs\CategoryDTO;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class CategoryService
{
    public function __construct(
        private CategoryRepositoryInterface $categoryRepository
    )
    {
    }

    /**
     * Get all categories with pagination.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllCategories(int $perPage = 15): LengthAwarePaginator
    {
        return $this->categoryRepository->getWithRelations($perPage);
    }

    /**
     * Get category by ID.
     *
     * @param int $id
     * @return Category
     */
    public function getCategoryById(int|string $id): Category
    {
        return $this->categoryRepository->findOrFail($id, ['*'], ['parent', 'children', 'products']);
    }

    /**
     * Create a new category.
     *
     * @param CategoryDTO $categoryDTO
     * @return Category
     */
    public function createCategory(CategoryDTO $categoryDTO): Category
    {
        $data = $categoryDTO->forCreation();

        // Auto-generate slug if not provided
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        return $this->categoryRepository->create($data);
    }

    /**
     * Update a category.
     *
     * @param int $id
     * @param CategoryDTO $categoryDTO
     * @return Category
     */
    public function updateCategory(int $id, CategoryDTO $categoryDTO): Category
    {
        $data = $categoryDTO->forUpdate();

        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        return $this->categoryRepository->update($id, $data);
    }

    /**
     * Delete a category.
     *
     * @param int $id
     * @return bool
     */
    public function deleteCategory(int|string $id): bool
    {
        return $this->categoryRepository->delete($id);
    }


}

