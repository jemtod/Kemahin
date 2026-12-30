<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class SaveRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage_roles') ?? false;
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $role = $this->route('role');

        return [
            'name' => [
                'required',
                'string',
                'alpha_dash',
                'max:100',
                Rule::unique(Role::class, 'name')->where('guard_name', 'web')->ignore($role),
            ],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.alpha_dash' => 'Nama role hanya boleh berisi huruf, angka, tanda hubung, atau garis bawah.',
            'name.unique' => 'Nama role sudah digunakan.',
        ];
    }
}
