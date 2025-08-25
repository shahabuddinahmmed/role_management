<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Allow all requests
    }

    public function rules(): array
    {
        $userId = $this->route('user') ?? null; // Get user ID from route (null for create)

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId, // Unique email except for current user
            // If updating (user exists), password is optional, otherwise it's required
            'password' => ($userId ? 'nullable' : 'required') . '|string|min:6|confirmed',
            'role_id' => 'required|integer',
        ];
    }

    public function messages(): array
    {
        $userId = $this->route('user') ?? null; // Check if we are updating an existing user

        $messages = [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
            'email.unique' => 'This email has already been taken.',
            'role_id.required' => 'Role ID is required.',
        ];

        // Add password messages conditionally based on the operation
        if ($userId) { // If updating
            $messages['password.nullable'] = 'Password is nullable.';
            // $messages['password.min'] = 'Password must be at least 6 characters.';
            // $messages['password.confirmed'] = 'Passwords do not match.';
        } else { // If creating
            $messages['password.required'] = 'Password is required.';
            $messages['password.min'] = 'Password must be at least 6 characters.';
            $messages['password.confirmed'] = 'Passwords do not match.';
        }

        return $messages;
    }
}
