<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Client;
use Illuminate\Support\Facades\Auth; // <-- IMPORTANTE: Para identificar o gestor

class LoanController extends Controller
{
    public function create()
    {
        // Vai buscar APENAS os clientes do gestor que está logado (Segurança)
        $clientes = Client::where('user_id', Auth::id())->orderBy('name', 'asc')->get();
        
        // Mantive a tua rota de view 'Emprestimos'
        return view('emprestimos.create', ['clientes' => $clientes]);
    }

    // Método para calcular e guardar o empréstimo
    public function store(Request $request)
    {
        // 1. Validar os dados que o gestor inseriu
        $validatedData = $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'principal'     => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0', // <-- Agora vem do formulário
            'due_date'      => 'required|date|after_or_equal:today',
        ]);

        // 2. A MATEMÁTICA DO MICROCRÉDITO
        $capital = $validatedData['principal'];
        $juros = $validatedData['interest_rate'];
        
        // Exemplo: 10000 + (10000 * (30 / 100)) = 13000
        $valorTotal = $capital + ($capital * ($juros / 100)); 
        
        // 3. Gravar na Base de Dados
        Loan::create([
            'client_id'         => $validatedData['client_id'],
            'principal'         => $capital,
            'interest_rate'     => $juros, // Grava a percentagem escolhida
            'total_amount'      => $valorTotal,
            'balance'           => $valorTotal, // Saldo inicial = Valor total
            'due_date'          => $validatedData['due_date'],
            'status'            => 'active', // Mantive o teu status original
            'last_penalty_date' => null
        ]);

        // 4. Voltar ao Dashboard com mensagem de sucesso
        return redirect()->route('dashboard.index')->with('success', 'Empréstimo registado com sucesso! A dívida foi calculada.');
    }

    // Abre a página de edição
    public function edit(string $id)
    {
        $loan = Loan::with('client')->findOrFail($id);

        // Segurança Extra: Bloqueia se o gestor tentar editar um empréstimo de outro gestor
        if ($loan->client->user_id !== Auth::id()) {
            abort(403, 'Acesso Negado. Este cliente não lhe pertence.');
        }

        return view('emprestimos.edit', ['loan' => $loan]);
    }

    // Grava as alterações na base de dados (A tua lógica genial, agora dinâmica!)
    public function update(Request $request, string $id)
    {
        $request->validate([
            'principal'     => 'required|numeric|min:1',
            'interest_rate' => 'nullable|numeric|min:0', // Caso queiras mudar a taxa ao editar
            'due_date'      => 'required|date',
        ]);

        $loan = Loan::findOrFail($id);
        
        // Segurança Extra
        if ($loan->client->user_id !== Auth::id()) {
            abort(403, 'Acesso Negado. Este cliente não lhe pertence.');
        }
        
        // 1. O Novo Capital e a Taxa
        $novoCapital = $request->principal;
        
        // Se a taxa de juros vier no Request, usa. Senão, mantém a que já estava no banco de dados (ex: 30)
        $taxaJuro = $request->interest_rate ?? $loan->interest_rate ?? 30;
        
        // 2. Recalcula o Total com a percentagem dinâmica
        $novoTotal = $novoCapital + ($novoCapital * ($taxaJuro / 100)); 
        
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
        $loan->interest_rate = $taxaJuro; // Atualiza a taxa de juro
        $loan->total_amount = $novoTotal;
        $loan->balance = $novoSaldo;
        $loan->due_date = $request->due_date;
        $loan->save();

        // Volta para o perfil do cliente
        return redirect()->route('clientes.show', $loan->client_id)->with('success', 'Empréstimo atualizado com sucesso e juros recalculados!');
    }
    
    // Apaga o empréstimo da base de dados
    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);

        // Segurança Extra: Bloqueia se o gestor tentar apagar um empréstimo de outro gestor
        if ($loan->client->user_id !== Auth::id()) {
            abort(403, 'Acesso Negado. Este cliente não lhe pertence.');
        }

        $clientId = $loan->client_id;
        
        // Apaga o empréstimo (os pagamentos vinculados a ele também devem ser apagados automaticamente pela base de dados)
        $loan->delete();

        // Volta para o perfil do cliente
        return redirect()->route('clientes.show', $clientId)->with('success', 'Empréstimo apagado com sucesso do histórico!');
    }
}