<?php

namespace App\Services\Admin;

use App\Models\Commun\User;
use App\Services\Commun\RrhhService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserService
{
    function __construct(public RrhhService $rrhhService, public AssignmentService $assignmentService) {}

    function index()
    {
        $fk_sucursal_id = user()->sucursal->sucursal_id;

        return User::with([
            'registradoPor',
            'asignacion:asignacion_id,asignaciones.fk_usuario_id,fk_ventanilla_id' => [
                'ventanilla:ventanilla_id,numero'
            ]
        ])
            ->where('fk_sucursal_id', $fk_sucursal_id)->get([
                'pers_id',
                'nombre_completo',
                'activo',
                'registrado_el',
                'registrado_por'
            ]);
    }

    function store(Request $request)
    {
        return DB::transaction(function () use ($request) {

            $user = $this->rrhhService->getPersonById($request->input('pers_id'));

            $user = User::create([
                'pers_id' => $request->input('pers_id'),
                'fk_sucursal_id' => user()->sucursal->sucursal_id,
                'activo' => $request->input('activo'),
                'nombre_completo' => $user['nombreCompleto'],
                'correo_electronico' => $user['correoInstitucional'],
            ]);

            $this->assignmentService->store($request);

            return $user;
        });
    }

    function edit(User $user)
    {
        return $user->load([
            'asignacion:asignacion_id,asignaciones.fk_usuario_id,fk_ventanilla_id'
        ]);
    }

    function update(Request $request, User $user)
    {
        return DB::transaction(function () use ($user, $request) {

            $user->update(['activo' => $request->input('activo')]);

            $this->assignmentService->store($request);

            return $user->fresh();
        });
    }
}
