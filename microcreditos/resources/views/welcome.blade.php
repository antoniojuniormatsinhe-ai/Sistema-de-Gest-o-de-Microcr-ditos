<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Gestão de Microcrédito') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}">
</head>
<body class="app-ui">
    <div class="mx-auto flex min-h-screen max-w-6xl flex-col px-5">
        <header class="flex items-center justify-between border-b border-slate-200 py-5">
            <a href="{{ url('/') }}" class="text-lg font-semibold tracking-tight text-slate-900">
                Microcrédito
            </a>
            <nav class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard.index') }}" class="rounded-md px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Abrir painel
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-md px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Entrar
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                            Criar conta
                        </a>
                    @endif
                @endauth
            </nav>
        </header>

        <main class="flex flex-1 items-center py-16">
            <section class="max-w-2xl">
                <p class="mb-3 text-sm font-semibold text-slate-500">GESTÃO DE CRÉDITO</p>
                <h1 class="text-4xl font-semibold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                    Acompanhe clientes, empréstimos e pagamentos num só lugar.
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-7 text-slate-600">
                    Registe operações, consulte saldos e mantenha o histórico da sua carteira organizado.
                </p>
                @guest
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('login') }}" class="rounded-md bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                            Entrar no sistema
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-md border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                Criar conta
                            </a>
                        @endif
                    </div>
                @endguest

                <div class="mt-14 grid gap-6 border-t border-slate-200 pt-6 sm:grid-cols-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Clientes</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-600">Dados e documentos organizados por perfil.</p>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Empréstimos</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-600">Capital, vencimentos e saldos num único registo.</p>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Pagamentos</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-600">Histórico de cobranças e recibos acessíveis.</p>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
