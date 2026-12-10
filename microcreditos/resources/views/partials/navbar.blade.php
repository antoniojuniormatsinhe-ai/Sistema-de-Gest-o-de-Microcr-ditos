<nav class="navbar-shell bg-white border-b border-slate-200 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo e Menus Desktop -->
            <div class="flex items-center gap-8">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <div class="brand-mark bg-blue-600 p-1.5 rounded-lg shadow-sm">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <span class="font-semibold text-lg tracking-tight text-slate-900">Microcrédito</span>
                </div>
                
                <div class="hidden sm:flex sm:space-x-1">
                    <a href="{{ route('dashboard.index') }}" class="nav-item {{ request()->routeIs('dashboard', 'dashboard.index') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 font-medium' }} px-3 py-2 rounded-md text-sm transition-colors">
                        Dashboard
                    </a>
                    <a href="{{ route('clientes.create') }}" class="nav-item {{ request()->routeIs('clientes.create') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 font-medium' }} px-3 py-2 rounded-md text-sm transition-colors">
                        Novo Cliente
                    </a>
                    <a href="{{ route('emprestimos.create') }}" class="nav-item {{ request()->routeIs('emprestimos.create') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 font-medium' }} px-3 py-2 rounded-md text-sm transition-colors">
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

                <!-- Botão Menu Mobile -->
                <button id="menu-btn" class="sm:hidden text-slate-600 hover:text-slate-900 p-2 focus:outline-none rounded-md hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Menu Deslizante Mobile -->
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