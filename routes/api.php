<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmpresasController;

Route::get('/ping-test', function () {
    return response()->json(['pong' => true]);
});

Route::prefix('empresas')->group(function () {
    Route::post('/', [EmpresasController::class, 'store']);
    Route::put('/{nit}', [EmpresasController::class, 'update']);
    Route::get('/{nit}', [EmpresasController::class, 'show']);
    Route::get('/', [EmpresasController::class, 'index']);
    Route::delete('/inactivas', [EmpresasController::class, 'deleteInactives']);
});
