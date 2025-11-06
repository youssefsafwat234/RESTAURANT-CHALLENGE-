<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    /**
     * OrderRepository constructor.
     *
     * @param Order $model
     */
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    /**
     * Get orders by branch.
     *
     * @param int $branchId
     * @param array $columns
     * @param array $relations
     * @return Collection
     */
    public function getByBranch(int $branchId, array $columns = ['*'], array $relations = []): Collection
    {
        return Cache::remember(
            "orders.branch.{$branchId}." . md5(serialize($columns) . serialize($relations)),
            now()->addMinutes(30),
            fn() => $this->model->with($relations)
                ->where('branch_id', $branchId)
                ->get($columns)
        );
    }

    /**
     * Get orders by status.
     *
     * @param string $status
     * @param array $columns
     * @param array $relations
     * @return Collection
     */
    public function getByStatus(string $status, array $columns = ['*'], array $relations = []): Collection
    {
        return $this->model->with($relations)
            ->where('status', $status)
            ->get($columns);
    }

    /**
     * Get orders by date range.
     *
     * @param string $startDate
     * @param string $endDate
     * @param array $columns
     * @param array $relations
     * @return Collection
     */
    public function getByDateRange(string $startDate, string $endDate, array $columns = ['*'], array $relations = []): Collection
    {
        return $this->model->with($relations)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get($columns);
    }

    /**
     * Get orders with items and products.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getWithItemsAndProducts(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['items.product', 'branch'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Calculate total revenue.
     *
     * @param array $filters
     * @return float
     */
    public function calculateTotalRevenue(array $filters = []): float
    {
        $cacheKey = 'revenue.total.' . md5(serialize($filters));

        return Cache::remember($cacheKey, now()->addHours(1), function () use ($filters) {
            $query = $this->model->newQuery();

            if (isset($filters['branch_id'])) {
                $query->where('branch_id', $filters['branch_id']);
            }

            if (isset($filters['start_date'])) {
                $query->where('created_at', '>=', $filters['start_date']);
            }

            if (isset($filters['end_date'])) {
                $query->where('created_at', '<=', $filters['end_date']);
            }

            if (isset($filters['status'])) {
                $query->where('status', $filters['status']);
            }

            return (float) $query->sum('total_amount');
        });
    }

    /**
     * Get revenue by branch.
     *
     * @param int $branchId
     * @param string|null $startDate
     * @param string|null $endDate
     * @return float
     */
    public function getRevenueByBranch(int $branchId, ?string $startDate = null, ?string $endDate = null): float
    {
        $query = $this->model->where('branch_id', $branchId);

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return (float) $query->sum('total_amount');
    }

    /**
     * Get orders statistics.
     *
     * @param array $filters
     * @return array
     */
    public function getOrdersStatistics(array $filters = []): array
    {
        $cacheKey = 'orders.statistics.' . md5(serialize($filters));

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($filters) {
            $query = $this->model->newQuery();

            if (isset($filters['branch_id'])) {
                $query->where('branch_id', $filters['branch_id']);
            }

            if (isset($filters['start_date'])) {
                $query->where('created_at', '>=', $filters['start_date']);
            }

            if (isset($filters['end_date'])) {
                $query->where('created_at', '<=', $filters['end_date']);
            }

            $baseQuery = clone $query;

            return [
                'total_orders' => $query->count(),
                'total_revenue' => (float) $query->sum('total_amount'),
                'average_order_value' => (float) $query->avg('total_amount'),
                'orders_by_status' => $baseQuery->select('status', DB::raw('count(*) as count'))
                    ->groupBy('status')
                    ->pluck('count', 'status')
                    ->toArray(),
                'daily_orders' => $baseQuery->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('count(*) as count'),
                    DB::raw('sum(total_amount) as revenue')
                )
                    ->groupBy(DB::raw('DATE(created_at)'))
                    ->orderBy('date', 'desc')
                    ->limit(30)
                    ->get()
                    ->toArray(),
            ];
        });
    }
}


