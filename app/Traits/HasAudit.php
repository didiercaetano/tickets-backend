<?php

namespace App\Traits;

use App\Models\Commun\User;
use Illuminate\Support\Facades\Auth;

/**
 * @mixin \Illuminate\Database\Eloquent\Model
 * @method static void creating(callable $callback)
 * @method static void updating(callable $callback)
 * @method static void deleting(callable $callback)
 */
trait HasAudit
{
    public $timestamps = false;
    const DELETED_AT = 'eliminado_el';
    const CREATED_AT = 'registrado_el';

    public static function bootHasAudit()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->registrado_el = now();
                $model->registrado_por = $model->registrado_por ?? user()->pers_id;
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->actualizado_el = now();
                $model->actualizado_por = user()->pers_id;
            }
        });

        static::deleting(function ($model) {
            if (Auth::check() && !$model->isForceDeleting()) {
                $model->eliminado_por = user()->pers_id;
                $model->save();
            }
        });
    }

    function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    function actualizadoPor()
    {
        return $this->belongsTo(User::class, 'actualizado_por');
    }

    function eliminadoPor()
    {
        return $this->belongsTo(User::class, 'eliminado_por');
    }
}
