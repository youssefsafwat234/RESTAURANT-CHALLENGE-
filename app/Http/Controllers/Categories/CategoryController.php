<?php

namespace App\Http\Controllers\Categories;

use App\DTOs\CategoryDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Categories\StoreCategoryRequest;
use App\Http\Requests\Categories\UpdateCategoryRequest;
use App\Http\Resources\Categories\CategoryResource;
use App\Services\CategoryService;
use App\Support\APIResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        private CategoryService $categoryService
    )
    {
    }

    /**
     * Display a listing of the categories.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int)$request->get('per_page', 15);
        $categories = $this->categoryService->getAllCategories($perPage);
        return APIResponse::newInstance()
            ->setDataWithPagination($categories, CategoryResource::class)
            ->setStatusOK()
            ->build();
    }

    /**
     * Store a newly created category.
     *
     * @param StoreCategoryRequest $request
     * @return JsonResponse
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $categoryDTO = CategoryDTO::fromRequest($request);
        $category = $this->categoryService->createCategory($categoryDTO);

        return APIResponse::newInstance()
            ->setMessage(___('Category Created Successfully'))
            ->setData(new CategoryResource($category))
            ->setStatus(201)
            ->build();
    }

    /**
     * Display the specified category.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(int|string $id): JsonResponse
    {
        $category = $this->categoryService->getCategoryById($id);

        return APIResponse::newInstance()
            ->setData(new CategoryResource($category))
            ->setStatusOK()
            ->build();
    }

    /**
     * Update the specified category.
     *
     * @param UpdateCategoryRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(UpdateCategoryRequest $request, int|string $id): JsonResponse
    {
        $categoryDTO = CategoryDTO::fromRequest($request);
        $category = $this->categoryService->updateCategory($id, $categoryDTO);

        return APIResponse::newInstance()
            ->setMessage(___('Category Updated Successfully'))
            ->setData(new CategoryResource($category))
            ->setStatusOK()
            ->build();
    }

    /**
     * Remove the specified category.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function destroy(int|string $id): JsonResponse
    {
        $this->categoryService->deleteCategory($id);

        return APIResponse::newInstance()
            ->setMessage(___('Category Deleted Successfully'))
            ->setStatusOK()
            ->build();
    }
}

