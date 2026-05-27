<?php

namespace App\Filters\Domain;

use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class ExcludeDomainFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property)
    {
        $query->whereNotIn('dominio_id', is_array($value) ? $value : [$value]);
    }
}
