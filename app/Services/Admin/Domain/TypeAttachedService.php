<?php

namespace App\Services\Admin\Domain;

use App\Enums\Domains\Attached\TypeAttached;
use App\Models\Commun\Attached;
use Illuminate\Support\Facades\Request;

class TypeAttachedService
{
    function isArchive(Attached $item)
    {
        return $item->fk_tipo_id == TypeAttached::ARCHIVO->value;
    }

    function isCorrespondence(Attached $item)
    {
        return $item->fk_tipo_id == TypeAttached::CORRESPONDENCIA->value;
    }
}
