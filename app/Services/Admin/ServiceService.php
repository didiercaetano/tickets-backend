<?php

namespace App\Services\Admin;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceService
{
    function index()
    {
        return Service::all();
    }

    function domain()
    {
        return Service::where([
            'fk_sucursal_id' => user()->sucursal->sucursal_id,
            'activo' => true
        ])
            ->orderBy('servicio_id', 'asc')
            ->get(['servicio_id', 'fk_sucursal_id', 'nombre', 'codigo', 'emoji']);
    }
}
