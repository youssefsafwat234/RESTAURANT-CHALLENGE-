<?php

namespace App\Repositories;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Get users with orders.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllUsers(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get users by email.
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Get verified users.
     *
     * @return Collection
     */
    public function getVerifiedUsers(): Collection
    {
        return $this->model->whereNotNull('email_verified_at')->get();
    }

    /**
     * Get users statistics.
     *
     * @return array
     */
    public function getUsersStatistics(): array
    {
        return [
            'total' => $this->model->count(),
            'verified' => $this->model->whereNotNull('email_verified_at')->count(),
            'unverified' => $this->model->whereNull('email_verified_at')->count(),
            'with_orders' => $this->model->has('orders')->count(),
        ];
    }
}

