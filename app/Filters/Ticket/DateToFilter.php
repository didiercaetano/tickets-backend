<?php

namespace App\Filters\Ticket;

use Carbon\Carbon;
use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class DateToFilter implements Filter
{
    function __invoke(Builder $query, $value, string $property)
    {
        $query->where('registrado_el', '<=', Carbon::parse($value)->endOfDay());
    }
}
