<?php

namespace App\Traits\Test;

use App\Models\Commun\User;
use App\Facades\Test\TestUser;

trait Authenticate
{

    protected function login(array $permissions = [], string|null $guard = null)
    {
        $user = TestUser::create()->assignPermissions($permissions)->get();

        $this->actingAs($user, $guard);

        return $this;
    }
}
