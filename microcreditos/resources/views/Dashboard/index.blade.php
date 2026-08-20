<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Microcrédito - Dashboard</title>
    
    <!-- Fonte Inter (Moderna e Profissional) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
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

                <!-- Logo e Menus -->
                <div class="flex items-center gap-8">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <div class="bg-blue-600 p-1.5 rounded-lg">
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

                <!-- Pesquisa e Logout -->
                <div class="flex items-center gap-4">
                    <form action="{{ route('dashboard.index') }}" method="GET" class="flex items-center">
                        <div class="relative flex items-center group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-slate-400 group-focus-within:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nome, BI ou Tel..."
                                class="w-64 border border-slate-200 rounded-full py-1.5 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-slate-50 hover:bg-white transition-all shadow-sm">
                            
                            @if (request('search'))
                                <a href="{{ route('dashboard.index') }}" class="absolute right-3 text-slate-400 hover:text-red-500" title="Limpar pesquisa">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </a>
                            @endif
                        </div>
                    </form>

                    <div class="h-6 w-px bg-slate-200 mx-1"></div>

                    <!-- Botão Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-red-600 transition-colors p-2 rounded-md hover:bg-red-50" title="Sair do sistema">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </nav>

    <!-- Conteúdo Principal -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Cabeçalho -->
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Visão Geral</h1>
                <p class="text-sm text-slate-500 mt-1">Resumo financeiro atualizado a {{ date('d/m/Y') }}</p>
            </div>
        </div>

        <!-- Alertas -->
        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg shadow-sm flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg shadow-sm">
                <div class="flex items-center gap-2 mb-2 font-semibold">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                    Atenção
                </div>
                <ul class="list-disc pl-9 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ========================================== -->
        <!-- KPIs (Cartões Redesenhados)               -->
        <!-- ========================================== -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

            <!-- Total Clientes -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
                <div class="p-3 rounded-full bg-blue-50 text-blue-600 mr-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Clientes</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $totalClientes ?? 0 }}</p>
                </div>
            </div>

            <!-- Capital na Rua -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
                <div class="p-3 rounded-full bg-amber-50 text-amber-500 mr-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Investido</p>
                    <p class="text-2xl font-bold text-slate-900">{{ isset($capitalNaRua) ? number_format($capitalNaRua, 2, ',', ' ') : '0,00' }} <span class="text-sm text-slate-400 font-normal">MT</span></p>
                </div>
            </div>

            <!-- Lucro Esperado -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
                <div class="p-3 rounded-full bg-indigo-50 text-indigo-600 mr-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Projeção de Lucro</p>
                    <p class="text-2xl font-bold text-slate-900">{{ isset($lucroEsperado) ? number_format($lucroEsperado, 2, ',', ' ') : '0,00' }} <span class="text-sm text-slate-400 font-normal">MT</span></p>
                </div>
            </div>

            <!-- Saldo a Receber -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center hover:shadow-md transition-shadow">
                <div class="p-3 rounded-full bg-emerald-50 text-emerald-500 mr-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Por Receber</p>
                    <p class="text-2xl font-bold text-slate-900">{{ isset($saldoAReceber) ? number_format($saldoAReceber, 2, ',', ' ') : '0,00' }} <span class="text-sm text-slate-400 font-normal">MT</span></p>
                </div>
            </div>

        </div>

        <!-- ========================================== -->
        <!-- TABELA DE AÇÕES PENDENTES                  -->
        <!-- ========================================== -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center">
                <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Ações Pendentes e Cobranças
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Cliente</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Dívida Atual</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Registar Pagamento</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Gestão</th>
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
                                        <div class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 font-bold uppercase text-sm">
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

                                <!-- Formulário Pagar -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($saldoTotal > 0)
                                        <form action="{{ route('pagamentos.store') }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="client_id" value="{{ $cliente->id }}">
                                            <div class="relative rounded-md shadow-sm">
                                                <input type="number" step="0.01" name="amount_paid" placeholder="Valor" required
                                                    class="w-28 pl-3 pr-8 py-1.5 text-sm border-slate-300 rounded-md border focus:ring-blue-500 focus:border-blue-500 bg-white">
                                                <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none">
                                                    <span class="text-slate-400 text-xs font-semibold">MT</span>
                                                </div>
                                            </div>
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-md text-sm font-medium shadow-sm transition-colors">
                                                Receber
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400 text-xs font-medium">Nenhum pagamento pendente</span>
                                    @endif
                                </td>

                                <!-- Botões de Ação Uniformizados -->
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end items-center gap-1">
                                        <!-- Perfil -->
                                        <a href="{{ route('clientes.show', $cliente->id) }}" class="text-slate-500 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-md transition-colors" title="Abrir Perfil e Extrato">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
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
                                <td colspan="5" class="px-6 py-12 text-center">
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

</body>
</html>