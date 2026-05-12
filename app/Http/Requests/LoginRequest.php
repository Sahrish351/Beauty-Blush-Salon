<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Email is required!',
            'email.email'       => 'Please enter valid email!',
            'password.required' => 'Password is required!',
            'password.min'      => 'Password must be at least 6 characters!',
        ];
    }
}