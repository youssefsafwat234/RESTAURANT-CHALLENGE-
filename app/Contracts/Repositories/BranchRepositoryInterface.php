<?php

namespace App\Contracts\Repositories;

use Illuminate\Database\Eloquent\Collection;

interface BranchRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get active branches.
     *
     * @param array $columns
     * @param array $relations
     * @return Collection
     */
    public function getActive(array $columns = ['*'], array $relations = []): Collection;

    /**
     * Get branch with orders.
     *
     * @param int $branchId
     * @return \App\Models\Branch|null
     */
    public function getWithOrders(int $branchId): ?\App\Models\Branch;

    /**
     * Get branches performance.
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @return Collection
     */
    public function getPerformance(?string $startDate = null, ?string $endDate = null): Collection;
}


