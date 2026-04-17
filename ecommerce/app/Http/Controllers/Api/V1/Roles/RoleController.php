<?php

namespace App\Http\Controllers\Api\V1\Roles;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Roles\StoreRoleRequest;
use App\Http\Requests\Roles\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Services\Roles\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends BaseController
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function index(Request $request): JsonResponse
    {
        $roles = $this->roleService->listRoles($request->get('per_page', 10));
        return $this->success(RoleResource::collection($roles));
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $role = $this->roleService->createRole($request->validated());
        return $this->success(new RoleResource($role), __('messages.success'), 201);
    }

    public function show(Role $role): JsonResponse
    {
        return $this->success(new RoleResource($role->load('permissions')));
    }

    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        $updatedRole = $this->roleService->updateRole($role, $request->validated());
        return $this->success(new RoleResource($updatedRole));
    }

    public function destroy(Role $role): JsonResponse
    {
        $this->roleService->deleteRole($role);
        return $this->success(null, __('messages.success'));
    }
}
