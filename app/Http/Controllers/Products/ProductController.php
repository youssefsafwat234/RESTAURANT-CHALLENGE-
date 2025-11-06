<?php

namespace App\Http\Controllers\Products;

use App\DTOs\ProductDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Products\StoreProductRequest;
use App\Http\Requests\Products\UpdateProductRequest;
use App\Http\Resources\Products\ProductResource;
use App\Services\ProductService;
use App\Support\APIResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService
    )
    {
    }

    /**
     * Display a listing of the products.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $products = $this->productService->getAllProducts($perPage);
        return APIResponse::newInstance()
            ?->setDataWithPagination($products, ProductResource::class)
            ->setStatusOK()
            ->build();
    }

    /**
     * Store a newly created product.
     *
     * @param StoreProductRequest $request
     * @return JsonResponse
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $productDTO = ProductDTO::fromRequest($request);
        $product = $this->productService->createProduct($productDTO);

        return APIResponse::newInstance()
            ->setMessage(___('Product Created Successfully'))
            ->setData(new ProductResource($product))
            ->setStatus(201)
            ->build();
    }

    /**
     * Display the specified product.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(int|string $id): JsonResponse
    {
        $product = $this->productService->getProductById($id);

        return APIResponse::newInstance()
            ->setData(new ProductResource($product))
            ->setStatusOK()
            ->build();
    }

    /**
     * Update the specified product.
     *
     * @param UpdateProductRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(UpdateProductRequest $request, int|string $id): JsonResponse
    {
        $productDTO = ProductDTO::fromRequest($request);
        $product = $this->productService->updateProduct($id, $productDTO);

        return APIResponse::newInstance()
            ->setMessage(___('Product Updated Successfully'))
            ->setData(new ProductResource($product))
            ->setStatusOK()
            ->build();
    }

    /**
     * Remove the specified product.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function destroy(int|string $id): JsonResponse
    {
        $this->productService->deleteProduct($id);

        return APIResponse::newInstance()
            ->setMessage(___('Product Deleted Successfully'))
            ->setStatusOK()
            ->build();
    }
}

