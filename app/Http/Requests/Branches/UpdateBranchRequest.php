<?php

namespace App\Http\Requests\Branches;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBranchRequest extends FormRequest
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
        $branchId = $this->route('branch');

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('branches', 'name')->ignore($branchId)
            ],
            'address' => ['sometimes', 'string', 'max:500'],
            'phone' => ['sometimes', 'string', 'max:20'],
            'email' => [
                'sometimes',
                'email',
                'max:255',
                Rule::unique('branches', 'email')->ignore($branchId)
            ],
            'manager_name' => ['sometimes', 'string', 'max:255'],
            'retention_rate' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
            'opening_time' => ['sometimes', 'date_format:H:i'],
            'closing_time' => ['sometimes', 'date_format:H:i', 'after:opening_time'],
        ];
    }


    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'manager_name' => ___('manager name'),
            'retention_rate' => ___('retention rate'),
            'is_active' => ___('active status'),
            'opening_time' => ___('opening time'),
            'closing_time' => ___('closing time'),
        ];
    }
}

