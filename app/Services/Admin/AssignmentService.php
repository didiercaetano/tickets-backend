<?php

namespace App\Services\Admin;

use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentService
{
    function store(Request $request)
    {
        Assignment::create([
            'fk_usuario_id' => $request->input('pers_id'),
            'fk_ventanilla_id' => $request->input('asignacion.fk_ventanilla_id'),
        ]);
    }
}
