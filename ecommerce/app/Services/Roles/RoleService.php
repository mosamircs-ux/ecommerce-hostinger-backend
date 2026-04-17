<?php

namespace App\Services\Roles;

use App\Models\Role;
use App\Repositories\Roles\RoleRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;

class RoleService extends BaseService
{
    protected RoleRepository $roleRepository;

    public function __construct(RoleRepository $roleRepository)
    {
        $this->repository = $roleRepository;
        $this->roleRepository = $roleRepository;
    }

    public function listRoles(int $perPage = 10)
    {
        return $this->roleRepository->getPaginated($perPage);
    }

    public function createRole(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            $role = $this->roleRepository->create([
                'name' => $data['name'],
                'guard_name' => 'api',
            ]);

            if (isset($data['permission_ids'])) {
                $role->syncPermissions($data['permission_ids']);
            }

            return $role->load('permissions');
        });
    }

    public function updateRole(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            if (isset($data['name'])) {
                $role->update(['name' => $data['name']]);
            }

            if (isset($data['permission_ids'])) {
                $role->syncPermissions($data['permission_ids']);
            }

            return $role->load('permissions');
        });
    }

    public function deleteRole(Role $role): bool
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($role) {
            \Illuminate\Support\Facades\DB::table(config('permission.table_names.role_has_permissions'))
                ->where('role_id', $role->id)
                ->delete();
            return \Illuminate\Support\Facades\DB::table('roles')->where('id', $role->id)->delete() > 0;
        });
    }
}
