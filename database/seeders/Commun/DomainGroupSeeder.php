<?php

namespace Database\Seeders\Commun;

use App\Models\Commun\DomainGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\DomainGroup as DomainGroupEnum;

class DomainGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = [
            ['nombre' => DomainGroupEnum::ADJUNTO->label()],
            ['nombre' => DomainGroupEnum::ESTADO_SESION->label()],
            ['nombre' => DomainGroupEnum::ESTADO_TICKET->label()],
            ['nombre' => DomainGroupEnum::TIPO_MULTIMEDIA->label()],
        ];

        collect($groups)->each(fn($group) => DomainGroup::create($group));
    }
}
