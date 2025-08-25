<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Allow all requests
    }

    public function rules(): array
    {
        $roleId = $this->route('id') ?? null; // Get the role ID if available

        return [
            'name' => 'required|string|max:255|unique:roles,name,' . $roleId,
            'permission_id' => 'required|array|min:1', // At least one permission must be selected
            'permission_id.*' => 'exists:permissions,id' // Each permission ID must exist
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Role title is required.',
            'name.unique' => 'Role title must be unique & role already exists.',
            'permission_id.required' => 'Please set up at least one permission for this role.',
            'permission_id.array' => 'Invalid permissions format.',
            'permission_id.min' => 'At least one permission must be selected.',
            'permission_id.*.exists' => 'Selected permission does not exist.'
        ];
    }
}

