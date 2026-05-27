<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\HasAudit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
    use HasFactory, HasAudit;

    protected $table = 'fichas';
    protected $primaryKey = 'ficha_id';
    protected $guarded = ['ficha_id'];

    protected $casts = [
        'registrado_el' => 'datetime',
        'atendido_el' => 'datetime',
        'finalizado_el' => 'datetime',
        'actualizado_el' => 'datetime',
    ];

    protected $appends = [
        'tiempo_espera',
        'tiempo_atencion',
        'tiempo_espera_humano',
        'tiempo_atencion_humano',
    ];
    /**
     * Relationships
     */
    function servicio()
    {
        return $this->belongsTo(Service::class, 'fk_servicio_id', 'servicio_id');
    }

    function sesion()
    {
        return $this->belongsTo(Session::class, 'fk_sesion_id', 'sesion_id');
    }

    function seguimientos()
    {
        return $this->hasMany(Tracing::class, 'fk_ficha_id', 'ficha_id');
    }

    function asignacion()
    {
        return $this->belongsTo(Assignment::class, 'fk_asignacion_id', 'asignacion_id');
    }
    /**
     * Scopes
     */
    function scopeWithRelations($query)
    {
        return $query->with([
            'servicio:servicio_id,codigo,emoji',
            'asignacion:asignacion_id,fk_usuario_id,fk_ventanilla_id' => ['ventanilla:ventanilla_id,numero'],
        ]);
    }
    /**
     * Attributes
     */
    protected function tiempoEspera(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->registrado_el && $this->atendido_el)
                ? round(
                    $this->registrado_el
                        ->diffInSeconds($this->atendido_el) / 60,
                    2
                )
                : null
        );
    }

    protected function tiempoEsperaHumano(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->registrado_el && $this->atendido_el)
                ? $this->registrado_el->diffForHumans(
                    $this->atendido_el,
                    [
                        'parts' => 2,
                        'short' => false,
                        'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE,
                    ]
                )
                : null
        );
    }

    protected function tiempoAtencion(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->atendido_el && $this->finalizado_el)
                ? round(
                    $this->atendido_el
                        ->diffInSeconds($this->finalizado_el) / 60,
                    2
                )
                : null
        );
    }

    protected function tiempoAtencionHumano(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->atendido_el && $this->finalizado_el)
                ? $this->atendido_el->diffForHumans(
                    $this->finalizado_el,
                    [
                        'parts' => 2,
                        'short' => false,
                        'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE,
                    ]
                )
                : null
        );
    }
}
