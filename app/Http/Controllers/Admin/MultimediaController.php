<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Multimedia;
use App\Services\Admin\MultimediaService;
use Illuminate\Http\Request;

class MultimediaController extends Controller
{
    function __construct(
        public MultimediaService $multimediaService
    ) {}
    /**
     * Display a listing of the resource.
     */
    function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    function store(Request $request)
    {
        return $this->multimediaService->store($request);
    }

    /**
     * Display the current resources.
     */
    function current()
    {
        return $this->multimediaService->current();
    }
    /**
     * Display the specified resource.
     */
    function show(Multimedia $multimedia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, Multimedia $multimedia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    function destroy(Multimedia $multimedia)
    {
        //
    }
}
