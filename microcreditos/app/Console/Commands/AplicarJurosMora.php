<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Loan; // Confirma se o teu modelo se chama 'Loan' ou 'Emprestimo'
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AplicarJurosMora extends Command
{
    /**
     * O nome e assinatura do comando (como o vais chamar no terminal).
     */
    protected $signature = 'emprestimos:aplicar-juros';

    /**
     * A descrição do comando.
     */
    protected $description = 'Aplica 1% de juros diários aos empréstimos em atraso';

    /**
     * Executa o comando.
     */
    public function handle()
    {
        $hoje = Carbon::today();

        // 1. Encontrar todos os empréstimos em atraso e não pagos
        $emprestimosEmAtraso = Loan::where('balance', '>', 0)
                                   ->where('due_date', '<', $hoje)
                                   ->get();

        $contador = 0;

        // 2. Aplicar o juro a cada um
        foreach ($emprestimosEmAtraso as $loan) {
            // Calcula 1% sobre o saldo atual (balance)
            $juroDoDia = $loan->balance * 0.01;
            
            // Soma o juro ao saldo devedor
            $loan->balance += $juroDoDia;
            
            // Se usares o total_amount para relatórios, deves somar lá também
            $loan->total_amount += $juroDoDia; 
            
            $loan->save();
            $contador++;
        }

        // Regista no log do Laravel para saberes que rodou com sucesso
        Log::info("Juros de mora aplicados com sucesso em {$contador} empréstimos.");
        
        $this->info("Concluído! Juros aplicados a {$contador} contratos.");
    }
}