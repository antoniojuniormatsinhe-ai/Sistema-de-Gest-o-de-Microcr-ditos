<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'amount_paid' => 'required|numeric|min:1',
        ]);

        $loan = Loan::query()->where('client_id', $request->client_id)
                    ->where('balance', '>', 0)
                    ->first();

        if ($loan) {
            // 1. Atualizar o saldo devedor
            $loan->balance = $loan->balance - $request->amount_paid;
            
            if ($loan->balance < 0) {
                $loan->balance = 0;
            }
            
            $loan->save();

            // 2. Registar o histórico detalhado do pagamento
            \App\Models\Transaction::create([
                'loan_id' => $loan->id,
                'amount' => $request->amount_paid,
            ]);

            return redirect()->route('dashboard.index')->with('success', 'Pagamento de ' . number_format($request->amount_paid, 2, ',', ' ') . ' MT registado com sucesso!');
        }

        return redirect()->back()->withErrors(['Nenhuma dívida ativa encontrada.']);
    }
    //codigo fonte.com
}