<?php

namespace App\Contracts\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get users with orders.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllUsers(int $perPage = 15): LengthAwarePaginator;

    /**
     * Get users by email.
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User;

    /**
     * Get verified users.
     *
     * @return Collection
     */
    public function getVerifiedUsers(): Collection;

    /**
     * Get users statistics.
     *
     * @return array
     */
    public function getUsersStatistics(): array;
}

