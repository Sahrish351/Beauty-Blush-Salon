<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StylistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:stylists,email,' . $this->route('id'),
            'phone'            => 'nullable|string|max:20',
            'bio'              => 'nullable|string',
            'specialization'   => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Stylist name is required!',
            'email.required' => 'Email is required!',
            'email.unique'   => 'This email is already taken!',
        ];
    }
}