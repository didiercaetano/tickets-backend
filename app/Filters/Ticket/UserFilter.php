<?php

namespace App\Filters\Ticket;

use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class UserFilter implements Filter
{
    function __invoke(Builder $query, $value, string $property)
    {
        $query->whereHas('asignacion', fn($query) => $query->where('fk_usuario_id', $value));
    }
}
