<?php

namespace App\Services;

use App\Contracts\Repositories\AdminRepositoryInterface;
use App\DTOs\AdminDTO;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class AdminService
{
    public function __construct(
        private AdminRepositoryInterface $adminRepository
    )
    {
    }

    /**
     * Get all admins with pagination.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllAdmins(int $perPage = 15): LengthAwarePaginator
    {
        return $this->adminRepository->getPaginated($perPage);
    }

    /**
     * Get admin by ID.
     *
     * @param int $id
     * @return Admin
     */
    public function getAdminById(int|string $id): Admin
    {
        return $this->adminRepository->findOrFail($id);
    }

    /**
     * Create a new admin.
     *
     * @param AdminDTO $adminDTO
     * @return Admin
     */
    public function createAdmin(AdminDTO $adminDTO): Admin
    {
        $data = $adminDTO->forCreation();
        return $this->adminRepository->create($data);
    }

    /**
     * Update an admin.
     *
     * @param int $id
     * @param AdminDTO $adminDTO
     * @return Admin
     */
    public function updateAdmin(int|string $id, AdminDTO $adminDTO): Admin
    {
        $data = $adminDTO->forUpdate();
        return $this->adminRepository->update($id, $data);
    }

    /**
     * Delete an admin.
     *
     * @param int $id
     * @return bool
     */
    public function deleteAdmin(int $id): bool
    {
        return $this->adminRepository->delete($id);
    }

}

