<?php

namespace App\Services\Permissions;

use App\Models\Permission;
use App\Repositories\Permissions\PermissionRepository;
use App\Services\BaseService;

class PermissionService extends BaseService
{
    protected PermissionRepository $permissionRepository;

    public function __construct(PermissionRepository $permissionRepository)
    {
        $this->repository = $permissionRepository;
        $this->permissionRepository = $permissionRepository;
    }

    public function listPermissions(int $perPage = 10)
    {
        return $this->permissionRepository->getPaginated($perPage);
    }

    public function createPermission(array $data): Permission
    {
        /** @var Permission $permission */
        $permission = $this->permissionRepository->create([
            'name' => $data['name'],
            'guard_name' => 'api',
        ]);
        return $permission;
    }

    public function deletePermission(Permission $permission): bool
    {
        return $permission->delete();
    }
}
