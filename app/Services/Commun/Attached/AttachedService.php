<?php

namespace App\Services\Commun\Attached;

use App\Models\Commun\Attached;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\Admin\Domain\TypeAttachedService;

class AttachedService
{
    function __construct(
        public ArchiveService $archiveService,
        public TypeAttachedService $typeAttachedService,
        public CorrespondenceService $correspondenceService
    ) {
    }

    function store(Model $model, array $payload)
    {
        return $model->adjuntos()->create($payload);
    }

    function show(Attached $attached)
    {
        return $this->typeAttachedService->isArchive($attached) ?
            $this->archiveService->show($attached->archivo->ubicacion) :
            $this->correspondenceService->show($attached);
    }

    function destroy(Attached $attached)
    {
        DB::transaction(function () use ($attached) {
            $this->typeAttachedService->isArchive($attached) ?
                $this->archiveService->destroy($attached->archivo)
                : $this->correspondenceService->destroy($attached->correspondencia);

            $attached->delete();
        });
    }
}
