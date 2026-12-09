<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Loan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PagamentoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'amount_paid' => 'required|numeric|min:0.01',
        ]);

        $valorPago = $request->amount_paid;

        DB::transaction(function () use ($request, &$valorPago) {

            $loan = Loan::query()
                ->whereKey($request->loan_id)
                ->lockForUpdate()
                ->firstOrFail();
            $client = Client::withoutGlobalScopes()
                ->whereKey($loan->client_id)
                ->first();

            if (! $client || $client->user_id !== Auth::id()) {
                abort(403, 'Acesso Negado.');
            }

            // Obtém o saldo dinâmico (com juros de mora se estiver em atraso)
            $saldoTotalComMora = $loan->balance;

            // Impede pagamento acima da dívida total atual
            if ($valorPago > $saldoTotalComMora) {
                $valorPago = $saldoTotalComMora;
            }

            // Lê o saldo base guardado na BD (sem o efeito do Accessor)
            $saldoBaseOriginal = (float) $loan->getRawOriginal('balance');

            // Abate o valor pago no saldo base de forma segura
            $novoSaldoBase = $saldoBaseOriginal - $valorPago;

            if ($novoSaldoBase < 0) {
                $novoSaldoBase = 0;
            }

            // Atualiza o saldo base e o estado do empréstimo se quitado
            $loan->balance = $novoSaldoBase;

            if ($novoSaldoBase == 0) {
                $loan->status = 'paid';
            }

            $loan->save();

            // Regista a transação
            Transaction::create([
                'loan_id' => $loan->id,
                'amount' => $valorPago,
            ]);
        });

        return back()->with('success', 'Pagamento de '.number_format($valorPago, 2, ',', ' ').' MT registado com sucesso!');
    }
}
