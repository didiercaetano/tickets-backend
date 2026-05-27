<?php

namespace App\Http\Controllers\Admin\Example;

use App\Http\Controllers\Controller;
use App\Models\Commun\Attached;
use App\Models\Example;
use App\Services\Commun\Attached\ArchiveService;
use App\Services\Commun\Attached\AttachedService;
use App\Services\Commun\Attached\CorrespondenceService;
use Illuminate\Http\Request;

class ExampleAttachedController extends Controller
{
    function __construct(
        public ArchiveService $archiveService,
        public AttachedService $attachedService,
        public CorrespondenceService $correspondenceService
    ) {
    }

    function archive(Example $example)
    {
        $attached = $this->attachedService->store($example, request(['fk_tipo_id', 'observacion']));

        $this->archiveService->store($attached, request('archivo'), 'example');

        return $attached;
    }

    function correspondence(Example $example)
    {
        $attached = $this->attachedService->store($example, request(['fk_tipo_id', 'observacion']));

        return $this->correspondenceService->store($attached, request([
            'id_correspondencia',
            'cite',
            'hoja_ruta',
            'referencia',
            'fecha'
        ]));
    }

    function show(Attached $attached)
    {
        return $this->attachedService->show($attached);
    }

    function destroy(Attached $attached)
    {
        $this->attachedService->destroy($attached);
    }
}
