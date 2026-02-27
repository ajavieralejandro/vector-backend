<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlumnoUpdateRequest extends FormRequest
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
        $alumnoId = $this->route('alumno');

        return [
            'clave' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('alumnos', 'clave')->ignore($alumnoId),
            ],
            'dni' => [
                'sometimes',
                'string',
                'max:20',
                Rule::unique('alumnos', 'dni')->ignore($alumnoId),
            ],
            'nombre_apellido' => ['sometimes', 'string', 'max:255'],
            'curso' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'clave.unique' => 'Esta clave de alumno ya existe.',
            'dni.unique' => 'Este DNI ya está registrado.',
            'email.email' => 'El email debe ser una dirección válida.',
        ];
    }
}
