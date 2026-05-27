<?php

namespace App\Services\Admin;

use Illuminate\Http\Request;
use App\Models\Multimedia;

class MultimediaService
{
    function store(Request $request)
    {
        $mes = now()->format('m');
        $gestion = now()->format('Y');
        $nombre = $request->file('archivo')->hashName();
        $fk_sucursal_id = $request->input('fk_sucursal_id');
        $fk_dominio_tipo_id = $request->input('fk_dominio_tipo_id');
        $path = $request->file('archivo')->store("multimedia/{$fk_sucursal_id}/{$gestion}/{$mes}");

        Multimedia::where([
            'activo' => true,
            'fk_sucursal_id' => $fk_sucursal_id,
        ])->update(['activo' => false]);

        return Multimedia::create(compact('fk_sucursal_id', 'fk_dominio_tipo_id', 'nombre', 'path'));
    }

    function current()
    {
        return Multimedia::with('tipo')->where([
            'fk_sucursal_id' => user()->sucursal->sucursal_id,
            'activo' => true
        ])->first([
            'multimedia_id',
            'fk_dominio_tipo_id',
            'fk_sucursal_id',
            'nombre',
            'path',
            'activo'
        ]);
    }
}
