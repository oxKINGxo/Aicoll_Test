<?php

namespace App\Repositories;

use App\Models\Empresa;

class EmpresaRepository
{
    public function create(array $data): Empresa
    {
        return Empresa::create($data);
    }

    public function find(string $nit): ?Empresa
    {
        return Empresa::find($nit);
    }

    public function all()
    {
        return Empresa::all();
    }

    public function update(Empresa $empresa, array $data): Empresa
    {
        $empresa->update($data);
        return $empresa;
    }

    public function deleteInactives(): int
    {
        // borra físicamente las empresas inactivas y retorna cantidad
        return Empresa::where('estado', 'Inactivo')->delete();
    }
}
