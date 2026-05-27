<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Box extends Model
{
    use HasAudit, SoftDeletes, Auditable;

    protected $table = 'ventanillas';
    protected $primaryKey = 'ventanilla_id';
    protected $guarded = ['ventanilla_id'];
    protected $hidden = ['eliminado_el'];
    /**
     * Relationships
     */
    public function asignaciones()
    {
        return $this->hasMany(Assignment::class, 'fk_ventanilla_id', 'ventanilla_id');
    }
}
