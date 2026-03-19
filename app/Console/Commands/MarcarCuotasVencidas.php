<?php

namespace App\Console\Commands;

use App\Models\PlanPago;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MarcarCuotasVencidas extends Command
{
    protected $signature = 'cuotas:marcar-vencidas';
    protected $description = 'Marca como vencidas las cuotas con fecha de vencimiento pasada';

    public function handle()
    {
        $count = PlanPago::where('estado', 'pendiente')
            ->where('fecha_vencimiento', '<', Carbon::today())
            ->update(['estado' => 'vencido']);

        $this->info("Se marcaron {$count} cuotas como vencidas.");
        return Command::SUCCESS;
    }
}
