<?php

namespace App\Http\Requests\Admins;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateAdminRequest extends FormRequest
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
        $adminId = $this->route('admin') ?? $this->route('id');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('admins')->ignore($adminId)],
            'password' => ['sometimes', 'nullable', 'string', (new Password(8))
                ->mixedCase()
                ->letters()
                ->numbers()
                ->uncompromised()
                ->symbols(), 'confirmed'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes()
    {
        return [
            'name' => ___('Name'),
            'email' => ___('Email'),
            'password' => ___('Password'),
            'is_active' => ___('Is Active'),
        ];
    }
}

