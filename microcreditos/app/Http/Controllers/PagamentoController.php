<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function create()
    {
        // Vai buscar apenas os clientes do gestor logado
        $clientes = Client::where('user_id', Auth::id())->orderBy('name', 'asc')->get();

        return view('emprestimos.create', ['clientes' => $clientes]);
    }

    // Método para calcular e guardar o empréstimo
    public function store(Request $request)
    {
        // 1. Validar os dados
        $validatedData = $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'principal'     => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0',
            'due_date'      => 'required|date|after_or_equal:today',
        ]);

        // 2. Cálculo Inicial (Capital + Juros Contratados)
        $capital = $validatedData['principal'];
        $juros = $validatedData['interest_rate'];

        $valorTotal = $capital + ($capital * ($juros / 100));

        // 3. Gravar na Base de Dados
        Loan::create([
            'client_id'         => $validatedData['client_id'],
            'principal'         => $capital,
            'interest_rate'     => $juros,
            'total_amount'      => $valorTotal,
            'balance'           => $valorTotal, // Sem multas na criação
            'due_date'          => $validatedData['due_date'],
            'status'            => 'active',
            'last_penalty_date' => null
        ]);

        return redirect()->route('dashboard.index')->with('success', 'Empréstimo registado com sucesso!');
    }

    // Abre a página de edição
    public function edit(string $id)
    {
        $loan = Loan::with('client')->findOrFail($id);

        if ($loan->client->user_id !== Auth::id()) {
            abort(403, 'Acesso Negado. Este cliente não lhe pertence.');
        }

        return view('emprestimos.edit', ['loan' => $loan]);
    }

    // Grava as alterações e recalcula a dívida de forma precisa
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

        // 1. Definição do Novo Capital e Taxa de Juro
        $novoCapital = $request->principal;
        $taxaJuro = $request->interest_rate ?? $loan->interest_rate ?? 30;

        // 2. Novo Total Projetado (Capital + Juros contratados)
        $novoTotalProjetado = $novoCapital + ($novoCapital * ($taxaJuro / 100));

        // 3. Obter o total real de pagamentos efetuados pelo cliente
        $totalPagamentosEfetuados = method_exists($loan, 'payments')
            ? $loan->payments()->sum('amount')
            : ($loan->total_amount - $loan->balance); // Fallback caso não exista a relação payments()

        if ($totalPagamentosEfetuados < 0) {
            $totalPagamentosEfetuados = 0;
        }

        // 4. Verificação de Atraso e Cálculo da Multa (1% ao dia acumulado sobre o Total Projetado)
        $dataLimite = Carbon::parse($request->due_date)->startOfDay();
        $hoje = Carbon::now()->startOfDay();

        $totalComMulta = $novoTotalProjetado;

        // A multa SÓ é aplicada se HOJE for estritamente posterior à DATA LIMITE
        if ($hoje->greaterThan($dataLimite)) {
            $diasAtraso = $hoje->diffInDays($dataLimite);

            // Fórmula de Juros Compostos de 1% ao dia sobre (Capital + Juros):
            // Total com Multa = (Capital + Juros) * (1 + 0.01) ^ dias
            $totalComMulta = $novoTotalProjetado * pow(1.01, $diasAtraso);
        }

        // 5. Cálculo do Novo Saldo Atual (Total com Multas - Pagamentos Já Feitos)
        $novoSaldo = $totalComMulta - $totalPagamentosEfetuados;

        if ($novoSaldo < 0) {
            $novoSaldo = 0;
        }

        // 6. Atualização do Modelo no Banco de Dados
        $loan->principal = $novoCapital;
        $loan->interest_rate = $taxaJuro;
        $loan->total_amount = $novoTotalProjetado; // Mantém o valor base limpo contratado
        $loan->balance = $novoSaldo;               // Atualiza com o valor real recalculado
        $loan->due_date = $request->due_date;

        if ($hoje->lessThanOrEqualTo($dataLimite)) {
            $loan->last_penalty_date = null;
        }

        $loan->save();

        return redirect()->route('clientes.show', $loan->client_id)->with('success', 'Empréstimo atualizado e saldos recalculados com sucesso!');
    }

    // Apaga o empréstimo da base de dados
    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->client->user_id !== Auth::id()) {
            abort(403, 'Acesso Negado. Este cliente não lhe pertence.');
        }

        $clientId = $loan->client_id;
        $loan->delete();

        return redirect()->route('clientes.show', $clientId)->with('success', 'Empréstimo apagado com sucesso!');
    }
}
