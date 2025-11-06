<?php

namespace App\Services;

use App\Contracts\Repositories\BranchRepositoryInterface;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\DTOs\BranchDTO;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BranchService
{
    public function __construct(
        private BranchRepositoryInterface $branchRepository,
        private OrderRepositoryInterface  $orderRepository
    )
    {
    }

    /**
     * Get all branches with pagination.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllBranches(int $perPage = 15): LengthAwarePaginator
    {
        return $this->branchRepository->paginate($perPage);
    }

    /**
     * Get active branches.
     *
     * @return Collection
     */
    public function getActiveBranches(): Collection
    {
        return $this->branchRepository->getActive();
    }

    /**
     * Get branch by ID.
     *
     * @param int $id
     * @return Branch
     */
    public function getBranchById(int|string $id): Branch
    {
        return $this->branchRepository->findOrFail($id);
    }


    /**
     * Create a new branch.
     *
     * @param BranchDTO $branchDTO
     * @return Branch
     */
    public function createBranch(BranchDTO $branchDTO): Branch
    {
        return $this->branchRepository->create($branchDTO->forCreation());

    }

    /**
     * Update an existing branch.
     *
     * @param int $id
     * @param BranchDTO $branchDTO
     * @return Branch
     */
    public function updateBranch(int|string $id, BranchDTO $branchDTO): Branch
    {
        return $this->branchRepository->update($id, $branchDTO->forUpdate());

    }

    /**
     * Delete a branch.
     *
     * @param int $id
     * @return bool
     */
    public function deleteBranch(int|string $id): bool
    {
        $ordersCount = $this->orderRepository->count(['branch_id' => $id]);

        if ($ordersCount > 0) {
            throw new \Exception(___('Cannot delete branch with existing orders'));
        }

        return $this->branchRepository->delete($id);

    }
}


