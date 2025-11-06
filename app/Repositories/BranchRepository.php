<?php

namespace App\Repositories;

use App\Contracts\Repositories\BranchRepositoryInterface;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class BranchRepository extends BaseRepository implements BranchRepositoryInterface
{
    /**
     * BranchRepository constructor.
     *
     * @param Branch $model
     */
    public function __construct(Branch $model)
    {
        parent::__construct($model);
    }

    /**
     * Get active branches.
     *
     * @param array $columns
     * @param array $relations
     * @return Collection
     */
    public function getActive(array $columns = ['*'], array $relations = []): Collection
    {
        return Cache::remember(
            'branches.active.' . md5(serialize($columns) . serialize($relations)),
            now()->addHours(4),
            fn() => $this->model->with($relations)->active()->get($columns)
        );
    }

    /**
     * Get branch with orders.
     *
     * @param int $branchId
     * @return Branch|null
     */
    public function getWithOrders(int $branchId): ?Branch
    {
        return Cache::remember(
            "branches.with_orders.{$branchId}",
            now()->addMinutes(30),
            fn() => $this->model->with(['orders' => function ($query) {
                $query->with('items.product')->orderBy('created_at', 'desc');
            }])->find($branchId)
        );
    }

    /**
     * Get branches performance.
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @return Collection
     */
    public function getPerformance(?string $startDate = null, ?string $endDate = null): Collection
    {
        $cacheKey = 'branches.performance.' . md5($startDate . $endDate);

        return Cache::remember($cacheKey, now()->addHour(), function () use ($startDate, $endDate) {
            $query = $this->model->select([
                'branches.*',
                DB::raw('COUNT(orders.id) as total_orders'),
                DB::raw('COALESCE(SUM(orders.total_amount), 0) as total_revenue'),
                DB::raw('COALESCE(AVG(orders.total_amount), 0) as average_order_value')
            ])
            ->leftJoin('orders', 'branches.id', '=', 'orders.branch_id');

            if ($startDate) {
                $query->where('orders.created_at', '>=', $startDate);
            }

            if ($endDate) {
                $query->where('orders.created_at', '<=', $endDate);
            }

            return $query->groupBy('branches.id')
                ->orderBy('total_revenue', 'desc')
                ->get();
        });
    }
}


