<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PermissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $permissionId = $this->route('id') ?? null; // Use null if there's no route parameter

        return [
            'permission_title' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions', 'slug')->ignore($permissionId), // Use this format for updating existing permissions
            ],
            'group_by' => 'required|string|max:255',
        ];
    }

    /**
     * Custom error messages for validation.
     */
    public function messages(): array
    {
        return [
            'permission_title.required' => 'Permission title is required.',
            'slug.required' => 'Permission slug is required.',
            'slug.unique' => 'Permission Slug must be unique & permission slug already exists.',
            'group_by.required' => 'Group is required.',
        ];
    }
}
