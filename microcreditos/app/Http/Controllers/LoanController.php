<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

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
            'principal'     => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0',
            'due_date'      => 'required|date|after_or_equal:today',
        ]);

        $cliente = Client::whereKey($validatedData['client_id'])
            ->where('user_id', Auth::id())
            ->first();

        if (!$cliente) {
            abort(403, 'Acesso Negado.');
        }

        $capital = (float) $validatedData['principal'];
        $juros = (float) $validatedData['interest_rate'];

        $valorTotal = $capital + ($capital * ($juros / 100));

        Loan::create([
            'client_id'         => $validatedData['client_id'],
            'principal'         => $capital,
            'interest_rate'     => $juros,
            'total_amount'      => $valorTotal,
            'balance'           => $valorTotal,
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
        $request->validate([
            'principal'     => 'required|numeric|min:1',
            'interest_rate' => 'nullable|numeric|min:0',
            'due_date'      => 'required|date',
        ]);

        $loan = Loan::findOrFail($id);

        if ($loan->client->user_id !== Auth::id()) {
            abort(403, 'Acesso Negado. Este cliente não lhe pertence.');
        }

        $novoCapital = (float) $request->principal;
        $taxaJuro = (float) ($request->interest_rate ?? $loan->interest_rate ?? 30);

        $novoTotal = $novoCapital + ($novoCapital * ($taxaJuro / 100));

        $somaTransacoes = (float) $loan->transactions()->sum('amount');

        // Se houver transações registadas usa a soma; caso contrário, calcula a diferença do saldo base
        if ($somaTransacoes > 0) {
            $totalPagamentos = $somaTransacoes;
        } else {
            $totalPagamentos = (float) $loan->total_amount - (float) $loan->getRawOriginal('balance');
        }

        if ($totalPagamentos < 0) {
            $totalPagamentos = 0.0;
        }

        $novoSaldoBase = $novoTotal - $totalPagamentos;

        if ($novoSaldoBase < 0) {
            $novoSaldoBase = 0.0;
        }

        $loan->principal = $novoCapital;
        $loan->interest_rate = $taxaJuro;
        $loan->total_amount = $novoTotal;
        $loan->balance = $novoSaldoBase;
        $loan->due_date = $request->due_date;
        $loan->save();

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
