<?php

namespace App\Services\Auth;

use App\Http\Requests\Auth\SignInRequest;
use App\Models\Role;
use Illuminate\Support\Facades\Http;

class RoleService
{
    function index()
    {
        return Role::orderBy('name', 'asc')->get();
    }
}
