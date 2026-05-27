<?php

namespace App\Services\Admin;

use App\Enums\Domains\State\StateTicket;
use App\Events\TicketCalled;
use App\Events\TicketCreated;
use App\Events\TicketFinished;
use App\Events\TicketRecalled;
use App\Filters\Ticket\DateFromFilter;
use App\Filters\Ticket\DateToFilter;
use App\Filters\Ticket\SucursalFilter;
use App\Filters\Ticket\UserFilter;
use Illuminate\Http\Request;
use App\Utils\TicketUtil;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class TicketService
{
    function __construct(
        private TicketUtil $ticketUtil,
        private TracingService $tracingService,
    ) {}

    function index()
    {
        return QueryBuilder::for(Ticket::class)
            ->allowedFilters([
                AllowedFilter::custom('usuario', new UserFilter),
                AllowedFilter::custom('sucursal', new SucursalFilter),
                AllowedFilter::custom('fecha_hasta', new DateToFilter),
                AllowedFilter::custom('fecha_desde', new DateFromFilter),
            ])
            ->with([
                'sesion.sucursal:sucursal_id,nombre',
                'asignacion.usuario:pers_id,nombre_completo',
            ])
            ->withRelations()
            ->get();
    }

    function pending()
    {
        $fk_sesion_id = user()->sesion?->sesion_id;
        $estados = [StateTicket::REGISTRADO->value, StateTicket::EN_ATENCION->value];

        $prioritarios = Ticket::withRelations()
            ->whereIn('fk_dominio_estado_id', $estados)
            ->where(['fk_sesion_id' => $fk_sesion_id, 'prioritario' => true])
            ->orderBy('ficha_id')
            ->limit(2)
            ->get([
                'ficha_id',
                'fk_servicio_id',
                'numero',
                'prioritario',
                'fk_dominio_estado_id',
                'fk_asignacion_id',
            ]);

        $restantes = Ticket::withRelations()
            ->whereIn('fk_dominio_estado_id', $estados)
            ->where(['fk_sesion_id' => $fk_sesion_id, 'prioritario' => false])
            ->orderBy('ficha_id')
            ->limit(5 - $prioritarios->count())
            ->get([
                'ficha_id',
                'fk_servicio_id',
                'numero',
                'prioritario',
                'fk_dominio_estado_id',
                'fk_asignacion_id',
            ]);

        return $prioritarios
            ->concat($restantes)
            ->values();
    }

    function store(Request $request)
    {
        return DB::transaction(function () use ($request) {
            $prioritario = $request->prioritario;
            $fk_sesion_id = user()->sesion->sesion_id;
            $fk_servicio_id = $request->fk_servicio_id;
            $fk_dominio_estado_id = StateTicket::REGISTRADO->value;
            $numero = $this->ticketUtil->generateNumber($fk_sesion_id, $fk_servicio_id, $prioritario);

            $ticket = Ticket::create(compact(
                'numero',
                'prioritario',
                'fk_sesion_id',
                'fk_servicio_id',
                'fk_dominio_estado_id'
            ));

            $this->tracingService->store($ticket, StateTicket::REGISTRADO->value);

            event(new TicketCreated($ticket->load([
                'servicio:servicio_id,codigo,emoji',
                'asignacion:asignacion_id,fk_ventanilla_id' => [
                    'ventanilla:ventanilla_id,numero'
                ],
            ])));

            return $ticket;
        });
    }

    function next()
    {
        return DB::transaction(function () {
            $ticket = Ticket::where([
                'fk_sesion_id' => user()->sesion->sesion_id,
                'fk_dominio_estado_id' => StateTicket::REGISTRADO->value,
            ])
                ->orderByDesc('prioritario')
                ->orderBy('ficha_id')
                ->lockForUpdate()
                ->first();

            if (!$ticket)
                return;

            $ticket->update([
                'fk_asignacion_id' => user()->asignacion->asignacion_id,
                'fk_dominio_estado_id' => StateTicket::EN_ATENCION->value,
                'atendido_el' => now(),
            ]);

            $this->tracingService->store($ticket, StateTicket::EN_ATENCION->value);

            event(
                new TicketCalled($ticket->load([
                    'servicio:servicio_id,codigo,emoji',
                    'asignacion:asignacion_id,fk_ventanilla_id' => [
                        'ventanilla:ventanilla_id,numero'
                    ],
                ]))
            );

            return $ticket;
        });
    }

    function current()
    {
        $ticket = user()->asignacion->fichas()
            ->withRelations()
            ->where('fk_dominio_estado_id', StateTicket::EN_ATENCION->value)
            ->first();

        return $ticket;
    }

    function finish(Ticket $ticket)
    {
        return DB::transaction(function () use ($ticket) {
            $ticket->update([
                'fk_dominio_estado_id' => StateTicket::FINALIZADO->value,
                'finalizado_el' => now(),
            ]);

            $this->tracingService->store($ticket, StateTicket::FINALIZADO->value);

            event(new TicketFinished($ticket));

            return $ticket->refresh();
        });
    }

    function recall(Ticket $ticket)
    {
        $ticket = Ticket::withRelations()
            ->where('ficha_id', $ticket->ficha_id)
            ->firstOrFail();

        event(new TicketRecalled($ticket));

        return $ticket;
    }
}
