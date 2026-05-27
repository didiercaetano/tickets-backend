<?php

namespace App\Filters\Ticket;

use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class SucursalFilter implements Filter
{
    function __invoke(Builder $query, $value, string $property)
    {
        $query->whereHas(
            'sesion.sucursal',
            fn($query) => $query->where('sucursal_id', $value ?? user()->sesion->sucursal->sucursal_id)
        );
    }
}
