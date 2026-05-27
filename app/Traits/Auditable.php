<?php

namespace App\Traits;

use App\Models\Commun\Binnacle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Log;

/**
 * @mixin \Illuminate\Database\Eloquent\Model
 * @method static void created(callable $callback)
 * @method static void updated(callable $callback)
 * @method static void deleted(callable $callback)
 * @method static void deleting(callable $callback)
 */
trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            $model->store('creación', null, $model->getAttributes());
        });

        static::updated(function ($model) {
            $original = $model->getOriginal();
            $changes = $model->getDirty();

            if (!empty($changes)) {
                $model->store('actualización', $original, $changes);
            }
        });

        static::deleted(function ($model) {
            $model->store('eliminación', $model->getOriginal(), null);
        });

        static::deleting(function ($model) {
            $model->store('eliminación', $model->getOriginal(), null);
        });
    }

    public function store($even, $previousData, $newData)
    {
        try {
            Binnacle::create([
                'modelo_id' => $this->getKey(),
                'modelo' => class_basename($this),
                'datos_anteriores' => $previousData ? json_encode($previousData) : null,
                'datos_nuevos' => $newData ? json_encode($newData) : null,
                'evento' => $even,
                'ruta' => Request::path(),
                'metodo' => Request::method(),
                'estado_http' => http_response_code(),
                'ip' => request()->header('X-Forwarded-For'),
                'user_agent' => Request::userAgent(),
                'registrado_el' => now(),
                'registrado_por' => Auth::id(),
            ]);
        } catch (\Throwable $e) {
            Log::warning("No se pudo registrar en la bitácora: " . $e->getMessage());
        }
    }
}
