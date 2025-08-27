<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmpresaRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'nit' => 'required|string|max:20|unique:Empresas,nit',
            'nombre' => 'required|string|max:100',
            'direccion' => 'nullable|string|max:150',
            'telefono' => 'nullable|string|max:20',
            'estado' => 'prohibited', // no permitir que usuario envíe estado al crear (se pone Activo)
        ];
    }

    public function messages()
    {
        return [
            'nit.unique' => 'El NIT ya está registrado.',
            'estado.prohibited' => 'No está permitido enviar el estado en la creación.',
        ];
    }
}
