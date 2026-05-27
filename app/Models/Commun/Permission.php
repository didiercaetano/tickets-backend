<?php

namespace App\Models\Commun;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    protected $connection = 'pgsql';
    protected $hidden = ['pivot', 'guard_name', 'created_at', 'updated_at'];
}
