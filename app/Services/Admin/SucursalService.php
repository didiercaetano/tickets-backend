<?php

namespace App\Services\Admin;

use Illuminate\Http\Request;
use App\Models\Sucursal;

class SucursalService
{
    function domain()
    {
        return Sucursal::get(['sucursal_id', 'nombre']);
    }
}
