<?php

namespace App\Services;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTOs\UserDTO;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    )
    {
    }

    /**
     * Get all users with pagination.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllUsers(int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->getAllUsers($perPage);
    }

    /**
     * Get user by ID.
     *
     * @param int $id
     * @return User
     */
    public function getUserById(int|string $id): User
    {
        return $this->userRepository->findOrFail($id, ['*'], ['orders']);
    }

    /**
     * Create a new user.
     *
     * @param UserDTO $userDTO
     * @return User
     */
    public function createUser(UserDTO $userDTO): User
    {
        $data = $userDTO->forCreation();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->create($data);
    }

    /**
     * Update a user.
     *
     * @param int $id
     * @param UserDTO $userDTO
     * @return User
     */
    public function updateUser(int|string $id, UserDTO $userDTO): User
    {
        $data = $userDTO->forUpdate();

        return $this->userRepository->update($id, $data);
    }

    /**
     * Delete a user.
     *
     * @param int $id
     * @return bool
     */
    public function deleteUser(int|string $id): bool
    {
        return $this->userRepository->delete($id);
    }
}

