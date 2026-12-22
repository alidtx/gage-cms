<?php

namespace App\Http\Controllers\Backend;

use App\Enum\PermissionEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    private function canGrantRole(User $actor, Role $role): bool
    {
        return $actor->id === (int) config('access.user_manager_id')
            || array_diff($role->permissions->pluck('name')->all(), $actor->cmsPermissions()) === [];
    }

    public function index(Request $request): Response
    {
        $actor = $request->user();
        $routes = $actor->cmsRoutes();
        $assignRoles = in_array('backend.permissions.users.sync', $routes, true);

        return Inertia::render('Backend/Permission/Index', [
            'grantable' => $actor->cmsPermissions(),
            'assignPermissions' => in_array('backend.permissions.roles.sync', $routes, true),
            'assignRoles' => $assignRoles,
            'permissions' => PermissionEnum::all(),
            'roles' => Role::where('guard_name', 'web')->with('permissions')->orderBy('name')->get()
                ->map(fn (Role $role): array => [
                    'id' => $role->id, 'name' => $role->name,
                    'grantable' => $this->canGrantRole($actor, $role),
                    'editable' => ! $actor->roles->contains($role) && $this->canGrantRole($actor, $role) || $actor->id === (int) config('access.user_manager_id'),
                    'permissions' => $role->permissions->pluck('name')->intersect(PermissionEnum::values())->values(),
                ]),
            'users' => $assignRoles ? User::whereKeyNot((int) config('access.user_manager_id'))->whereKeyNot($actor->id)->with('roles.permissions')->orderBy('name')->get()
                ->filter(fn (User $target): bool => $target->roles->every(fn (Role $role): bool => $role->guard_name === 'web' && $this->canGrantRole($actor, $role)))->values()
                ->map(fn (User $user): array => [
                    'id' => $user->id, 'name' => $user->name, 'email' => $user->email,
                    'roles' => $user->roles->where('guard_name', 'web')->pluck('id'),
                ]) : [],
        ]);
    }

    public function permissions(Request $request, Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);
        $data = $request->validate([
            'permissions' => ['present', 'array', 'list'],
            'permissions.*' => ['string', 'distinct', Rule::in(PermissionEnum::values())],
        ]);
        DB::transaction(function () use ($role, $data, $request): void {
            $actor = $request->user();
            $role = Role::whereKey($role->id)->lockForUpdate()->firstOrFail();
            abort_unless($this->canGrantRole($actor, $role), 403);
            abort_if($actor->id !== (int) config('access.user_manager_id') && $actor->roles->contains($role), 403);
            abort_if(array_diff($data['permissions'], $actor->cmsPermissions()) !== [], 403);
            $permissions = $role->permissions()->whereNotIn('name', PermissionEnum::values())->get()->all();
            foreach ($data['permissions'] as $name) {
                $permissions[] = Permission::findOrCreate($name, 'web');
            }
            $role->syncPermissions($permissions);
        });

        return to_route('backend.permissions.index');
    }

    public function roles(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()) || $user->id === (int) config('access.user_manager_id'), 403);
        $data = $request->validate([
            'roles' => ['present', 'array', 'list'],
            'roles.*' => ['integer', 'distinct', Rule::exists('roles', 'id')->where('guard_name', 'web')],
        ]);
        DB::transaction(function () use ($user, $data, $request): void {
            $roles = Role::where('guard_name', 'web')->whereKey($data['roles'])->lockForUpdate()->get();
            abort_unless($roles->count() === count($data['roles']), 403);
            foreach ($user->roles->merge($roles) as $role) {
                abort_unless($role->guard_name === 'web' && $this->canGrantRole($request->user(), $role), 403);
            }
            $user->syncRoles($roles);
        });

        return to_route('backend.permissions.index');
    }
}
