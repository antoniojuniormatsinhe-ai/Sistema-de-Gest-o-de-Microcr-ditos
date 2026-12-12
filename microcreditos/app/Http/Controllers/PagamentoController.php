<?php

namespace App\Http\Controllers;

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

        $valorPagoCents = Loan::moneyToCents($validated['amount_paid']);

        DB::transaction(function () use ($validated, $valorPagoCents) {

            $loan = Loan::query()
                ->with('client:id,user_id')
                ->whereKey($validated['loan_id'])
                ->lockForUpdate()
                ->firstOrFail();
            $client = $loan->client;

            if (! $client || $client->user_id !== Auth::id()) {
                abort(403, 'Acesso Negado.');
            }

            // Obtém o saldo dinâmico (com juros de mora se estiver em atraso)
            $saldoTotalComMoraCents = $loan->getCurrentBalanceCents();

            if ($saldoTotalComMoraCents <= 0 || $valorPagoCents > $saldoTotalComMoraCents) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'O valor do pagamento não pode exceder o saldo atual do empréstimo.',
                ]);
            }

            // Lê o saldo base guardado na BD (sem o efeito do Accessor)
            $saldoBaseOriginalCents = Loan::moneyToCents($loan->getRawOriginal('balance'));

            // A negative base balance represents payments applied to overdue penalties.
            $novoSaldoBaseCents = $saldoBaseOriginalCents - $valorPagoCents;

            // Recalculate the dynamic balance before deciding whether the loan is settled.
            $loan->balance = Loan::centsToDecimal($novoSaldoBaseCents);
            $loan->status = 'active';
            $loan->status = $loan->getCurrentBalanceCents() <= 0 ? 'paid' : 'active';

            $loan->save();

            // Regista a transação
            Transaction::create([
                'loan_id' => $loan->id,
                'amount' => Loan::centsToDecimal($valorPagoCents),
            ]);
        });

        return back()->with('success', 'Pagamento de '.Loan::formatCents($valorPagoCents, ',', ' ').' MT registado com sucesso!');
    }
}
