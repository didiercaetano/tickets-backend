<?php

namespace App\Models\Commun;

use App\Traits\Auditable;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attached extends Model
{
    use HasFactory, SoftDeletes, Auditable, HasAudit;

    const DELETED_AT = 'eliminado_el';

    protected $table = 'adjuntos';
    public $timestamps = false;
    protected $guarded = ['adjunto_id'];
    protected $hidden = ['eliminado_por', 'actualizado_el', 'eliminado_el'];
    protected $primaryKey = 'adjunto_id';

    function tipo()
    {
        return $this->belongsTo(Domain::class, 'fk_tipo_id', 'dominio_id');
    }

    function archivo()
    {
        return $this->hasOne(Archive::class, 'fk_adjunto_id', 'adjunto_id');
    }

    function correspondencia()
    {
        return $this->hasOne(Correspondence::class, 'fk_adjunto_id', 'adjunto_id');
    }

    function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por', 'usuario_id');
    }

    function actualizadoPor()
    {
        return $this->belongsTo(User::class, 'actualizado_por', 'usuario_id');
    }

    /**
     * Scope
     */
    public function scopeconRelationsBase(Builder $query): void
    {
        $query->with(
            [
                'tipo' => fn($query) => $query->select('dominio_id', 'nombre'),
                'archivo' =>
                    fn($query) => $query->select('archivo_id', 'fk_adjunto_id', 'nombre', 'extension'),
                'correspondencia' =>
                    fn($query) => $query->select('correspondencia_id', 'fk_adjunto_id', 'cite', 'hoja_ruta', 'referencia'),
                'registradoPor' => fn($query) => $query->select('usuario_id', 'nombre_completo'),
                'actualizadoPor' => fn($query) => $query->select('usuario_id', 'nombre_completo'),
            ]
        );
    }
}
