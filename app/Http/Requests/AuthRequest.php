<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->routeIs('auth_register')) {
            return [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:6|max:20|confirmed',
                'terms' => 'accepted',
            ];
        }
    
        return [
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name field is required.',
            'email.required' => 'Email field is required.',
            'email.unique' => 'Email is already registered.',
            'password.required' => 'Password field is required.',
            'password.confirmed' => 'Passwords do not match.',
            'password.min' => 'The password must be at least 6 characters.',
            'password.max' => 'The password must be less than 20 characters.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ];
    }
}
