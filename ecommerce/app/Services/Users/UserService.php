<?php

namespace App\Services\Users;

use App\Models\User;
use App\Repositories\Auth\UserRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService
{
    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->repository = $userRepository;
        $this->userRepository = $userRepository;
    }

    public function listUsers(int $perPage = 10)
    {
        return $this->userRepository->getPaginated($perPage);
    }

    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = $this->userRepository->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            if (isset($data['role_ids'])) {
                $user->syncRoles($data['role_ids']);
            }

            return $user->load('roles');
        });
    }

    public function updateUser(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $updateData = [];
            if (isset($data['name'])) $updateData['name'] = $data['name'];
            if (isset($data['email'])) $updateData['email'] = $data['email'];
            if (isset($data['password'])) $updateData['password'] = Hash::make($data['password']);

            $user->update($updateData);

            if (isset($data['role_ids'])) {
                $user->syncRoles($data['role_ids']);
            }

            return $user->load('roles');
        });
    }

    public function deleteUser(User $user): bool
    {
        return $user->delete();
    }

    public function assignRoles(User $user, array $roleIds): User
    {
        $user->syncRoles($roleIds);
        return $user->load('roles');
    }
}
