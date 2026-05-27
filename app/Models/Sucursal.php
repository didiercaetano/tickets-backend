<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sucursal extends Model
{
    use HasAudit, SoftDeletes, Auditable;

    protected $table = 'sucursales';
    protected $primaryKey = 'sucursal_id';
    protected $guarded = ['sucursal_id'];
    protected $hidden = ['eliminado_el'];
    /**
     * Relationships
     */
    function sesiones()
    {
        return $this->hasMany(Session::class, 'fk_sucursal_id', 'sucursal_id');
    }

    function multimedias()
    {
        return $this->hasMany(Multimedia::class, 'fk_sucursal_id', 'sucursal_id');
    }

    function ventanillas()
    {
        return $this->hasMany(Box::class, 'fk_sucursal_id', 'sucursal_id');
    }
}
