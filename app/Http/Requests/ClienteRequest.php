<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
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
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'tipo_documento' => 'required|in:cedula,pasaporte,tarjeta_identidad',
            'numero_documento' => 'required|string|max:20|unique:clientes,numero_documento',
            'telefono' => 'required|string|max:20|regex:/^[0-9+\-\s()]+$/',
            'direccion' => 'required|string|max:255',
            'genero' => 'required|in:masculino,femenino,otro',
        ];
    }

    /**
     * Get custom error messages for the validation rules.
     */
    public function messages(): array
    {
        return [
            'nombres.required' => 'El nombre es requerido',
            'nombres.string' => 'El nombre debe ser texto',
            'nombres.max' => 'El nombre no puede exceder 100 caracteres',
            
            'apellidos.required' => 'Los apellidos son requeridos',
            'apellidos.string' => 'Los apellidos deben ser texto',
            'apellidos.max' => 'Los apellidos no pueden exceder 100 caracteres',
            
            'tipo_documento.required' => 'El tipo de documento es requerido',
            'tipo_documento.in' => 'El tipo de documento no es válido',
            
            'numero_documento.required' => 'El número de documento es requerido',
            'numero_documento.string' => 'El número de documento debe ser texto',
            'numero_documento.max' => 'El número de documento no puede exceder 20 caracteres',
            'numero_documento.unique' => 'Este número de documento ya está registrado',
            
            'telefono.required' => 'El teléfono es requerido',
            'telefono.string' => 'El teléfono debe ser texto',
            'telefono.max' => 'El teléfono no puede exceder 20 caracteres',
            'telefono.regex' => 'El formato del teléfono no es válido',
            
            'direccion.required' => 'La dirección es requerida',
            'direccion.string' => 'La dirección debe ser texto',
            'direccion.max' => 'La dirección no puede exceder 255 caracteres',
            
            'genero.required' => 'El género es requerido',
            'genero.in' => 'El género no es válido',
        ];
    }
}
