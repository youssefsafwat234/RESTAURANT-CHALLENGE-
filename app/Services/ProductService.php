<?php

namespace App\Services;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\DTOs\ProductDTO;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    )
    {
    }

    /**
     * Get all products with pagination.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllProducts(int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->paginate($perPage);
    }


    /**
     * Get product by ID.
     *
     * @param int $id
     * @return Product
     */
    public function getProductById(int|string $id): Product
    {
        return $this->productRepository->findOrFail($id);
    }

    /**
     * Create a new product.
     *
     * @param ProductDTO $productDTO
     * @return Product
     */
    public function createProduct(ProductDTO $productDTO): Product
    {
        return $this->productRepository->create($productDTO->forCreation());
    }

    /**
     * Update an existing product.
     *
     * @param int $id
     * @param ProductDTO $productDTO
     * @return Product
     */
    public function updateProduct(int|string $id, ProductDTO $productDTO): Product
    {
        return $this->productRepository->update($id, $productDTO->forUpdate());
    }

    /**
     * Delete a product.
     *
     * @param int $id
     * @return bool
     */
    public function deleteProduct(int|string $id): bool
    {
        return $this->productRepository->delete($id);
    }


}


