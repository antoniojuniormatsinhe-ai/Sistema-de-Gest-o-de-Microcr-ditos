<?php

namespace App\Http\Controllers;

// Importações (A forma limpa e profissional)
use App\Models\Client;
use App\Models\Loan;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 0. Descobrir quem está logado e puxar APENAS os IDs dos clientes dessa pessoa
        $userId = Auth::id();
        $meusClientesIds = Client::query()->where('user_id', $userId)->pluck('id');

        /// ====================================================================
        // 1. SISTEMA AUTOMÁTICO DE MULTAS (1% ao dia sobre o saldo devedor)
        // ====================================================================
        $hoje = Carbon::now()->startOfDay();

        // Procura empréstimos em atraso MAS APENAS dos clientes deste utilizador
        $emprestimosEmAtraso = Loan::query()->whereIn('client_id', $meusClientesIds)
            ->where('balance', '>', 0)
            ->whereDate('due_date', '<', $hoje)
            ->get();

        foreach ($emprestimosEmAtraso as $loan) {
            // Se last_penalty_date for nula, usamos a data de vencimento como ponto de partida
            $dataInicio = $loan->last_penalty_date 
                ? Carbon::parse($loan->last_penalty_date)->startOfDay() 
                : Carbon::parse($loan->due_date)->startOfDay();

            $diasDeAtraso = $dataInicio->diffInDays($hoje);

            if ($diasDeAtraso > 0) {
                for ($i = 0; $i < $diasDeAtraso; $i++) {
                    // Aplica 1% sobre o saldo ATUAL (Juro Composto)
                    $multa = $loan->balance * 0.01; 
                    
                    $loan->balance += $multa;
                    $loan->total_amount += $multa; 
                }
                
                // Atualiza a data da última multa para hoje
                $loan->last_penalty_date = $hoje;
                $loan->save();
            }
        }
        // ====================================================================

        // 2. Capturar o termo de pesquisa enviado pela navbar
        $search = $request->input('search');

        // 3. Criar a query base (PROTEGIDA E COM query() PARA O VS CODE)
        $query = Client::query()->where('user_id', $userId)->with('loans');

        // 4. Se o gestor pesquisou algo, filtrar por Nome, BI ou Telemóvel
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('bi_number', 'like', "%{$search}%")
                  ->orWhere('cell_number', 'like', "%{$search}%");
            });
        }

        // 5. Paginar os resultados
        $clientes = $query->paginate(10)->withQueryString();

        // ---------------------------------------------------------
        // MATEMÁTICA PARA OS RELATÓRIOS DO DASHBOARD (CORRIGIDA)
        // ---------------------------------------------------------
        $meusEmprestimos = Loan::query()->whereIn('client_id', $meusClientesIds);

        $totalClientes = Client::query()->where('user_id', $userId)->count();
        
        // Puxamos a coleção de empréstimos para somar em memória (garante sincronização com as multas)
        $emprestimosColecao = (clone $meusEmprestimos)->get();
        
        // A. O que saiu da empresa (Soma do Capital Inicial de todos os empréstimos)
        // Nota: Garante que o nome da coluna é 'principal'. Se for 'capital' na base de dados, altera aqui.
        $capitalNaRua = $emprestimosColecao->sum('principal');
        
        // B. O Retorno Total Esperado (Capital + Juros + Multas já aplicadas)
        $totalRetornoEsperado = $emprestimosColecao->sum('total_amount');
        
        // C. PROJEÇÃO DE LUCRO REAL (Total que vai voltar - Total que saiu)
        $lucroEsperado = $totalRetornoEsperado - $capitalNaRua;
        
        // D. SALDO A RECEBER (Apenas o que falta os clientes pagarem hoje)
        $saldoAReceber = $emprestimosColecao->where('balance', '>', 0)->sum('balance');
        
        // E. TOTAL CONTRATADO (Reflete o valor global com juros acordados)
        $totalGeralAPagar = $totalRetornoEsperado; 

        // --- NOVOS KPIs (OS 4 CARTÕES ADICIONAIS) ---
        
        // 1. Total Recebido (Soma de todas as transações feitas pelos teus clientes)
        $totalRecebido = Transaction::query()->whereHas('loan', function($q) use ($meusClientesIds) {
            $q->whereIn('client_id', $meusClientesIds);
        })->sum('amount');

        // 2. Capital em Atraso (Vencido e ainda com saldo a pagar)
        $capitalEmAtraso = $emprestimosColecao->filter(function($loan) use ($hoje) {
            return $loan->balance > 0 && Carbon::parse($loan->due_date)->startOfDay()->lt($hoje);
        })->sum('balance');

        // 3. Empréstimos Ativos (Quantos contratos estão em andamento)
        $emprestimosAtivos = $emprestimosColecao->where('balance', '>', 0)->count();

        // Envia tudo para o ecrã (Dashboard.index)
        return view('Dashboard.index', [
            'clientes'          => $clientes,
            'totalClientes'     => $totalClientes,
            'capitalNaRua'      => $capitalNaRua,
            'saldoAReceber'     => $saldoAReceber,
            'lucroEsperado'     => $lucroEsperado,
            'totalRecebido'     => $totalRecebido,
            'capitalEmAtraso'   => $capitalEmAtraso,
            'emprestimosAtivos' => $emprestimosAtivos,
            'totalGeralAPagar'  => $totalGeralAPagar
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}