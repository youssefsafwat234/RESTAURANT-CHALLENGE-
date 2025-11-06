<?php

namespace App\Contracts\Repositories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get orders by branch.
     *
     * @param int $branchId
     * @param array $columns
     * @param array $relations
     * @return Collection
     */
    public function getByBranch(int $branchId, array $columns = ['*'], array $relations = []): Collection;

    /**
     * Get orders by status.
     *
     * @param string $status
     * @param array $columns
     * @param array $relations
     * @return Collection
     */
    public function getByStatus(string $status, array $columns = ['*'], array $relations = []): Collection;

    /**
     * Get orders by date range.
     *
     * @param string $startDate
     * @param string $endDate
     * @param array $columns
     * @param array $relations
     * @return Collection
     */
    public function getByDateRange(string $startDate, string $endDate, array $columns = ['*'], array $relations = []): Collection;

    /**
     * Get orders with items and products.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getWithItemsAndProducts(int $perPage = 15): LengthAwarePaginator;

    /**
     * Calculate total revenue.
     *
     * @param array $filters
     * @return float
     */
    public function calculateTotalRevenue(array $filters = []): float;

    /**
     * Get revenue by branch.
     *
     * @param int $branchId
     * @param string|null $startDate
     * @param string|null $endDate
     * @return float
     */
    public function getRevenueByBranch(int $branchId, ?string $startDate = null, ?string $endDate = null): float;

    /**
     * Get orders statistics.
     *
     * @param array $filters
     * @return array
     */
    public function getOrdersStatistics(array $filters = []): array;
}


