<?php

namespace App\Models;

use App\Models\Commun\User;
use App\Traits\Auditable;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use HasAudit, Auditable;

    protected $table = 'asignaciones';
    protected $primaryKey = 'asignacion_id';
    protected $guarded = ['asignacion_id'];
    protected $hidden = ['eliminado_el'];

    /**
     * Relationships
     */
    function ventanilla()
    {
        return $this->belongsTo(Box::class, 'fk_ventanilla_id', 'ventanilla_id');
    }

    function usuario()
    {
        return $this->belongsTo(User::class, 'fk_usuario_id', 'pers_id');
    }

    function fichas()
    {
        return $this->hasMany(Ticket::class, 'fk_asignacion_id', 'asignacion_id');
    }
}
