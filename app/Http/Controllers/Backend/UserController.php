<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreUserRequest;
use App\Http\Requests\Backend\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Backend/User/Index', [
            'protectedUserId' => (int) config('access.user_manager_id'),
            'users' => User::query()->select(['id', 'name', 'email', 'created_at'])
                ->latest('id')->paginate(15),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create($request->safe()->only(['name', 'email', 'password']));

        return to_route('backend.users.index');
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'password']);
        if (! $request->filled('password')) {
            unset($data['password']);
        }
        $user->fill($data);
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        return to_route('backend.users.index');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user()) || $user->id === (int) config('access.user_manager_id')) {
            throw ValidationException::withMessages(['user' => 'The administrator account cannot be deleted.']);
        }

        $user->delete();

        return to_route('backend.users.index');
    }
}
