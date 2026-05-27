<?php

namespace App\Services\Admin\Domain;

use App\Filters\Domain\ExcludeDomainFilter;
use Illuminate\Support\Facades\Request;
use App\Models\Commun\Domain;
use App\Models\Commun\DomainGroup;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class DomainService
{
    function index()
    {
        return QueryBuilder::for(Domain::class)
            ->orderBy('nombre', 'asc')
            ->allowedFilters([
                AllowedFilter::custom('excluir', new ExcludeDomainFilter),
                AllowedFilter::exact('grupo', 'fk_dominio_grupo_id'),
            ])
            ->get();
    }

    function getDomainsByGroup($group)
    {
        return DomainGroup::where('nombre', $group->label())->first()->dominios()->get();
    }

    function getDomainIdByGroup($group, $domain)
    {
        return Domain::whereHas('grupo', fn($query) => $query->where('nombre', $group->label()))
            ->where('nombre', $domain->label())->first()->dominio_id;
    }

    function getRandomDomainByGroup($group)
    {
        return DomainGroup::where('nombre', $group->label())->first()->dominios()->get()->first()->dominio_id;
    }
}
