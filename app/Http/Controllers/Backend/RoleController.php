<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveRoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Backend/Role/Index', [
            'roles' => Role::query()->where('guard_name', 'web')
                ->withCount(['permissions', 'users'])->orderBy('name')->paginate(15),
        ]);
    }

    public function store(SaveRoleRequest $request): RedirectResponse
    {
        Role::create(['name' => $request->validated('name'), 'guard_name' => 'web']);

        return to_route('backend.roles.index');
    }

    public function update(SaveRoleRequest $request, Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);
        $role->update(['name' => $request->validated('name')]);

        return to_route('backend.roles.index');
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);
        if ($role->users()->exists()) {
            throw ValidationException::withMessages(['role' => 'Remove this role from its users before deleting it.']);
        }
        $role->delete();

        return to_route('backend.roles.index');
    }
}
