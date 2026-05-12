<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Name is required!',
            'email.required'     => 'Email is required!',
            'email.unique'       => 'This email is already registered!',
            'phone.required'     => 'Phone number is required!',
            'password.required'  => 'Password is required!',
            'password.min'       => 'Password must be at least 8 characters!',
            'password.confirmed' => 'Passwords do not match!',
        ];
    }
}