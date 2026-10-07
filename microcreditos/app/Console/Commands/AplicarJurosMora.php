<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Loan; // Confirma se o teu modelo se chama 'Loan' ou 'Emprestimo'
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AplicarJurosMora extends Command
{
   protected $signature = 'emprestimos:aplicar-juros';
    protected $description = 'Comando desativado. O cálculo de multas é feito dinamicamente no Model Loan.';

    public function handle()
    {
        $this->info('O cálculo de multas é gerido dinamicamente pelo modelo Loan.');
    }
}
