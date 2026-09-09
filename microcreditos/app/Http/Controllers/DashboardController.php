<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Loan;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 0. Utilizador autenticado
        $userId = Auth::id();
        $meusClientesIds = Client::query()->where('user_id', $userId)->pluck('id');

        // ====================================================================
        // 1. SISTEMA AUTOMÁTICO DE MULTAS (1% ao dia sobre o saldo devedor)
        // ====================================================================
        $hoje = Carbon::now()->startOfDay();

        $emprestimosEmAtraso = Loan::query()->whereIn('client_id', $meusClientesIds)
            ->where('balance', '>', 0)
            ->whereDate('due_date', '<', $hoje)
            ->get();

        foreach ($emprestimosEmAtraso as $loan) {
            $dataInicio = $loan->last_penalty_date
                ? Carbon::parse($loan->last_penalty_date)->startOfDay()
                : Carbon::parse($loan->due_date)->startOfDay();

            $diasDeAtraso = $dataInicio->diffInDays($hoje);

            if ($diasDeAtraso > 0) {
                for ($i = 0; $i < $diasDeAtraso; $i++) {
                    $multa = $loan->balance * 0.01;
                    $loan->balance += $multa;
                    $loan->total_amount += $multa;
                }

                $loan->last_penalty_date = $hoje;
                $loan->save();
            }
        }

        // 2. Capturar Filtros
        $search = $request->input('search');
        $mes    = $request->input('mes');
        $ano    = $request->input('ano');

        // 3. Query da Tabela de Clientes (Filtrada por Pesquisa, Mês e Ano)
        $query = Client::query()->where('user_id', $userId)->with('loans');

        // Filtra clientes que contraíram empréstimos no período selecionado
        if ((!empty($ano) && $ano !== 'todos') || (!empty($mes) && $mes !== 'todos')) {
            $query->whereHas('loans', function($q) use ($mes, $ano) {
                if (!empty($ano) && $ano !== 'todos') {
                    $q->whereYear('created_at', $ano);
                }
                if (!empty($mes) && $mes !== 'todos') {
                    $q->whereMonth('created_at', $mes);
                }
            });
        }

        // Aplica o filtro de busca por Nome, BI ou Telemóvel
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('bi_number', 'like', "%{$search}%")
                  ->orWhere('cell_number', 'like', "%{$search}%");
            });
        }

        $clientes = $query->paginate(10)->withQueryString();

        // 4. Query dos Empréstimos Filtrada para os KPIs
        $meusEmprestimosQuery = Loan::query()->whereIn('client_id', $meusClientesIds);

        if (!empty($ano) && $ano !== 'todos') {
            $meusEmprestimosQuery->whereYear('created_at', $ano);
        }

        if (!empty($mes) && $mes !== 'todos') {
            $meusEmprestimosQuery->whereMonth('created_at', $mes);
        }

        $emprestimosColecao = $meusEmprestimosQuery->get();
        $totalClientes      = Client::query()->where('user_id', $userId)->count();

        // Métricas financeiras
        $capitalNaRua         = $emprestimosColecao->sum('principal');
        $totalRetornoEsperado = $emprestimosColecao->sum('total_amount');
        $lucroEsperado        = $totalRetornoEsperado - $capitalNaRua;
        $saldoAReceber        = $emprestimosColecao->where('balance', '>', 0)->sum('balance');
        $totalGeralAPagar     = $totalRetornoEsperado;

        // 5. Transações e Total Recebido
        $transactionsQuery = Transaction::query()->whereHas('loan', function($q) use ($meusClientesIds) {
            $q->whereIn('client_id', $meusClientesIds);
        });

        if (!empty($ano) && $ano !== 'todos') {
            $transactionsQuery->whereYear('created_at', $ano);
        }
        if (!empty($mes) && $mes !== 'todos') {
            $transactionsQuery->whereMonth('created_at', $mes);
        }

        $totalRecebido = $transactionsQuery->sum('amount');

        // 6. Contratos e Indicadores do Gráfico
        $capitalEmAtraso = $emprestimosColecao->filter(function($loan) use ($hoje) {
            return $loan->balance > 0 && Carbon::parse($loan->due_date)->startOfDay()->lt($hoje);
        })->sum('balance');

        $emprestimosAtivos = $emprestimosColecao->where('balance', '>', 0)->count();

        $contratosEmAtraso = $emprestimosColecao->filter(function($loan) use ($hoje) {
            return $loan->balance > 0 && Carbon::parse($loan->due_date)->startOfDay()->lt($hoje);
        })->count();

        $contratosEmDia = $emprestimosColecao->count() - $contratosEmAtraso;

        return view('Dashboard.index', [
            'clientes'          => $clientes,
            'totalClientes'     => $totalClientes,
            'capitalNaRua'      => $capitalNaRua,
            'saldoAReceber'     => $saldoAReceber,
            'lucroEsperado'     => $lucroEsperado,
            'totalRecebido'     => $totalRecebido,
            'capitalEmAtraso'   => $capitalEmAtraso,
            'emprestimosAtivos' => $emprestimosAtivos,
            'totalGeralAPagar'  => $totalGeralAPagar,
            'contratosEmDia'    => $contratosEmDia,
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
