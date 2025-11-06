<?php

namespace App\Http\Controllers\Admins;

use App\DTOs\AdminDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admins\StoreAdminRequest;
use App\Http\Requests\Admins\UpdateAdminRequest;
use App\Http\Resources\Admins\AdminResource;
use App\Services\AdminService;
use App\Support\APIResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct(
        private AdminService $adminService
    )
    {
    }

    /**
     * Display a listing of the admins.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $admins = $this->adminService->getAllAdmins($perPage);
        return APIResponse::newInstance()
            ?->setDataWithPagination($admins, AdminResource::class)
            ->setStatusOK()
            ->build();
    }

    /**
     * Store a newly created admin.
     *
     * @param StoreAdminRequest $request
     * @return JsonResponse
     */
    public function store(StoreAdminRequest $request): JsonResponse
    {
        $adminDTO = AdminDTO::fromRequest($request);
        $admin = $this->adminService->createAdmin($adminDTO);

        return APIResponse::newInstance()
            ?->setMessage(___('Admin Created Successfully'))
            ->setData(new AdminResource($admin))
            ->setStatus(201)
            ->build();
    }

    /**
     * Display the specified admin.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(int|string $id): JsonResponse
    {
        $admin = $this->adminService->getAdminById($id);

        return APIResponse::newInstance()
            ?->setData(new AdminResource($admin))
            ->setStatusOK()
            ->build();
    }

    /**
     * Update the specified admin.
     *
     * @param UpdateAdminRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(UpdateAdminRequest $request, int|string $id): JsonResponse
    {
        $adminDTO = AdminDTO::fromRequest($request);
        $admin = $this->adminService->updateAdmin($id, $adminDTO);

        return APIResponse::newInstance()
            ?->setMessage(___('Admin Updated Successfully'))
            ->setData(new AdminResource($admin))
            ->setStatusOK()
            ->build();
    }

    /**
     * Remove the specified admin.
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function destroy(int|string $id): JsonResponse
    {
        $this->adminService->deleteAdmin($id);

        return APIResponse::newInstance()
            ?->setMessage(___('Admin Deleted Successfully'))
            ->setStatusOK()
            ->build();
    }
}

