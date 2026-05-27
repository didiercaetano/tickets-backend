<?php

namespace Database\Seeders\Commun;

use App\Enums\Domains\Attached\TypeAttached;
use App\Enums\Domains\State\StateTicket;
use App\Enums\Domains\Type\TypeMultimedia;
use App\Models\Commun\Domain;
use App\Models\Commun\DomainGroup;
use App\Enums\DomainGroup as DomainGroupEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DomainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = DomainGroup::all();

        $domains = [
            DomainGroupEnum::ADJUNTO->label() => [
                new Domain(['nombre' => TypeAttached::ARCHIVO->label()]),
                new Domain(['nombre' => TypeAttached::CORRESPONDENCIA->label()]),
            ],
            DomainGroupEnum::ESTADO_TICKET->label() => [
                new Domain(['nombre' => StateTicket::REGISTRADO->label()]),
                new Domain(['nombre' => StateTicket::EN_ATENCION->label()]),
                new Domain(['nombre' => StateTicket::FINALIZADO->label()]),
            ],
            DomainGroupEnum::TIPO_MULTIMEDIA->label() => [
                new Domain(['nombre' => TypeMultimedia::IMAGEN->label()]),
                new Domain(['nombre' => TypeMultimedia::VIDEO->label()]),
            ]
        ];

        $groups->each(fn($group) => $group->dominios()->saveMany($domains[$group->nombre] ?? []));
    }
}
