<?php

namespace App\Http\Controllers\Branches;

use App\DTOs\BranchDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Branches\StoreBranchRequest;
use App\Http\Requests\Branches\UpdateBranchRequest;
use App\Http\Resources\Branches\BranchResource;
use App\Services\BranchService;
use App\Support\APIResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function __construct(
        private BranchService $branchService
    )
    {
    }

    /**
     * Display a listing of the branches.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $branches = $this->branchService->getAllBranches($perPage);
        return APIResponse::newInstance()
            ->setDataWithPagination($branches, BranchResource::class)
            ->setStatusOK()
            ->build();
    }

    /**
     * Store a newly created branch.
     *
     * @param StoreBranchRequest $request
     * @return JsonResponse
     */
    public function store(StoreBranchRequest $request): JsonResponse
    {
        $branchDTO = BranchDTO::fromRequest($request);
        $branch = $this->branchService->createBranch($branchDTO);

        return APIResponse::newInstance()
            ->setMessage(___('Branch Created Successfully'))
            ->setData(new BranchResource($branch))
            ->setStatus(201)
            ->build();
    }

    /**
     * Display the specified branch.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(int|string $id): JsonResponse
    {
        $branch = $this->branchService->getBranchById($id);

        return APIResponse::newInstance()
            ->setData(new BranchResource($branch))
            ->setStatusOK()
            ->build();
    }

    /**
     * Update the specified branch.
     *
     * @param UpdateBranchRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(UpdateBranchRequest $request, int|string $id): JsonResponse
    {
        $branchDTO = BranchDTO::fromRequest($request);
        $branch = $this->branchService->updateBranch($id, $branchDTO);

        return APIResponse::newInstance()
            ->setMessage(___('Branch Updated Successfully'))
            ->setData(new BranchResource($branch))
            ->setStatusOK()
            ->build();
    }

    /**
     * Remove the specified branch.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function destroy(int|string $id): JsonResponse
    {
        $this->branchService->deleteBranch($id);

        return APIResponse::newInstance()
            ->setMessage(___('Branch Deleted Successfully'))
            ->setStatusOK()
            ->build();
    }
}

