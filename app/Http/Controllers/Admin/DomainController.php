<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\Domain\DomainService;
use Illuminate\Http\Request;

class DomainController extends Controller
{
    function __construct(protected DomainService $domainService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    function index()
    {
        return $this->domainService->index();
    }
}
