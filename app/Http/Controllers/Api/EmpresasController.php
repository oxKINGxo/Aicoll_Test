<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmpresaRequest;
use App\Http\Requests\UpdateEmpresaRequest;
use App\Services\EmpresaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class EmpresasController extends Controller
{
    protected EmpresaService $service;

    public function __construct(EmpresaService $service)
    {
        $this->service = $service;
    }

    public function store(StoreEmpresaRequest $request): JsonResponse
    {
        $data = $request->only(['nit', 'nombre', 'direccion', 'telefono']);
        try {
            $empresa = $this->service->create($data);
            return response()->json($empresa, 201);
        } catch (QueryException $e) {
            // detectar error de unique por si hay race condition
            return response()->json(['error' => 'No se pudo crear la empresa. Posible NIT duplicado.'], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error interno'], 500);
        }
    }

    public function update(UpdateEmpresaRequest $request, string $nit): JsonResponse
    {
        $data = $request->only(['nombre','direccion','telefono','estado']);
        $empresa = $this->service->update($nit, $data);
        if (!$empresa) return response()->json(['error' => 'Empresa no encontrada'], 404);
        return response()->json($empresa);
    }

    public function show(string $nit): JsonResponse
    {
        $empresa = $this->service->find($nit);
        if (!$empresa) return response()->json(['error' => 'Empresa no encontrada'], 404);
        return response()->json($empresa);
    }

    public function index(): JsonResponse
    {
        $all = $this->service->all();
        return response()->json($all);
    }

    public function deleteInactives(): JsonResponse
    {
        $count = $this->service->deleteInactives();
        return response()->json(['deleted' => $count]);
    }
}
