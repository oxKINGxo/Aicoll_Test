<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Empresa;

class EmpresasTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_empresa()
    {
        $payload = [
            'nit' => '9001',
            'nombre' => 'Test S.A.',
            'direccion' => 'Dir',
            'telefono' => '300'
        ];

        $this->postJson('/api/empresas', $payload)
             ->assertStatus(201)
             ->assertJsonFragment(['nit' => '9001', 'estado' => 'Activo']);

        $this->assertDatabaseHas('empresas', ['nit' => '9001']);
    }

    public function test_no_crear_con_nit_duplicado()
    {
        Empresa::create(['nit'=>'9002','nombre'=>'A','estado'=>'Activo']);
        $payload = ['nit'=>'9002','nombre'=>'B'];
        $this->postJson('/api/empresas', $payload)
             ->assertStatus(422);
    }

    public function test_actualizar_empresa()
    {
        Empresa::create(['nit'=>'9003','nombre'=>'A','estado'=>'Activo']);
        $payload = ['nombre'=>'A2','direccion'=>'X','telefono'=>'T','estado'=>'Inactivo'];
        $this->putJson('/api/empresas/9003', $payload)
             ->assertStatus(200)
             ->assertJsonFragment(['nombre'=>'A2','estado'=>'Inactivo']);
    }
}
