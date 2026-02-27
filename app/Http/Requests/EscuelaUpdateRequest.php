<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EscuelaUpdateRequest extends FormRequest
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
        $escuelaId = $this->route('escuela');

        return [
            'clave' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('escuelas', 'clave')->ignore($escuelaId),
            ],
            'denominacion' => ['sometimes', 'string', 'max:255'],
            'distrito' => ['nullable', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:500'],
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
            'clave.unique' => 'Esta clave de escuela ya existe.',
            'email.email' => 'El email debe ser una dirección válida.',
        ];
    }
}
