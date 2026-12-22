<?php

namespace App\Models;

use App\Enum\PermissionEnum;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, \Spatie\Permission\Traits\HasRoles;

    /** @return list<string> */
    public function cmsPermissions(): array
    {
        if ($this->id === (int) config('access.user_manager_id')) {
            return PermissionEnum::values();
        }

        return $this->getPermissionsViaRoles()->where('guard_name', 'web')->pluck('name')
            ->intersect(PermissionEnum::values())->unique()->values()->all();
    }

    /** @return list<string> */
    public function cmsRoutes(): array
    {
        $routes = [];
        $permissions = $this->cmsPermissions();
        if (! in_array(PermissionEnum::PermissionsView->value, $permissions, true)) {
            $permissions = array_diff($permissions, [PermissionEnum::PermissionsAssign->value, PermissionEnum::PermissionsAssignRoles->value]);
        }

        foreach (PermissionEnum::cases() as $permission) {
            if (in_array($permission->value, $permissions, true)) {
                array_push($routes, ...$permission->routes());
            }
        }

        return $routes;
    }

    public function cmsLandingRoute(): string
    {
        $routes = $this->cmsRoutes();
        if (in_array('dashboard', $routes, true)) {
            return 'dashboard';
        }
        foreach ($routes as $route) {
            if (str_ends_with($route, '.index') || $route === 'backend.profile.edit') {
                return $route;
            }
        }

        return 'no-access';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
