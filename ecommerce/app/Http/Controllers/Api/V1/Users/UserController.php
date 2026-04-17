<?php

namespace App\Http\Controllers\Api\V1\Users;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Users\AssignRoleRequest;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\Users\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends BaseController
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request): JsonResponse
    {
        $users = $this->userService->listUsers($request->get('per_page', 10));
        return $this->success(UserResource::collection($users));
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->createUser($request->validated());
        return $this->success(new UserResource($user), __('messages.success'), 201);
    }

    public function show(User $user): JsonResponse
    {
        return $this->success(new UserResource($user->load('roles')));
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $updatedUser = $this->userService->updateUser($user, $request->validated());
        return $this->success(new UserResource($updatedUser));
    }

    public function destroy(User $user): JsonResponse
    {
        $this->userService->deleteUser($user);
        return $this->success(null, __('messages.success'));
    }

    public function assignRoles(AssignRoleRequest $request, User $user): JsonResponse
    {
        $updatedUser = $this->userService->assignRoles($user, $request->role_ids);
        return $this->success(new UserResource($updatedUser));
    }
}
