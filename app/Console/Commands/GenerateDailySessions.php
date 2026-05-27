<?php

namespace App\Console\Commands;

use App\Models\Sucursal;
use Illuminate\Console\Command;

class GenerateDailySessions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-daily-sessions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Sucursal::all()->each(function ($sucursal) {
            $sucursal->sesiones()->create(['abierto_el' => now(),]);
        });

        $this->info('Sesiones diarias generadas correctamente.');
    }
}
