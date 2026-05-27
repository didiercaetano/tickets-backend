<?php

namespace App\Models\Commun;

use Illuminate\Database\Eloquent\Model;

class Access extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'accesos';
    protected $primaryKey = 'acceso_id';
    public $timestamps = false;
    protected $guarded = [];
}
