<?php

namespace Tests\Feature\Admin\User;

use App\Facades\Test\TestUser;
use App\Models\Commun\User;
use App\Models\Sucursal;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use WithFaker;

    protected Sucursal $sucursal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(TestUser::create()->get());

        $this->sucursal = Sucursal::inRandomOrder()->first();
    }

    function test_obtener_lista(): void
    {
        $this->getJson(route('admin.user.index'))->assertOk();
    }

    function test_registrar_item(): void
    {
        $payload = [
            "pers_id" => 2268,
            "activo" => false,
            "fk_sucursal_id" => $this->sucursal->sucursal_id,
            "asignacion" => [
                "fk_ventanilla_id" => $this->sucursal->ventanillas()->inRandomOrder()->first()->ventanilla_id,
            ]
        ];

        $this->postJson(route('admin.user.store'), $payload)->assertCreated();
    }

    function test_actualizar_item(): void
    {
        $user = User::inRandomOrder()->first();

        $this->assertDatabaseHas('ventanillas', [
            'ventanilla_id' =>  $user->asignacion->fk_ventanilla_id
        ]);

        $fk_ventanilla_id = $this->sucursal->ventanillas()->inRandomOrder()->first()->ventanilla_id;

        $payload = [
            "pers_id" => $user->pers_id,
            "activo" => false,
            'asignacion' => [
                "fk_ventanilla_id" => $fk_ventanilla_id,
            ]
        ];

        $this->putJson(route('admin.user.update', $user), $payload)->assertOk();

        $this->assertDatabaseHas('ventanillas', ['ventanilla_id' =>  $fk_ventanilla_id]);

        $this->assertDatabaseHas('usuarios', ['pers_id' =>  $user->pers_id, 'activo' => false]);
    }
}
