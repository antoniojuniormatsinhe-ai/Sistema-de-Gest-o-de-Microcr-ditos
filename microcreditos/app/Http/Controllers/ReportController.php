<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Loan;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function geral()
    {
        $userId = Auth::id();

        // Puxa apenas os clientes do gestor logado, com os respetivos empréstimos
        $clientes = Client::where('user_id', $userId)
            ->with(['loans' => function ($query) {
                $query->select(['id', 'client_id', 'principal', 'total_amount', 'balance', 'due_date', 'status'])
                    ->orderBy('created_at', 'desc');
            }])
            ->get();

        return view('reports.geral', compact('clientes'));
    }

    public function pdf()
    {
        $clientes = Client::where('user_id', Auth::id())
            ->with(['loans:id,client_id,principal,total_amount,balance,due_date,status'])
            ->get();

        $pdf = Pdf::loadView('reports.pdf', [
            'clientes' => $clientes,
            'emitidoEm' => now(),
        ]);

        return $pdf->download('extrato-geral-'.now()->format('Y-m-d').'.pdf');
    }

    public function csv(): StreamedResponse
    {
        $filename = 'extrato-geral-'.now()->format('Y-m-d').'.csv';
        $userId = Auth::id();

        return response()->streamDownload(function () use ($userId) {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($output, ['Cliente', 'BI', 'Contacto', 'Empréstimo', 'Capital', 'Total', 'Saldo', 'Vencimento', 'Estado']);

            Loan::query()
                ->whereHas('client', fn ($query) => $query->where('user_id', $userId))
                ->with('client:id,name,bi_number,cell_number')
                ->select(['id', 'client_id', 'principal', 'total_amount', 'balance', 'due_date', 'status'])
                ->chunkById(500, function ($loans) use ($output) {
                    foreach ($loans as $loan) {
                        $cliente = $loan->client;
                        if (! $cliente) {
                            continue;
                        }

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
                });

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
        ])->download('recibo-pagamento-'.$transaction->id.'.pdf');
    }
}
