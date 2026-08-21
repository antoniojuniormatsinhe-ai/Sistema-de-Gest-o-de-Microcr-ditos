<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Microcrédito - Dashboard</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                }
            }
        }
    </script>
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-blue-100 selection:text-blue-900">

    <!-- Navbar Premium -->
    <nav class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <!-- Logo e Menus Desktop -->
                <div class="flex items-center gap-8">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <div class="bg-blue-600 p-1.5 rounded-lg shadow-sm">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <span class="font-bold text-xl tracking-tight text-slate-900">Micro<span class="text-blue-600">Crédito</span></span>
                    </div>
                    
                    <div class="hidden sm:flex sm:space-x-1">
                        <a href="{{ route('dashboard.index') }}" class="bg-slate-100 text-blue-700 px-3 py-2 rounded-md text-sm font-semibold transition-colors">
                            Dashboard
                        </a>
                        <a href="{{ route('clientes.create') }}" class="text-slate-500 hover:text-slate-900 hover:bg-slate-50 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Novo Cliente
                        </a>
                        <a href="{{ route('emprestimos.create') }}" class="text-slate-500 hover:text-slate-900 hover:bg-slate-50 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Novo Empréstimo
                        </a>
                    </div>
                </div>
                
                <!-- Pesquisa, Logout e Botão Mobile -->
                <div class="flex items-center gap-3">
                    <form action="{{ route('dashboard.index') }}" method="GET" class="hidden md:flex items-center">
                        <div class="relative flex items-center group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-slate-400 group-focus-within:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nome, BI ou Tel... (Pressione '/' para pesquisar)"
                                class="w-64 lg:w-72 border border-slate-200 rounded-full py-1.5 pl-10 pr-8 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-slate-50 hover:bg-white transition-all shadow-sm">
                            
                            @if (request('search'))
                                <a href="{{ route('dashboard.index') }}" class="absolute right-3 text-slate-400 hover:text-red-500" title="Limpar pesquisa">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </a>
                            @endif
                        </div>
                    </form>

                    <div class="h-6 w-px bg-slate-200 mx-1 hidden sm:block"></div>

                    <!-- Botão Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-red-600 transition-colors p-2 rounded-md hover:bg-red-50" title="Sair do sistema">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>

                    <!-- Botão Menu Mobile (Hamburger) -->
                    <button id="menu-btn" class="sm:hidden text-slate-600 hover:text-slate-900 p-2 focus:outline-none rounded-md hover:bg-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Menu Deslizante Mobile (Escondido por padrão) -->
        <div id="mobile-menu" class="hidden sm:hidden bg-white border-b border-slate-200 px-4 pt-2 pb-4 space-y-2 shadow-lg transition-all">
            <form action="{{ route('dashboard.index') }}" method="GET" class="mb-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Pesquisar cliente..."
                    class="w-full border border-slate-200 rounded-lg py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-slate-50">
            </form>
            <a href="{{ route('dashboard.index') }}" class="block bg-slate-100 text-blue-700 px-3 py-2 rounded-md text-sm font-semibold">Dashboard</a>
            <a href="{{ route('clientes.create') }}" class="block text-slate-600 hover:bg-slate-50 px-3 py-2 rounded-md text-sm font-medium">Novo Cliente</a>
            <a href="{{ route('emprestimos.create') }}" class="block text-slate-600 hover:bg-slate-50 px-3 py-2 rounded-md text-sm font-medium">Novo Empréstimo</a>
        </div>
    </nav>
    
    <!-- Conteúdo Principal -->
    <!-- Conteúdo Principal -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Cabeçalho com o Botão de Impressão -->
        <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Visão Geral</h1>
                <p class="text-sm text-slate-500 mt-1">Resumo financeiro atualizado a {{ date('d/m/Y') }}</p>
            </div>
            <div>
                <a href="{{ route('relatorio.geral') }}" target="_blank" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-xl shadow-sm hover:shadow transition-all text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Imprimir Extrato Geral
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

        <!-- KPIS / CARTÕES FINANCEIROS (8 CARTÕES) -->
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

            <!-- 2. Capital Investido (Na Rua) -->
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
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Projeção de Lucro</p>
                    <p class="text-xl font-bold text-slate-900">{{ isset($lucroEsperado) ? number_format($lucroEsperado, 2, ',', ' ') : '0,00' }} <span class="text-xs text-slate-400 font-normal">MT</span></p>
                </div>
            </div>

            <!-- 4. Saldo a Receber -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
                <div class="p-3 rounded-full bg-emerald-50 text-emerald-600 mr-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Por Receber</p>
                    <p class="text-xl font-bold text-slate-900">{{ isset($saldoAReceber) ? number_format($saldoAReceber, 2, ',', ' ') : '0,00' }} <span class="text-xs text-slate-400 font-normal">MT</span></p>
                </div>
            </div>

            <!-- 5. Capital Já Recebido (Total Recuperado) -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
                <div class="p-3 rounded-full bg-teal-50 text-teal-600 mr-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Recebido</p>
                    <p class="text-xl font-bold text-slate-900">{{ isset($totalRecebido) ? number_format($totalRecebido, 2, ',', ' ') : '0,00' }} <span class="text-xs text-slate-400 font-normal">MT</span></p>
                </div>
            </div>

            <!-- 6. Capital em Atraso (Vencido) -->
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

            <!-- 8. Total Geral a Pagar (Capital + Juros) -->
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
                                        
                                        <!-- Botão Novo: Fazer Pagamento / Ver Perfil -->
                                        <a href="{{ route('clientes.show', $cliente->id) }}" class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white px-3 py-1.5 rounded-md text-sm font-semibold transition-colors border border-emerald-200 hover:border-emerald-600 shadow-sm">
                                            <span>Empréstimos</span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </a>

                                        <!-- Imprimir -->
                                        <a href="{{ route('clientes.print', $cliente->id) }}" target="_blank" class="text-slate-500 hover:text-slate-800 hover:bg-slate-100 p-2 rounded-md transition-colors" title="Imprimir Relatório">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                        </a>
                                        
                                        <!-- Editar -->
                                        <a href="{{ route('clientes.edit', $cliente->id) }}" class="text-slate-500 hover:text-amber-600 hover:bg-amber-50 p-2 rounded-md transition-colors" title="Editar Cliente">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        
                                        <!-- Excluir -->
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

            <!-- Paginação -->
            @if ($clientes->hasPages())
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
                    {{ $clientes->links() }}
                </div>
            @endif

        </div>

    </main>

    <!-- SCRIPTS JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Menu Mobile (Hamburger)
            const menuBtn = document.getElementById('menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }

            // Auto-desvanecer alertas após 6 segundos
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'all 0.5s ease-in-out';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(() => alert.remove(), 500);
                }, 6000);
            });

            // Atalho de Teclado ('/' para focar na barra de pesquisa)
            document.addEventListener('keydown', function(e) {
                if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    const searchInput = document.querySelector('input[name="search"]');
                    if (searchInput) searchInput.focus();
                }
            });

            // Filtro Instantâneo na Tabela (Live Search Local)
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

</body>
</html>