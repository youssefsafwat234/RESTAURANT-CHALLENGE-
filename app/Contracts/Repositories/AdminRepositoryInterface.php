<?php

namespace App\Contracts\Repositories;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface AdminRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get admins with pagination.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginated(int $perPage = 15): LengthAwarePaginator;

    /**
     * Get active admins.
     *
     * @return Collection
     */
    public function getActiveAdmins(): Collection;

    /**
     * Find admin by email.
     *
     * @param string $email
     * @return Admin|null
     */
    public function findByEmail(string $email): ?Admin;
}

