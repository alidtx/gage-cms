<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class SaveRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->route()->getName(), $this->user()->cmsRoutes(), true);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255',
                Rule::unique(Role::class)->where('guard_name', 'web')->ignore($this->route('role'))],
        ];
    }
}
