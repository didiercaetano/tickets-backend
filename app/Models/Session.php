<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Session extends Model
{
    /** @use HasFactory<\Database\Factories\SessionFactory> */
    use HasFactory, Auditable;

    protected $table = 'sesiones';
    protected $primaryKey = 'sesion_id';
    protected $guarded = ['sesion_id'];
    public $timestamps = false;

    /**
     * Relationships
     */
    function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'fk_sucursal_id', 'sucursal_id');
    }
}
