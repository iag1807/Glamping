<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservaRequest extends FormRequest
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
            'cliente_id' => 'required|integer|exists:clientes,id',
            'fecha_ingreso' => 'required|date|after_or_equal:today',
            'fecha_salida' => 'required|date|after:fecha_ingreso',
            'tipo_glamping' => 'required|in:cabaña,burbuja,domo',
            'estado' => 'required|in:pendiente,confirmada,cancelada',
        ];
    }

    /**
     * Get custom error messages for the validation rules.
     */
    public function messages(): array
    {
        return [
            'cliente_id.required' => 'El cliente es requerido',
            'cliente_id.integer' => 'El cliente debe ser un número válido',
            'cliente_id.exists' => 'El cliente seleccionado no existe',
            
            'fecha_ingreso.required' => 'La fecha de ingreso es requerida',
            'fecha_ingreso.date' => 'La fecha de ingreso debe ser una fecha válida',
            'fecha_ingreso.after_or_equal' => 'La fecha de ingreso no puede ser anterior a hoy',
            
            'fecha_salida.required' => 'La fecha de salida es requerida',
            'fecha_salida.date' => 'La fecha de salida debe ser una fecha válida',
            'fecha_salida.after' => 'La fecha de salida debe ser posterior a la fecha de ingreso',
            
            'tipo_glamping.required' => 'El tipo de glamping es requerido',
            'tipo_glamping.in' => 'El tipo de glamping no es válido',
            
            'estado.required' => 'El estado es requerido',
            'estado.in' => 'El estado no es válido',
        ];
    }
}
