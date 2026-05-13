<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreHabitRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           'name' => 'required|string|min:3|max:100',

            'description' => 'nullable|string|max:1000',

            'frequency' => 'required|in:diario,semanal,mensual',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del hábito es obligatorio.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',

            'frequency.required' => 'La frecuencia es obligatoria.',
            'frequency.in' => 'La frecuencia seleccionada no es válida.',
        ];
    }
}
