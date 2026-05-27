<?php

namespace App\Services\Commun\Attached;

use App\Models\Commun\Attached;
use App\Models\Commun\Correspondence;

class CorrespondenceService
{
    function store(Attached $item, array $payload)
    {
        return $item->correspondencia()->create($payload);
    }

    function show(Attached $item)
    {
        return $item->correspondencia;
    }

    function destroy(Correspondence $item)
    {
        $item->delete();
    }
}
