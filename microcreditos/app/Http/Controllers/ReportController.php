<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Auth; // <-- Adiciona esta linha
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse; // <-- Adiciona esta linha

class ReportController extends Controller
{
    public function geral()
    {
        $userId = Auth::id();

        // Puxa apenas os clientes do gestor logado, com os respetivos empréstimos
        $clientes = Client::where('user_id', $userId)
            ->with(['loans' => function($query) {
                $query->orderBy('created_at', 'desc');
            }])
            ->get();

        return view('reports.geral', compact('clientes'));
    }

    public function pdf()
    {
        $clientes = Client::where('user_id', Auth::id())
            ->with(['loans.transactions'])
            ->get();

        $pdf = Pdf::loadView('reports.pdf', [
            'clientes' => $clientes,
            'emitidoEm' => now(),
        ]);

        return $pdf->download('extrato-geral-' . now()->format('Y-m-d') . '.pdf');
    }

    public function csv(): StreamedResponse
    {
        $clientes = Client::where('user_id', Auth::id())
            ->with(['loans'])
            ->get();

        $filename = 'extrato-geral-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($clientes) {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($output, ['Cliente', 'BI', 'Contacto', 'Empréstimo', 'Capital', 'Total', 'Saldo', 'Vencimento', 'Estado']);

            foreach ($clientes as $cliente) {
                foreach ($cliente->loans as $loan) {
                    fputcsv($output, [
                        $cliente->name,
                        $cliente->bi_number,
                        $cliente->cell_number,
                        $loan->id,
                        $loan->principal,
                        $loan->total_amount,
                        $loan->balance,
                        $loan->due_date,
                        $loan->status,
                    ]);
                }
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function history()
    {
        $transactions = Transaction::query()
            ->whereHas('loan.client', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['loan.client'])
            ->orderByDesc('created_at')
            ->paginate(25);

        return view('reports.history', ['transactions' => $transactions]);
    }

    public function receipt(int $transactionId)
    {
        $transaction = Transaction::query()
            ->whereKey($transactionId)
            ->whereHas('loan.client', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['loan.client'])
            ->firstOrFail();

        return Pdf::loadView('reports.receipt', [
            'transaction' => $transaction,
            'emitidoEm' => now(),
        ])->download('recibo-pagamento-' . $transaction->id . '.pdf');
    }
}