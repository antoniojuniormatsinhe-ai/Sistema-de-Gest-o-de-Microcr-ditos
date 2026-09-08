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
            'loan_id'     => 'required|exists:loans,id',
            'amount_paid' => 'required|numeric|min:0.01',
        ]);

        $valorPago = $request->amount_paid;

        // DB::transaction garante que a operação ocorra sem falhas intermediárias
        DB::transaction(function () use ($request, &$valorPago) {

            // 2. Encontra o empréstimo selecionado
            $loan = Loan::findOrFail($request->loan_id);

            // 3. Obtém o saldo total com mora dinâmica para impedir pagamentos em excesso
            $saldoTotalComMora = $loan->balance;

            if ($valorPago > $saldoTotalComMora) {
                $valorPago = $saldoTotalComMora;
            }

            // 4. Captura o saldo BASE puro da tabela (ignorando os juros calculados pelo Accessor)
            $saldoBaseOriginal = $loan->getRawOriginal('balance');

            // 5. Calcula o novo saldo base e evita valores negativos
            $novoSaldoBase = $saldoBaseOriginal - $valorPago;

            if ($novoSaldoBase < 0) {
                $novoSaldoBase = 0;
            }

            // 6. Atualiza e salva o saldo base real no banco de dados
            $loan->balance = $novoSaldoBase;
            $loan->save();

            // 7. Registra a transação no histórico
            Transaction::create([
                'loan_id' => $loan->id,
                'amount'  => $valorPago,
            ]);
        });

        // 8. Retorna para a visualização com mensagem de confirmação
        return back()->with('success', 'Pagamento de ' . number_format($valorPago, 2, ',', ' ') . ' MT registado com sucesso!');
    }
}
