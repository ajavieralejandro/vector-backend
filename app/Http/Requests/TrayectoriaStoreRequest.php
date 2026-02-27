<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrayectoriaStoreRequest extends FormRequest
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
            'escuela_id' => ['required', 'integer', 'exists:escuelas,id'],
            'alumno_id' => ['required', 'integer', 'exists:alumnos,id'],
            'rama' => ['nullable', 'string', 'max:255'],
            'tipo' => ['nullable', 'string', 'max:255'],
            'evaluacion_tipo' => ['nullable', 'string', 'max:255'],
            'for_c' => ['nullable', 'string', 'max:255'],
            'fecha' => ['nullable', 'date'],
            'nota' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'cantidad_trimestres' => ['nullable', 'integer', 'min:0', 'max:255'],
            'cierre_trim' => ['nullable', 'string', 'max:255'],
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
            'escuela_id.required' => 'El ID de escuela es obligatorio.',
            'escuela_id.exists' => 'La escuela especificada no existe.',
            'alumno_id.required' => 'El ID de alumno es obligatorio.',
            'alumno_id.exists' => 'El alumno especificado no existe.',
            'fecha.date' => 'La fecha debe ser una fecha válida.',
            'nota.numeric' => 'La nota debe ser un valor numérico.',
            'cantidad_trimestres.integer' => 'La cantidad de trimestres debe ser un número entero.',
        ];
    }
}
