<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Adjust based on your authorization logic
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'dni' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'exists:roles,id'],
            'cargo_directivo_id' => [
                'nullable',
                'exists:cargos_directivos,id',
                function ($attribute, $value, $fail) {
                    $roleId = $this->input('role_id');
                    if ($roleId) {
                        $role = \App\Models\Role::find($roleId);
                        if ($role) {
                            // If role is equipo_directivo, cargo_directivo_id is REQUIRED
                            if ($role->slug === 'equipo_directivo' && empty($value)) {
                                $fail('El campo cargo directivo es obligatorio para el equipo directivo.');
                            }
                            // If role is NOT equipo_directivo, cargo_directivo_id MUST be NULL
                            if ($role->slug !== 'equipo_directivo' && !empty($value)) {
                                $fail('El campo cargo directivo debe estar vacío para roles que no sean equipo directivo.');
                            }
                        }
                    }
                },
            ],
            'is_active' => ['boolean'],
        ];
    }
}
