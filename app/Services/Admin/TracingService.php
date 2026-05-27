<?php

namespace App\Services\Admin;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TracingService
{
    function store(Ticket $ticket, $state)
    {
        $ticket->seguimientos()->create([
            'fk_dominio_estado_id' => $state,
        ]);
    }
}
