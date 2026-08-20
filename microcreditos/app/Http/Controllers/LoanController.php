<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Client;

class LoanController extends Controller
{
    public function create()
    {
        // Vai buscar todos os clientes para preencher o campo "select" do formulário
        $clientes = Client::query()->orderBy('name', 'asc')->get();
        return view('emprestimos.create', ['clientes' => $clientes]);
    }

    // Método para calcular e guardar o empréstimo
    public function store(Request $request)
    {
        // 1. Validar os dados que o gestor inseriu
        $validatedData = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'principal' => 'required|numeric|min:1',
            'due_date' => 'required|date',
        ]);

        // 2. A MATEMÁTICA DO MICROCRÉDITO
        $taxaJuro = 0.30; // 30% de juros (podes alterar este valor)
        
        $capital = $validatedData['principal'];
        $valorTotal = $capital + ($capital * $taxaJuro); // Capital + Juros
        
        // 3. Gravar na Base de Dados
        Loan::create([
            'client_id' => $validatedData['client_id'],
            'principal' => $capital,
            'total_amount' => $valorTotal,
            'balance' => $valorTotal, // O saldo devedor inicial é igual ao valor total
            'due_date' => $validatedData['due_date'],
            'status' => 'active'
        ]);


        return redirect()->route('dashboard.index')->with('success', 'Empréstimo registado com sucesso! Juros aplicados.');
    }

    public function edit(string $id)
    {
        $loan = \App\Models\Loan::with('client')->findOrFail($id);
        return view('emprestimos.edit', ['loan' => $loan]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'principal' => 'required|numeric|min:1',
            'due_date' => 'required|date',
        ]);

        $loan = \App\Models\Loan::findOrFail($id);
 
        $novoCapital = $request->principal;
        
        // 2. Recalcula o Total com os 30% de juros que definimos anteriormente
        $novoTotal = $novoCapital * 1.30; 
        
        // 3. Descobrir quanto o cliente já pagou até agora
        // (Valor Pago = Total Antigo - Saldo Antigo)
        $valorJaPago = $loan->total_amount - $loan->balance;
        
        // 4. O Novo Saldo a Pagar
        $novoSaldo = $novoTotal - $valorJaPago;
        
        // Prevenir que o saldo fique negativo (caso o novo capital seja menor que o que ele já pagou)
        if($novoSaldo < 0) {
            $novoSaldo = 0;
        }

        // Atualizar os dados
        $loan->principal = $novoCapital;
        $loan->total_amount = $novoTotal;
        $loan->balance = $novoSaldo;
        $loan->due_date = $request->due_date;
        $loan->save();

        // Volta para o perfil do cliente
        return redirect()->route('clientes.show', $loan->client_id)->with('success', 'Empréstimo atualizado com sucesso e juros recalculados!');
    }
}
