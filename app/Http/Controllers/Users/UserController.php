<?php

namespace App\Http\Controllers\Users;

use App\DTOs\UserDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Resources\Users\UserResource;
use App\Services\UserService;
use App\Support\APIResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    )
    {
    }

    /**
     * Display a listing of the users.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int)$request->get('per_page', 15);
        $users = $this->userService->getAllUsers($perPage);
        return APIResponse::newInstance()
            ->setDataWithPagination($users, UserResource::class)
            ->setStatusOK()
            ->build();
    }

    /**
     * Store a newly created user.
     *
     * @param StoreUserRequest $request
     * @return JsonResponse
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $userDTO = UserDTO::fromRequest($request);
        $user = $this->userService->createUser($userDTO);

        return APIResponse::newInstance()
            ?->setMessage(___('User Created Successfully'))
            ->setData(new UserResource($user))
            ->setStatus(201)
            ->build();
    }

    /**
     * Display the specified user.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int|string $id): JsonResponse
    {
        $user = $this->userService->getUserById($id);

        return APIResponse::newInstance()
            ?->setData(new UserResource($user))
            ->setStatusOK()
            ->build();

    }

    /**
     * Update the specified user.
     *
     * @param UpdateUserRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateUserRequest $request, int|string $id): JsonResponse
    {
        $userDTO = UserDTO::fromRequest($request);
        $user = $this->userService->updateUser($id, $userDTO);

        return APIResponse::newInstance()
            ?->setMessage(___('user_updated_successfully'))
            ->setData(new UserResource($user))
            ->setStatusOK()
            ->build();
    }

    /**
     * Remove the specified user.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int|string $id): JsonResponse
    {
        $this->userService->deleteUser($id);

        return APIResponse::newInstance()
            ->setMessage(___('User Deleted Successfully'))
            ->setStatusOK()
            ->build();

    }
}

