<?php

namespace App\Services\Admin;

use App\Models\Box;
use Illuminate\Http\Request;

class BoxService
{
    function domain()
    {
        $fk_sucursal_id = user()->sucursal->sucursal_id;

        return Box::where('fk_sucursal_id', $fk_sucursal_id)
            ->orderBy('numero', 'asc')
            ->get([
                'ventanilla_id',
                'numero'
            ]);
    }
}
