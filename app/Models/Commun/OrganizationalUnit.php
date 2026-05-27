<?php

namespace App\Models\Commun;

use Illuminate\Database\Eloquent\Model;

class OrganizationalUnit extends Model
{
    protected $connection = 'rrhh';
    protected $table = 'unidades_organizacionales';
    protected $primaryKey = 'uni_org_id';
}
