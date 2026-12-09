<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Loan;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'mes' => ['nullable', Rule::in(array_merge(['todos'], range(1, 12)))],
            'ano' => ['nullable', Rule::in(array_merge(['todos'], range(1900, 2200)))],
        ]);

        $userId = Auth::id();
        $search = trim((string) $request->input('search', ''));
        $mes = $request->input('mes');
        $ano = $request->input('ano');

        $applyPeriod = static function ($query, string $table) use ($mes, $ano): void {
            $hasYear = is_numeric($ano);
            $hasMonth = is_numeric($mes);

            if ($hasYear && $hasMonth) {
                $start = Carbon::createFromDate((int) $ano, (int) $mes, 1)->startOfMonth();
                $query->whereBetween("{$table}.created_at", [$start, $start->copy()->endOfMonth()]);
            } elseif ($hasYear) {
                $start = Carbon::createFromDate((int) $ano, 1, 1)->startOfYear();
                $query->whereBetween("{$table}.created_at", [$start, $start->copy()->endOfYear()]);
            } elseif ($hasMonth) {
                $query->whereMonth("{$table}.created_at", (int) $mes);
            }
        };

        $query = Client::query()->where('user_id', $userId)->with('loans');

        if (is_numeric($ano) || is_numeric($mes)) {
            $query->whereHas('loans', fn ($loanQuery) => $applyPeriod($loanQuery, 'loans'));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('bi_number', 'like', "%{$search}%")
                    ->orWhere('cell_number', 'like', "%{$search}%");
            });
        }

        $clientes = $query->paginate(10)->withQueryString();

        $totalClientes = Client::query()->where('user_id', $userId)->count();
        $hoje = Carbon::now()->startOfDay();

        $emprestimosQuery = Loan::query()
            ->whereHas('client', fn ($clientQuery) => $clientQuery->where('user_id', $userId));
        $applyPeriod($emprestimosQuery, 'loans');

        $capitalNaRua = 0.0;
        $totalGeralAPagar = 0.0;
        $saldoAReceber = 0.0;
        $capitalEmAtraso = 0.0;
        $emprestimosAtivos = 0;
        $contratosEmAtraso = 0;
        $totalEmprestimos = 0;

        foreach ($emprestimosQuery
            ->select(['id', 'client_id', 'principal', 'total_amount', 'balance', 'due_date'])
            ->cursor() as $loan) {
            $totalEmprestimos++;
            $capitalNaRua += (float) $loan->principal;
            $totalGeralAPagar += (float) $loan->total_amount;

            $balance = (float) $loan->balance;
            $dueDate = Carbon::parse($loan->getRawOriginal('due_date'))->startOfDay();
            $isOverdue = $balance > 0 && $dueDate->lt($hoje);

            $saldoAReceber += $balance;
            if ($balance > 0) {
                $emprestimosAtivos++;
            }
            if ($isOverdue) {
                $contratosEmAtraso++;
                $capitalEmAtraso += $balance;
            }
        }

        $lucroEsperado = $totalGeralAPagar - $capitalNaRua;
        $contratosEmDia = $totalEmprestimos - $contratosEmAtraso;

        $transactionsQuery = Transaction::query()
            ->whereHas('loan.client', fn ($clientQuery) => $clientQuery->where('user_id', $userId));
        $applyPeriod($transactionsQuery, 'transactions');
        $totalRecebido = $transactionsQuery->sum('amount');

        return view('Dashboard.index', [
            'clientes' => $clientes,
            'totalClientes' => $totalClientes,
            'capitalNaRua' => $capitalNaRua,
            'saldoAReceber' => $saldoAReceber,
            'lucroEsperado' => $lucroEsperado,
            'totalRecebido' => $totalRecebido,
            'capitalEmAtraso' => $capitalEmAtraso,
            'emprestimosAtivos' => $emprestimosAtivos,
            'totalGeralAPagar' => $totalGeralAPagar,
            'contratosEmDia' => $contratosEmDia,
            'contratosEmAtraso' => $contratosEmAtraso,
        ]);
    }

    public function create() {}

    public function store(Request $request) {}

    public function show(string $id) {}

    public function edit(string $id) {}

    public function update(Request $request, string $id) {}

    public function destroy(string $id) {}
}
