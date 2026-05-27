<?php

namespace App\Models\Commun;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $connection = 'pgsql';
    protected $hidden = ['pivot'];
}
