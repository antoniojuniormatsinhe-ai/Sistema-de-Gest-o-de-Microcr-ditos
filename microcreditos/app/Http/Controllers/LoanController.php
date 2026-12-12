<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function create()
    {
        $clientes = Client::where('user_id', Auth::id())->orderBy('name', 'asc')->get();
        return view('emprestimos.create', ['clientes' => $clientes]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'client_id'     => ['required', 'integer', 'exists:clients,id'],
            'principal'     => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:99999999.99'],
            'interest_rate' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999.99'],
            'due_date'      => 'required|date|after_or_equal:today',
        ]);

        $cliente = Client::whereKey($validatedData['client_id'])
            ->where('user_id', Auth::id())
            ->first();

        if (!$cliente) {
            abort(403, 'Acesso Negado.');
        }

        $capitalCents = Loan::moneyToCents($validatedData['principal']);
        $jurosCents = Loan::moneyToCents($validatedData['interest_rate']);
        $valorTotalCents = Loan::calculateTotalCents($capitalCents, $jurosCents);

        if ($valorTotalCents > 9999999999) {
            throw ValidationException::withMessages([
                'principal' => 'O valor total do empréstimo excede o limite suportado pela base de dados.',
            ]);
        }

        Loan::create([
            'client_id'         => $validatedData['client_id'],
            'principal'         => Loan::centsToDecimal($capitalCents),
            'interest_rate'     => Loan::centsToDecimal($jurosCents),
            'total_amount'      => Loan::centsToDecimal($valorTotalCents),
            'balance'           => Loan::centsToDecimal($valorTotalCents),
            'due_date'          => $validatedData['due_date'],
            'status'            => 'active',
            'last_penalty_date' => null
        ]);

        return redirect()->route('dashboard.index')->with('success', 'Empréstimo registado com sucesso! A dívida foi calculada.');
    }

    public function edit(string $id)
    {
        $loan = Loan::with('client')->findOrFail($id);

        if ($loan->client->user_id !== Auth::id()) {
            abort(403, 'Acesso Negado. Este cliente não lhe pertence.');
        }

        return view('emprestimos.edit', ['loan' => $loan]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'principal'     => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:99999999.99'],
            'interest_rate' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:999.99'],
            'due_date'      => ['required', 'date'],
        ]);

        $loan = DB::transaction(function () use ($validated, $id) {
            $loan = Loan::query()->whereKey($id)->lockForUpdate()->firstOrFail();

            if ($loan->client->user_id !== Auth::id()) {
                abort(403, 'Acesso Negado. Este cliente não lhe pertence.');
            }

            $novoCapitalCents = Loan::moneyToCents($validated['principal']);
            $taxaJuroCents = Loan::moneyToCents($validated['interest_rate'] ?? $loan->interest_rate ?? 30);
            $novoTotalCents = Loan::calculateTotalCents($novoCapitalCents, $taxaJuroCents);

            if ($novoTotalCents > 9999999999) {
                throw ValidationException::withMessages([
                    'principal' => 'O valor total do empréstimo excede o limite suportado pela base de dados.',
                ]);
            }

            $somaTransacoesCents = 0;
            foreach ($loan->transactions()->select('amount')->cursor() as $transaction) {
                $somaTransacoesCents += Loan::moneyToCents($transaction->amount);
            }

            // Older loans may not have transaction rows, so use their stored balance as a fallback.
            $totalPagamentosCents = $somaTransacoesCents > 0
                ? $somaTransacoesCents
                : Loan::moneyToCents($loan->total_amount) - Loan::moneyToCents($loan->getRawOriginal('balance'));
            $novoSaldoBaseCents = $novoTotalCents - max(0, $totalPagamentosCents);

            $loan->principal = Loan::centsToDecimal($novoCapitalCents);
            $loan->interest_rate = Loan::centsToDecimal($taxaJuroCents);
            $loan->total_amount = Loan::centsToDecimal($novoTotalCents);
            $loan->balance = Loan::centsToDecimal($novoSaldoBaseCents);
            $loan->due_date = $validated['due_date'];
            $loan->status = 'active';
            $loan->status = $loan->getCurrentBalanceCents() <= 0 ? 'paid' : 'active';
            $loan->save();

            return $loan;
        });

        return redirect()->route('clientes.show', $loan->client_id)->with('success', 'Empréstimo atualizado com sucesso e juros recalculados!');
    }

    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->client->user_id !== Auth::id()) {
            abort(403, 'Acesso Negado. Este cliente não lhe pertence.');
        }

        $clientId = $loan->client_id;
        $loan->delete();

        return redirect()->route('clientes.show', $clientId)->with('success', 'Empréstimo apagado com sucesso do histórico!');
    }
}
