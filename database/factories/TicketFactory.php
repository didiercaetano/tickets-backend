<?php

namespace Database\Factories;

use App\Enums\Domains\State\StateTicket;
use App\Models\Service;
use App\Models\Session;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $numero = 1;
        $session = Session::all();
        $services = Service::all();

        return [
            'fk_sesion_id' => $session->random()->sesion_id,
            'fk_servicio_id' => $services->random()->servicio_id,
            'fk_dominio_estado_id' => StateTicket::REGISTRADO->value,
            'numero' => $numero++,
            'prioritario' => $this->faker->boolean,
        ];
    }
}
