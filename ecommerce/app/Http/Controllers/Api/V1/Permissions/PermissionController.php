<?php

namespace App\Http\Controllers\Api\V1\Permissions;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Permissions\StorePermissionRequest;
use App\Http\Resources\PermissionResource;
use App\Models\Permission;
use App\Services\Permissions\PermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PermissionController extends BaseController
{
    protected PermissionService $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function index(Request $request): JsonResponse
    {
        $permissions = $this->permissionService->listPermissions($request->get('per_page', 10));
        return $this->success(PermissionResource::collection($permissions));
    }

    public function store(StorePermissionRequest $request): JsonResponse
    {
        $permission = $this->permissionService->createPermission($request->validated());
        return $this->success(new PermissionResource($permission), __('messages.success'), 201);
    }

    public function destroy(Permission $permission): JsonResponse
    {
        $this->permissionService->deletePermission($permission);
        return $this->success(null, __('messages.success'));
    }
}
