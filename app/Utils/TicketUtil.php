<?php

namespace App\Utils;

use App\Models\Ticket;

class TicketUtil
{
    function generateNumber($sessionId, $fk_servicio_id, $prioritario)
    {
        $max = Ticket::where([
            'fk_sesion_id' => $sessionId,
            'fk_servicio_id' => $fk_servicio_id,
            'prioritario' => $prioritario,
        ])->max('numero');

        return ($max ?? 0) + 1;
    }
}
