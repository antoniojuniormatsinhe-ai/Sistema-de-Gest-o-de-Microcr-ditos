@extends('layouts.app')

@section('title', 'Gestão Microcrédito - Dashboard')

@section('content')
<style>
@media print {
  
    html, body {
        height: auto !important;
        overflow: visible !important;
    }

    /* Restantes regras que já tinhas */
    nav, header, footer, button, .no-print {
        display: none !important;
    }
    
    body, main {
        background-color: #ffffff !important;
        color: #000000 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    tr {
        page-break-inside: avoid;
    }
}
</style>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Cabeçalho com o Botão de Impressão -->
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Visão Geral</h1>
            <p class="text-sm text-slate-500 mt-1">Resumo financeiro atualizado a {{ date('d/m/Y') }}</p>
        </div>
        <div class="flex items-center gap-3">
    <!-- Botão de Imprimir -->
    <a href="{{ route('relatorio.geral') }}" target="_blank" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-xl shadow-sm hover:shadow transition-all text-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
        </svg>
        Imprimir Extrato
    </a>
    <!-- Botão para o Perfil do Administrador -->
<a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 focus:bg-gray-200 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
    ⚙️ Meu Perfil
</a>
</div>
    </div>

    <!-- Alertas Dinâmicos -->
    @if (session('success'))
        <div id="alert-box" class="alert-dismissible mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg shadow-sm flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 font-bold text-lg">&times;</button>
        </div>
    @endif

    <!-- KPIS / CARTÕES FINANCEIROS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

        <!-- 1. Total Clientes -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="p-3 rounded-full bg-blue-50 text-blue-600 mr-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Clientes</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalClientes ?? 0 }}</p>
            </div>
        </div>

        <!-- 2. Capital Investido -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="p-3 rounded-full bg-amber-50 text-amber-500 mr-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Investido</p>
                <p class="text-xl font-bold text-slate-900">{{ isset($capitalNaRua) ? number_format($capitalNaRua, 2, ',', ' ') : '0,00' }} <span class="text-xs text-slate-400 font-normal">MT</span></p>
            </div>
        </div>

        <!-- 3. Projeção de Lucro -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="p-3 rounded-full bg-indigo-50 text-indigo-600 mr-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Projeção de Lucro esperado</p>
                <p class="text-xl font-bold text-slate-900">{{ isset($lucroEsperado) ? number_format($lucroEsperado, 2, ',', ' ') : '0,00' }} <span class="text-xs text-slate-400 font-normal">MT</span></p>
            </div>
        </div>

        <!-- 4. Saldo a Receber e para o bem-->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="p-3 rounded-full bg-emerald-50 text-emerald-600 mr-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Por Receber</p>
                <p class="text-xl font-bold text-slate-900">{{ isset($saldoAReceber) ? number_format($saldoAReceber, 2, ',', ' ') : '0,00' }} <span class="text-xs text-slate-400 font-normal">MT</span></p>
            </div>
        </div>

        <!-- 5. Total Recebido -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="p-3 rounded-full bg-teal-50 text-teal-600 mr-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Recebido</p>
                <p class="text-xl font-bold text-slate-900">{{ isset($totalRecebido) ? number_format($totalRecebido, 2, ',', ' ') : '0,00' }} <span class="text-xs text-slate-400 font-normal">MT</span></p>
            </div>
        </div>

        <!-- 6. Em Atraso -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="p-3 rounded-full bg-rose-50 text-rose-600 mr-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Em Atraso</p>
                <p class="text-xl font-bold text-rose-600">{{ isset($capitalEmAtraso) ? number_format($capitalEmAtraso, 2, ',', ' ') : '0,00' }} <span class="text-xs text-slate-400 font-normal">MT</span></p>
            </div>
        </div>

        <!-- 7. Empréstimos Ativos -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="p-3 rounded-full bg-cyan-50 text-cyan-600 mr-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Empréstimos Ativos</p>
                <p class="text-2xl font-bold text-slate-900">{{ $emprestimosAtivos ?? 0 }}</p>
            </div>
        </div>

        <!-- 8. Total Contratado -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="p-3 rounded-full bg-purple-50 text-purple-600 mr-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Contratado</p>
                <p class="text-xl font-bold text-slate-900">{{ isset($totalGeralAPagar) ? number_format($totalGeralAPagar, 2, ',', ' ') : '0,00' }} <span class="text-xs text-slate-400 font-normal">MT</span></p>
            </div>
        </div>

    </div>

    <!-- TABELA DE CLIENTES -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">
        <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center">
            <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Diretório de Clientes
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Cliente</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado Geral</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Dívida Total</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Ações e Gestão</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">

                    @forelse ($clientes as $cliente)
                        @php
                            $saldoTotal = $cliente->loans->sum('balance');
                            $temAtraso = $cliente->loans->contains(function ($loan) {
                                return $loan->balance > 0 && \Carbon\Carbon::parse($loan->due_date)->startOfDay()->isPast();
                            });
                        @endphp

                        <tr class="hover:bg-slate-50 transition-colors duration-150">

                            <!-- Cliente -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-9 w-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold uppercase text-sm shadow-inner">
                                        {{ substr($cliente->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-slate-900">{{ $cliente->name }}</div>
                                        <div class="text-xs text-slate-500 font-medium">{{ $cliente->cell_number }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Estado -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($saldoTotal > 0)
                                    @if ($temAtraso)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-rose-100 text-rose-700 border border-rose-200 animate-pulse">
                                            Atrasado (+1%/dia)
                                        </span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-amber-100 text-amber-700 border border-amber-200">
                                            Dívida Ativa
                                        </span>
                                    @endif
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200">
                                        Limpo
                                    </span>
                                @endif
                            </td>

                            <!-- Saldo Devedor -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $saldoTotal > 0 ? 'text-slate-900' : 'text-slate-400' }}">
                                {{ $saldoTotal > 0 ? number_format($saldoTotal, 2, ',', ' ') . ' MT' : '--' }}
                            </td>

                            <!-- Botões de Ação -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end items-center gap-2">
                                    
                                    <a href="{{ route('clientes.show', $cliente->id) }}" class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white px-3 py-1.5 rounded-md text-sm font-semibold transition-colors border border-emerald-200 hover:border-emerald-600 shadow-sm">
                                        <span>Empréstimos</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>

                                    <a href="{{ route('clientes.print', $cliente->id) }}" target="_blank" class="text-slate-500 hover:text-slate-800 hover:bg-slate-100 p-2 rounded-md transition-colors" title="Imprimir Relatório">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                    </a>
                                    
                                    <a href="{{ route('clientes.edit', $cliente->id) }}" class="text-slate-500 hover:text-amber-600 hover:bg-amber-50 p-2 rounded-md transition-colors" title="Editar Cliente">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    
                                    <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="inline" onsubmit="return confirm('ATENÇÃO: Tem a certeza que deseja excluir o cliente {{ $cliente->name }}? Esta ação apagará todo o histórico.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-500 hover:text-rose-600 hover:bg-rose-50 p-2 rounded-md transition-colors" title="Excluir Cliente">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-semibold text-slate-900">Sem clientes</h3>
                                <p class="mt-1 text-sm text-slate-500">Nenhum cliente registado no sistema no momento.</p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if ($clientes->hasPages())
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
                {{ $clientes->links() }}
            </div>
        @endif

    </div>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filtro Instantâneo na Tabela (Live Search Local) - Específico desta View
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const termo = e.target.value.toLowerCase();
                const linhas = document.querySelectorAll('tbody tr');

                linhas.forEach(linha => {
                    if (linha.querySelector('td[colspan]')) return;
                    
                    const textoLinha = linha.innerText.toLowerCase();
                    if (textoLinha.includes(termo)) {
                        linha.style.display = '';
                    } else {
                        linha.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
@endpush