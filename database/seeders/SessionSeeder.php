<?php

namespace Database\Seeders;

use App\Models\Session;
use App\Models\Sucursal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sucursal::all()->each(fn($sucursal) => Session::factory()->create([
            'fk_sucursal_id' => $sucursal->sucursal_id,
        ]));
    }
}
