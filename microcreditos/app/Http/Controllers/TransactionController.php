<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'client_id'   => 'required|exists:clients,id',
            'amount_paid' => 'required|numeric|min:1',
        ]);

        $loan = Loan::query()->where('client_id', $request->client_id)
                    ->where('balance', '>', 0)
                    ->first();

        if ($loan) {
            $valorPago = (float) $request->amount_paid;

            // Valida contra o saldo dinâmico total com mora
            $saldoTotalComMora = $loan->balance;
            if ($valorPago > $saldoTotalComMora) {
                $valorPago = $saldoTotalComMora;
            }

            // 1. Atualizar o saldo base de forma segura (obtém o valor real da BD sem o accessor)
            $saldoBaseOriginal = (float) $loan->getRawOriginal('balance');
            $novoSaldoBase = $saldoBaseOriginal - $valorPago;

            if ($novoSaldoBase < 0) {
                $novoSaldoBase = 0;
            }

            $loan->balance = $novoSaldoBase;

            if ($novoSaldoBase == 0) {
                $loan->status = 'paid';
            }

            $loan->save();

            // 2. Registar o histórico detalhado do pagamento
            \App\Models\Transaction::create([
                'loan_id' => $loan->id,
                'amount'  => $valorPago,
            ]);

            return redirect()->route('dashboard.index')->with('success', 'Pagamento de ' . number_format($valorPago, 2, ',', ' ') . ' MT registado com sucesso!');
        }

        return redirect()->back()->withErrors(['Nenhuma dívida ativa encontrada.']);
    }
}
