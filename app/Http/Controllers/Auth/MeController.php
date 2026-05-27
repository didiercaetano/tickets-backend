<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\MeService;
use Illuminate\Http\Request;

class MeController extends Controller
{
    public function __construct(public MeService $meService)
    {
    }

    public function __invoke()
    {
        return $this->meService->me();
    }
}
