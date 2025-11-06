<?php

namespace App\Repositories;

use App\Contracts\Repositories\AdminRepositoryInterface;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminRepository extends BaseRepository implements AdminRepositoryInterface
{
    public function __construct(Admin $model)
    {
        parent::__construct($model);
    }

    /**
     * Get admins with pagination.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get active admins.
     *
     * @return Collection
     */
    public function getActiveAdmins(): Collection
    {
        return $this->model->where('is_active', true)->get();
    }

    /**
     * Find admin by email.
     *
     * @param string $email
     * @return Admin|null
     */
    public function findByEmail(string $email): ?Admin
    {
        return $this->model->where('email', $email)->first();
    }
}

