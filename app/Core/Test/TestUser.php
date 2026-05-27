<?php

namespace App\Core\Test;

use App\Models\Commun\User;

class TestUser
{
    private $user;

    function create()
    {
        $this->user = User::inRandomOrder()->first();

        return $this;
    }

    function get()
    {
        return $this->user;
    }

    function assignPermissions(array $permissions = [])
    {
        $this->user->syncPermissions($permissions);

        return $this;
    }

    function getPermissions()
    {
        $this->user->getPermissionNames()->toArray();
    }

    function update(User $user, array $data, array $roles = [])
    {
        $user->update($data);

        $this->user->syncRoles($roles);

        $this->user = $user;

        return $this;
    }
}
