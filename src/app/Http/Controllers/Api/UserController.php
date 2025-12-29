<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UserController extends Controller
{
    /**
     * GET /api/v1/users
     */
    public function index(Request $request)
    {
        $users = User::query()
            ->with('roles')
            ->latest()
            ->paginate(
                perPage: $request->get('per_page', 15)
            );

        return UserResource::collection($users);
    }

    /**
     * POST /api/v1/users
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $user = User::create($data);

        if (! empty($roles)) {
            $user->syncRoles($roles);
        }

        $user->load('roles');

        return (new UserResource($user))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/users/{user}
     */
    public function show(User $user)
    {
        $user->load('roles');

        return new UserResource($user);
    }

    /**
     * PUT/PATCH /api/v1/users/{user}
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data  = $request->validated();
        $roles = $data['roles'] ?? null;
        unset($data['roles']);

        if (! empty($data)) {
            $user->fill($data);
            $user->save();
        }

        if (! is_null($roles)) {
            $user->syncRoles($roles);
        }

        $user->load('roles');

        return new UserResource($user);
    }

    /**
     * DELETE /api/v1/users/{user}
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->noContent();
    }
}
