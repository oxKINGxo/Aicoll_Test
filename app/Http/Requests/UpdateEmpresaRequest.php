<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmpresaRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        $nit = $this->route('nit');

        return [
            'nombre' => 'required|string|max:100',
            'direccion' => 'nullable|string|max:150',
            'telefono' => 'nullable|string|max:20',
            'estado' => ['required', 'string', Rule::in(['Activo','Inactivo'])],
            // nit NO se actualiza en el PUT (identificador en ruta)
        ];
    }
}
