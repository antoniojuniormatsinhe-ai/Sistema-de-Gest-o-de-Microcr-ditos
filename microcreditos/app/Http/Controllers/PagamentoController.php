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
        // 1. Validar os dados do formulário de pagamento
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'amount_paid' => 'required|numeric|min:0.01',
        ]);

        $valorPago = $request->amount_paid;

        // DB::transaction garante que não há falhas se a internet cair a meio
        DB::transaction(function () use ($request, &$valorPago) {
            
            // 2. Encontra o empréstimo específico que o gestor escolheu pagar
            $loan = Loan::findOrFail($request->loan_id);

            // 3. Prevenção: Se o gestor digitar mais dinheiro do que a dívida, o sistema aceita apenas o valor exato
            if ($valorPago > $loan->balance) {
                $valorPago = $loan->balance;
            }

            // 4. Abate a dívida
            $loan->balance -= $valorPago;
            $loan->save();

            // 5. Gera o "Recibo" (Transaction) para o histórico
            Transaction::create([
                'loan_id' => $loan->id,
                'amount' => $valorPago
            ]);
        });

        // 6. Volta para o perfil do cliente com mensagem de sucesso
        return back()->with('success', 'Pagamento de ' . number_format($valorPago, 2, ',', ' ') . ' MT registado com sucesso!');
    }
}