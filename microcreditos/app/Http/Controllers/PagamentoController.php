<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagamentoController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar que os dados vieram corretos do Dashboard
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'amount_paid' => 'required|numeric|min:0.01',
        ]);

        $valorOriginalPago = $request->amount_paid;
        $valorPago = $request->amount_paid;
        $clienteId = $request->client_id;

        // DB::transaction garante que se der erro a meio (ex: falha de internet), ele não guarda os pagamentos pela metade
        DB::transaction(function () use ($clienteId, &$valorPago) {
            
            // 2. Vai buscar todos os empréstimos ativos deste cliente, ordenados pela data limite (os mais antigos primeiro)
            $emprestimosAtivos = Loan::where('client_id', $clienteId)
                ->where('balance', '>', 0)
                ->orderBy('due_date', 'asc')
                ->get();

            // 3. Sistema de Cascata (Distribui o dinheiro)
            foreach ($emprestimosAtivos as $loan) {
                if ($valorPago <= 0) {
                    break; // Se o dinheiro do cliente acabou, pára o ciclo
                }

                if ($valorPago >= $loan->balance) {
                    // O valor dado chega para QUITAR este empréstimo totalmente
                    $valorAbatido = $loan->balance;
                    
                    $loan->balance = 0;
                    $loan->save();

                    // Regista o recibo/transação no histórico
                    Transaction::create([
                        'loan_id' => $loan->id,
                        'amount' => $valorAbatido
                    ]);

                    // Desconta o valor que acabámos de usar e passa para o próximo empréstimo
                    $valorPago -= $valorAbatido; 
                } else {
                    // O valor não chega para quitar tudo, abate apenas o que deu
                    $loan->balance -= $valorPago;
                    $loan->save();

                    // Regista o recibo/transação no histórico
                    Transaction::create([
                        'loan_id' => $loan->id,
                        'amount' => $valorPago
                    ]);

                    $valorPago = 0; // O dinheiro acabou
                }
            }
        });

        // 4. Redirecionar de volta ao Dashboard com a mensagem de sucesso!
        return back()->with('success', 'Pagamento de ' . number_format($valorOriginalPago, 2, ',', ' ') . ' MT registado com sucesso!');
    }
}