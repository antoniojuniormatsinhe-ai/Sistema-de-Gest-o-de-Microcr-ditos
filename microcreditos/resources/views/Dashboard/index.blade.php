@extends('layouts.app')

@section('title', 'Gestão Microcrédito - Dashboard')

@section('content')
    <main class="dashboard-page max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- Cabeçalho e Ações Principais -->
        <div class="dashboard-heading flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 tracking-tight">Resumo da carteira</h1>
                <p class="text-sm text-slate-500 mt-1">Indicadores de crédito e actividade actualizados a
                    {{ date('d/m/Y') }}</p>
            </div>
            <div class="dashboard-actions flex items-center gap-2">
                <a href="{{ route('relatorio.pdf') }}"
                    class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold py-2.5 px-4 rounded-xl shadow-sm transition-all text-sm">
                    Relatório PDF
                </a>
                <a href="{{ route('relatorio.csv') }}"
                    class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold py-2.5 px-4 rounded-xl shadow-sm transition-all text-sm">
                    Exportar CSV
                </a>
                <a href="{{ route('pagamentos.history') }}"
                    class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-700 font-semibold py-2.5 px-4 rounded-xl shadow-sm hover:bg-slate-50 transition-all text-sm">
                    Pagamentos
                </a>
                <a href="{{ route('relatorio.geral') }}" target="_blank"
                    class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold py-2.5 px-4 rounded-xl shadow-sm transition-all text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                        </path>
                    </svg>
                    Extrato geral
                </a>
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 hover:bg-slate-50 transition shadow-sm">
                    Perfil
                </a>
            </div>
        </div>

        <!-- Alertas Dinâmicos -->
        @if (session('success'))
            <div id="alert-box"
                class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()"
                    class="text-emerald-500 hover:text-emerald-800 font-bold text-lg">&times;</button>
            </div>
        @endif

        <!-- Barra de Filtro de Período -->
        <div
            class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                    <h2 class="text-lg font-bold text-slate-800">Filtro de Carteira por Período</h2>
                </div>
                <p class="text-xs text-slate-500">Filtre dados por mês/ano ou consulte a consolidação total.</p>
            </div>

            <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-3">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <div class="flex items-center space-x-2 bg-slate-50 p-1.5 rounded-xl border border-slate-200">
                    <label for="mesSelect" class="text-xs font-bold text-slate-500 uppercase px-2">Mês:</label>
                    <select id="mesSelect" name="mes"
                        class="bg-white border border-slate-200 text-slate-800 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 p-2 font-semibold cursor-pointer outline-none">
                        <option value="todos" {{ request('mes') == 'todos' ? 'selected' : '' }}>Todos os meses</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('mes') == $m ? 'selected' : '' }}>
                                {{ Carbon\Carbon::create()->month($m)->locale('pt')->monthName }}
                            </option>
                        @endforeach
                    </select>

                    <label for="anoSelect"
                        class="text-xs font-bold text-slate-500 uppercase px-2 pl-3 border-l border-slate-200">Ano:</label>
                    <select id="anoSelect" name="ano"
                        class="bg-white border border-slate-200 text-slate-800 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 p-2 font-semibold cursor-pointer outline-none">
                        @foreach ([2026, 2025, 2024] as $y)
                            <option value="{{ $y }}" {{ request('ano', date('Y')) == $y ? 'selected' : '' }}>
                                {{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition flex items-center space-x-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Aplicar Filtro</span>
                </button>
            </form>
        </div>

        <!-- Indicador de Seleção Ativa -->
        <div
            class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2.5 rounded-xl text-xs font-bold flex items-center justify-between">
            <span>Resumo consolidado da carteira</span>
            <span
                class="bg-emerald-200 text-emerald-900 px-2.5 py-0.5 rounded-full font-mono text-[11px]">{{ $emprestimosAtivos ?? 0 }}
                Empréstimos Ativos</span>
        </div>

        <!-- CARTÕES DE MÉTRICAS / KPIS (8 Indicadores) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- Total de Clientes -->
            <div class="metric-card bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full bg-slate-800"></div>
                <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Total de Clientes</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold text-slate-900">{{ $totalClientes ?? 0 }}</span>
                    <span
                        class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">Registados</span>
                </div>
            </div>

            <!-- Capital Investido -->
            <div class="metric-card bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full bg-amber-500"></div>
                <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Capital Concedido</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span
                        class="text-2xl font-extrabold text-slate-900">{{ isset($capitalNaRua) ? number_format($capitalNaRua, 2, ',', ' ') : '0,00' }}
                        <span class="text-xs font-normal text-slate-400">MT</span></span>
                </div>
            </div>

            <!-- Total Arrecadado -->
            <div class="metric-card bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full bg-blue-500"></div>
                <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Total Recebido</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span
                        class="text-2xl font-extrabold text-blue-600">{{ isset($totalRecebido) ? number_format($totalRecebido, 2, ',', ' ') : '0,00' }}
                        <span class="text-xs font-normal text-slate-400">MT</span></span>
                </div>
            </div>

            <!-- Em Atraso / Risco -->
            <div class="metric-card bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full bg-rose-500"></div>
                <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Em Atraso</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span
                        class="text-2xl font-extrabold text-rose-600">{{ isset($capitalEmAtraso) ? number_format($capitalEmAtraso, 2, ',', ' ') : '0,00' }}
                        <span class="text-xs font-normal text-slate-400">MT</span></span>
                </div>
            </div>

            <!-- Projeção de Lucro -->
            <div class="metric-card bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full bg-indigo-500"></div>
                <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Lucro Esperado</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span
                        class="text-2xl font-extrabold text-slate-900">{{ isset($lucroEsperado) ? number_format($lucroEsperado, 2, ',', ' ') : '0,00' }}
                        <span class="text-xs font-normal text-slate-400">MT</span></span>
                </div>
            </div>

            <!-- Por Receber -->
            <div class="metric-card bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full bg-emerald-500"></div>
                <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Saldo a Receber</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span
                        class="text-2xl font-extrabold text-emerald-600">{{ isset($saldoAReceber) ? number_format($saldoAReceber, 2, ',', ' ') : '0,00' }}
                        <span class="text-xs font-normal text-slate-400">MT</span></span>
                </div>
            </div>

            <!-- Total Contratado -->
            <div class="metric-card bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full bg-purple-500"></div>
                <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Total Contratado</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span
                        class="text-2xl font-extrabold text-slate-900">{{ isset($totalGeralAPagar) ? number_format($totalGeralAPagar, 2, ',', ' ') : '0,00' }}
                        <span class="text-xs font-normal text-slate-400">MT</span></span>
                </div>
            </div>

            <!-- Empréstimos Ativos -->
            <div class="metric-card bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full bg-cyan-500"></div>
                <span class="text-xs font-bold uppercase text-slate-400 tracking-wider">Contratos Ativos</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold text-slate-900">{{ $emprestimosAtivos ?? 0 }}</span>
                    <span
                        class="text-xs font-semibold text-cyan-600 bg-cyan-50 px-2 py-1 rounded-lg border border-cyan-100">Ativos</span>
                </div>
            </div>

        </div>

        <!-- GRÁFICOS VISUAIS -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Gráfico de Comparativo -->
            <div class="dashboard-panel lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Evolução da Carteira
                            Financeira</h3>
                        <p class="text-xs text-slate-400">Capital Concedido vs Total Reembolsado</p>
                    </div>
                    <span class="text-xs bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg font-mono">Valores em MT</span>
                </div>
                <div class="h-64">
                    <canvas id="barChart"></canvas>
                </div>
            </div>

            <!-- Gráfico de Distribuição do Estado -->
            <div class="dashboard-panel bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Estado Geral dos Contratos
                        </h3>
                        <p class="text-xs text-slate-400">Proporção da Carteira</p>
                    </div>
                </div>
                <div class="h-64 flex items-center justify-center">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>

        <!-- TABELA PRINCIPAL DE CLIENTES -->
        <div class="dashboard-panel bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div
                class="dashboard-directory-heading p-5 border-b border-slate-200 bg-slate-900 text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold flex items-center space-x-2">
                        <span>Clientes e carteira de crédito</span>
                    </h3>
                    <p class="text-xs text-slate-400">Lista completa de clientes</p>
                </div>
                <form method="GET" action="{{ route('dashboard') }}" class="flex w-full sm:max-w-md gap-2">
                    @if (request()->filled('mes'))
                        <input type="hidden" name="mes" value="{{ request('mes') }}">
                    @endif
                    @if (request()->filled('ano'))
                        <input type="hidden" name="ano" value="{{ request('ano') }}">
                    @endif
                    <label class="sr-only" for="searchInput">Pesquisar por nome, BI ou telefone</label>
                    <input type="search" id="searchInput" name="search" value="{{ request('search') }}"
                        maxlength="100" placeholder="Pesquisar nome, BI ou telefone"
                        class="min-w-0 flex-1 px-3 py-2 text-sm text-slate-900 bg-white rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none">
                    <button type="submit"
                        class="shrink-0 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                        Pesquisar
                    </button>
                    @if (request()->filled('search'))
                        <a href="{{ route('dashboard', request()->except(['search', 'page'])) }}"
                            class="shrink-0 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            Limpar
                        </a>
                    @endif
                </form>
            </div>

            <div class="divide-y divide-slate-200 md:hidden">
                @forelse ($clientes as $cliente)
                    @php
                        $saldoTotal = $cliente->loans->sum(fn ($loan) => $loan->getCurrentBalanceCents()) / 100;
                        $temAtraso = $cliente->loans->contains(fn ($loan) =>
                            $loan->balance > 0 && \Carbon\Carbon::parse($loan->due_date)->startOfDay()->lt(\Carbon\Carbon::today()));
                    @endphp
                    <article class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h4 class="truncate font-bold text-slate-900">{{ $cliente->name }}</h4>
                                <p class="text-sm text-slate-500">{{ $cliente->cell_number }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $temAtraso ? 'bg-rose-100 text-rose-700' : ($saldoTotal > 0 ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700') }}">
                                {{ $temAtraso ? 'Atrasado' : ($saldoTotal > 0 ? 'Ativo' : 'Liquidado') }}
                            </span>
                        </div>
                        <div class="mt-3 flex items-center justify-between gap-3">
                            <span class="text-sm text-slate-500">Saldo:
                                <strong class="text-slate-900">{{ number_format($saldoTotal, 2, ',', ' ') }} MT</strong>
                            </span>
                            <a href="{{ route('clientes.show', $cliente->id) }}"
                                class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                Ver cliente
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="p-8 text-center text-sm text-slate-500">
                        {{ request()->filled('search') ? 'Nenhum cliente corresponde à pesquisa.' : 'Nenhum cliente registado.' }}
                    </p>
                @endforelse
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Cliente</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Estado Geral</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Dívida Total</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Ações e Gestão</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse ($clientes as $cliente)
                            @php
                                $hoje = \Carbon\Carbon::today();
                                $saldoTotal = $cliente->loans->sum(fn ($loan) => $loan->getCurrentBalanceCents()) / 100;

                                // Atrasado: apenas se a data de vencimento for anterior a HOJE
                                $temAtraso = $cliente->loans->contains(function ($loan) use ($hoje) {
                                    return $loan->balance > 0 &&
                                        \Carbon\Carbon::parse($loan->due_date)->startOfDay()->lt($hoje);
                                });

                                // Vence Hoje: se a data de vencimento for EXATAMENTE HOJE
                                $venceHoje = $cliente->loans->contains(function ($loan) use ($hoje) {
                                    return $loan->balance > 0 &&
                                        \Carbon\Carbon::parse($loan->due_date)->startOfDay()->eq($hoje);
                                });
                            @endphp

                            <tr class="hover:bg-slate-50 transition-colors duration-150">
                                <!-- Nome do Cliente -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="h-9 w-9 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-800 font-bold uppercase text-sm shadow-inner">
                                            {{ substr($cliente->name, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-slate-900">{{ $cliente->name }}</div>
                                            <div class="text-xs text-slate-500 font-medium">{{ $cliente->cell_number }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Estado da Dívida -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($saldoTotal > 0)
                                        @if ($temAtraso)
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-rose-100 text-rose-700 border border-rose-200">
                                                Atrasado (+1%/dia)
                                            </span>
                                        @elseif ($venceHoje)
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-amber-100 text-amber-700 border border-amber-200">
                                                Vence Hoje
                                            </span>
                                        @else
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-sky-100 text-sky-700 border border-sky-200">
                                                Dívida Ativa
                                            </span>
                                        @endif
                                    @else
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200">
                                            Limpo
                                        </span>
                                    @endif
                                </td>

                                <!-- Saldo Devedor -->
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $saldoTotal > 0 ? 'text-slate-900' : 'text-slate-400' }}">
                                    {{ $saldoTotal > 0 ? number_format($saldoTotal, 2, ',', ' ') . ' MT' : '--' }}
                                </td>

                                <!-- Ações -->
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end items-center gap-2">
                                        <a href="{{ route('clientes.show', $cliente->id) }}"
                                            class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-colors border border-emerald-200 hover:border-emerald-600 shadow-sm">
                                            <span>Empréstimos</span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                            </svg>
                                        </a>

                                        <a href="{{ route('clientes.print', $cliente->id) }}" target="_blank"
                                            class="text-slate-500 hover:text-slate-800 hover:bg-slate-100 p-2 rounded-lg transition-colors"
                                            title="Imprimir Relatório">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                                </path>
                                            </svg>
                                        </a>

                                        <a href="{{ route('clientes.edit', $cliente->id) }}"
                                            class="text-slate-500 hover:text-amber-600 hover:bg-amber-50 p-2 rounded-lg transition-colors"
                                            title="Editar Cliente">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </a>

                                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('ATENÇÃO: Tem a certeza que deseja excluir o cliente {{ $cliente->name }}? Esta ação apagará todo o histórico.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-slate-500 hover:text-rose-600 hover:bg-rose-50 p-2 rounded-lg transition-colors"
                                                title="Excluir Cliente">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-semibold text-slate-900">Sem clientes</h3>
                                    <p class="mt-1 text-sm text-slate-500">Nenhum cliente registado no sistema no momento.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($clientes->hasPages())
                <div class="flex flex-col gap-3 border-t border-slate-200 bg-slate-50 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <p class="text-xs text-slate-600">
                        Mostrando {{ $clientes->firstItem() }}–{{ $clientes->lastItem() }} de {{ $clientes->total() }} clientes
                    </p>
                    <div>{{ $clientes->links() }}</div>
                </div>
            @elseif ($clientes->total() > 0)
                <div class="border-t border-slate-200 bg-slate-50 px-6 py-3 text-xs text-slate-600">
                    {{ $clientes->total() }} {{ $clientes->total() === 1 ? 'cliente' : 'clientes' }}
                </div>
            @endif
        </div>

    </main>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicialização dos Gráficos com Chart.js
            const ctxBar = document.getElementById('barChart').getContext('2d');
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: ['Capital Concedido', 'Total Recebido', 'Saldo a Receber'],
                    datasets: [{
                        label: 'Valores em Meticais (MT)',
                        data: [
                            {{ $capitalNaRua ?? 0 }},
                            {{ $totalRecebido ?? 0 }},
                            {{ $saldoAReceber ?? 0 }}
                        ],
                        backgroundColor: ['#315a7d', '#6d879e', '#a6b4c0'],
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            const ctxPie = document.getElementById('pieChart').getContext('2d');
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['Em Dia / Concluídos', 'Em Atraso'],
                    datasets: [{
                        data: [
                            {{ $contratosEmDia ?? 0 }},
                            {{ $contratosEmAtraso ?? 0 }}
                        ],
                        backgroundColor: ['#617f6b', '#b86b6b'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

        });
    </script>
@endpush
