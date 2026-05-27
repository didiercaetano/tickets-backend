<?php

namespace Tests\Feature\Admin\Ticket;

use App\Facades\Test\TestUser;
use App\Models\Box;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\Session;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use WithFaker;

    protected Session $session;
    protected Service $service;
    protected Ticket $item;
    protected Box $box;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(TestUser::create()->get());

        $this->box = Box::inRandomOrder()->first();
        $this->session = Session::inRandomOrder()->first();
        $this->service = Service::inRandomOrder()->first();

        // $this->item = Ticket::factory()->create([
        //     'fk_organismo_id' => $this->sucursal->organismo_id,
        //     'fk_organo_id' => $this->faker->randomElement([$this->session->organo_id, null])
        // ]);
    }

    // function test_obtener_lista(): void
    // {
    //     Ticket::factory(10)->create();

    //     $this->getJson(route('admin.ticket.index'))->assertOk();
    // }

    function test_obtener_pendientes(): void
    {
        Ticket::factory(10)->create();

        $this->getJson(route('admin.ticket.pending'))->assertOk();
    }

    function test_registrar_item(): void
    {
        $payload = Ticket::factory()->make()->toArray();

        $this->postJson(route('admin.ticket.store'), $payload)->assertCreated();
    }

    // function test_obtener_detalle(): void
    // {
    //     $this->actingAs(TestUser::create()->get())
    //         ->getJson(route('admin.candidacy.show', $this->item))->assertOk();
    // }

    // function test_obtener_detalle_edicion(): void
    // {
    //     $this->actingAs(TestUser::create()->get())
    //         ->getJson(route('admin.candidacy.edit', $this->item))->assertOk();
    // }

    // function test_actualizar_item(): void
    // {
    //     $this->actingAs(TestUser::create()->get());

    //     $payload = Ticket::factory()->make()->toArray();

    //     $this->putJson(route('admin.candidacy.update', $this->item), $payload)->assertOk();

    //     $this->item->refresh();

    //     $this->assertDatabaseHas('candidaturas', ['nombre' => $payload['nombre']]);
    // }

    // function test_eliminar_item(): void
    // {
    //     $this->actingAs(TestUser::create()->get())
    //         ->deleteJson(route('admin.candidacy.destroy', $this->item))
    //         ->assertNoContent();

    //     $this->assertSoftDeleted($this->item);
    // }
}
