<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlumnoStoreRequest extends FormRequest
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
        return [
            'clave' => ['required', 'string', 'max:50', 'unique:alumnos,clave'],
            'dni' => ['required', 'string', 'max:20', 'unique:alumnos,dni'],
            'nombre_apellido' => ['required', 'string', 'max:255'],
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
            'clave.required' => 'La clave del alumno es obligatoria.',
            'clave.unique' => 'Esta clave de alumno ya existe.',
            'dni.required' => 'El DNI es obligatorio.',
            'dni.unique' => 'Este DNI ya está registrado.',
            'nombre_apellido.required' => 'El nombre y apellido son obligatorios.',
            'email.email' => 'El email debe ser una dirección válida.',
        ];
    }
}
