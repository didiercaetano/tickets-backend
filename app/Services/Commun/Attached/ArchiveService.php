<?php

namespace App\Services\Commun\Attached;

use App\Models\Commun\Archive;
use App\Models\Commun\Attached;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ArchiveService
{
    function store(Attached $attached, UploadedFile $archive, string $path)
    {
        $mes = now()->format('m');
        $gestion = now()->format('Y');
        $ubicacion = $archive->store("{$gestion}/{$mes}/$path");

        $tamano = $archive->getSize();
        $mime_type = $archive->getMimeType();
        $nombre_hash = $archive->hashName();
        $nombre_original = $archive->getClientOriginalName();
        $extension = $archive->getClientOriginalExtension();

        return $attached->archivo()->create(compact(
            'nombre_original',
            'nombre_hash',
            'ubicacion',
            'extension',
            'tamano',
            'mime_type',
            'gestion',
            'mes'
        ));
    }

    function show(string $path)
    {
        return Storage::download($path);
    }

    function destroy(Archive $archive)
    {
        $archive->delete();
    }

}
