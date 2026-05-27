<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\SignOutService;
use Illuminate\Http\Request;


class SignOutController extends Controller
{
    public function __construct(public SignOutService $signOutService) {}

    function signOut()
    {
        $this->signOutService->signOut();

        return response(status: 204);
    }
}
