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
    public function index(): Response
    {
        return Inertia::render('Backend/Permission/Index', [
            'permissions' => PermissionEnum::all(),
            'roles' => Role::where('guard_name', 'web')->with('permissions')->orderBy('name')->get()
                ->map(fn (Role $role): array => [
                    'id' => $role->id, 'name' => $role->name,
                    'permissions' => $role->permissions->pluck('name')->intersect(PermissionEnum::values())->values(),
                ]),
            'users' => User::whereKeyNot((int) config('access.user_manager_id'))->with('roles')->orderBy('name')->get()
                ->map(fn (User $user): array => [
                    'id' => $user->id, 'name' => $user->name, 'email' => $user->email,
                    'roles' => $user->roles->where('guard_name', 'web')->pluck('id'),
                ]),
        ]);
    }

    public function permissions(Request $request, Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);
        $data = $request->validate([
            'permissions' => ['present', 'array', 'list'],
            'permissions.*' => ['string', 'distinct', Rule::in(PermissionEnum::values())],
        ]);
        DB::transaction(function () use ($role, $data): void {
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
        abort_if($user->id === (int) config('access.user_manager_id'), 403);
        $data = $request->validate([
            'roles' => ['present', 'array', 'list'],
            'roles.*' => ['integer', 'distinct', Rule::exists('roles', 'id')->where('guard_name', 'web')],
        ]);
        DB::transaction(function () use ($user, $data): void {
            $roles = Role::where('guard_name', 'web')->whereKey($data['roles'])->get();
            $user->syncRoles($roles);
        });

        return to_route('backend.permissions.index');
    }
}
