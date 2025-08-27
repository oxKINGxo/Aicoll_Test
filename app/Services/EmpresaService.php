<?php

namespace App\Services;

use App\Repositories\EmpresaRepository;
use App\Models\Empresa;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class EmpresaService
{
    protected EmpresaRepository $repo;

    public function __construct(EmpresaRepository $repo)
    {
        $this->repo = $repo;
    }

    public function create(array $data): Empresa
    {
        // estado siempre 'Activo'
        $data['estado'] = 'Activo';

        try {
            return $this->repo->create($data);
        } catch (QueryException $e) {
            // manejar duplicado por si viniera desde otra fuente
            throw $e;
        }
    }

    public function update(string $nit, array $data): ?Empresa
    {
        $empresa = $this->repo->find($nit);
        if (!$empresa) return null;
        return $this->repo->update($empresa, $data);
    }

    public function find(string $nit): ?Empresa
    {
        return $this->repo->find($nit);
    }

    public function all()
    {
        return $this->repo->all();
    }

    public function deleteInactives(): int
    {
        return $this->repo->deleteInactives();
    }
}
