<?php

namespace App\Models;

use App\Models\Commun\Domain;
use App\Traits\Auditable;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Multimedia extends Model
{
    use HasAudit, SoftDeletes, Auditable;

    protected $table = 'multimedias';
    protected $primaryKey = 'multimedia_id';
    protected $guarded = ['multimedia_id'];
    protected $hidden = ['eliminado_el'];

    function tipo()
    {
        return $this->belongsTo(Domain::class, 'fk_dominio_tipo_id', 'dominio_id');
    }
}
