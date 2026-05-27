<?php

namespace App\Console\Commands;

use App\Models\Session;
use Illuminate\Console\Command;

class CloseDailySessions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:close-daily-sessions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cierres las sesiones diarias a las 23:59 cada día';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Session::where('cerrado_el', null)->update(['cerrado_el' => now()]);

        $this->info('Sesiones diarias cerradas correctamente.');
    }
}
