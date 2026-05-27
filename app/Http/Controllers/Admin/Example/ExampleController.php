<?php

namespace App\Http\Controllers\Admin\Example;

use App\Http\Controllers\Controller;
use App\Models\Attached;
use App\Models\Example;
use App\Services\Commun\Attached\ArchiveService;
use App\Services\Commun\Attached\AttachedService;
use App\Services\Commun\Attached\CorrespondenceService;
use Illuminate\Http\Request;

class ExampleController extends Controller
{
    function __construct(
        public ArchiveService $archiveService,
        public AttachedService $attachedService,
        public CorrespondenceService $correspondenceService
    ) {
    }

    function store(Request $request)
    {
        $item = Example::create($request->all());

        return $item;
    }
}
