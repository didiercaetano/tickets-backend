<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\Admin\TicketService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    function __construct(
        private TicketService $ticketService
    ) {}

    /**
     * Display a listing of the resource.
     */
    function index()
    {
        return $this->ticketService->index();
    }

    /**
     * Display a listing of the pending resource.
     */
    function pending()
    {
        return $this->ticketService->pending();
    }

    /**
     * Store a newly created resource in storage.
     */
    function store(Request $request)
    {
        return $this->ticketService->store($request);
    }

    /**
     * Display a listing of the next resource.
     */
    function next()
    {
        return $this->ticketService->next();
    }

    /**
     * Display a listing of the current resource.
     */
    function current()
    {
        return $this->ticketService->current();
    }

    /**
     * Display a listing of the recalled resource.
     */
    function recall(Ticket $item)
    {
        return $this->ticketService->recall($item);
    }

    /**
     * Change status of the current resource to finish.
     */
    function finish(Ticket $item)
    {
        return $this->ticketService->finish($item);
    }
}
