<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Loan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PagamentoController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_id' => ['required', 'integer', 'exists:loans,id'],
            'amount_paid' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
        ]);

        $valorPago = round((float) $validated['amount_paid'], 2);

        DB::transaction(function () use ($validated, $valorPago) {

            $loan = Loan::query()
                ->whereKey($validated['loan_id'])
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

            if ($saldoTotalComMora <= 0 || $valorPago > $saldoTotalComMora) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'O valor do pagamento não pode exceder o saldo atual do empréstimo.',
                ]);
            }

            // Lê o saldo base guardado na BD (sem o efeito do Accessor)
            $saldoBaseOriginal = (float) $loan->getRawOriginal('balance');

            // A negative base balance represents payments applied to overdue penalties.
            $novoSaldoBase = round($saldoBaseOriginal - $valorPago, 2);

            // Recalculate the dynamic balance before deciding whether the loan is settled.
            $loan->balance = $novoSaldoBase;
            $loan->status = $loan->balance <= 0 ? 'paid' : 'active';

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
