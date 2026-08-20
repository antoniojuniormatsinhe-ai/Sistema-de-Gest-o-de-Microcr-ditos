<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Empréstimo - Gestão Microcrédito</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen font-sans py-10">

    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 w-full max-w-lg">
        
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Novo Empréstimo</h1>
                <p class="text-sm text-slate-500 mt-1">Conceda um novo crédito a um cliente.</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('emprestimos.store') }}" method="POST" class="space-y-5">
            @csrf
            
            <!-- Seleção de Cliente -->
            <div>
                <label for="client_id" class="block text-sm font-semibold text-slate-700 mb-1">Selecionar Cliente <span class="text-red-500">*</span></label>
                <select name="client_id" id="client_id" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="" disabled selected>Escolha um cliente da lista...</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ old('client_id') == $cliente->id ? 'selected' : '' }}>
                            {{ $cliente->name }} (BI: {{ $cliente->bi_number }})
                        </option>
                    @endforeach
                </select>
                @if($clientes->isEmpty())
                    <p class="text-xs text-rose-500 mt-1">Ainda não tem clientes registados. <a href="{{ route('clientes.create') }}" class="underline font-bold">Criar um agora</a>.</p>
                @endif
            </div>

            <!-- Valor do Empréstimo -->
            <div>
                <label for="principal" class="block text-sm font-semibold text-slate-700 mb-1">Valor a Entregar (MT) <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="number" step="0.01" name="principal" id="principal" value="{{ old('principal') }}" placeholder="Ex: 5000" required
                        class="w-full border border-slate-300 rounded-lg pl-4 pr-12 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg font-medium text-slate-900">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <span class="text-slate-400 font-semibold">MT</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Taxa de Juros -->
                <div>
                    <label for="interest_rate" class="block text-sm font-semibold text-slate-700 mb-1">Taxa de Juros <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" step="0.01" name="interest_rate" id="interest_rate" value="{{ old('interest_rate', '30') }}" placeholder="Ex: 30" required
                            class="w-full border border-slate-300 rounded-lg pl-4 pr-8 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="text-slate-400 font-bold">%</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Ex: 30% em cima do valor total.</p>
                </div>

                <!-- Data Limite -->
                <div>
                    <label for="due_date" class="block text-sm font-semibold text-slate-700 mb-1">Data Limite <span class="text-red-500">*</span></label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date', \Carbon\Carbon::now()->addDays(30)->format('Y-m-d')) }}" required
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700 font-medium">
                </div>
            </div>

            <!-- Simulação Dinâmica (JavaScript) -->
            <div class="p-4 bg-blue-50 rounded-lg border border-blue-100 flex justify-between items-center mt-2">
                <span class="text-sm font-semibold text-blue-800">Dívida Total a Receber:</span>
                <span id="valor-simulado" class="text-xl font-bold text-blue-900">0,00 MT</span>
            </div>

            <!-- Botões -->
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('dashboard.index') }}" class="px-5 py-2.5 bg-white border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 font-medium transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 rounded-lg text-white font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all shadow-sm">
                    Confirmar Empréstimo
                </button>
            </div>

        </form>
    </div>

    <!-- Script para calcular os juros ao vivo no ecrã -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const principalInput = document.getElementById('principal');
            const interestInput = document.getElementById('interest_rate');
            const displayTotal = document.getElementById('valor-simulado');

            function calcularTotal() {
                const principal = parseFloat(principalInput.value) || 0;
                const interest = parseFloat(interestInput.value) || 0;
                
                const total = principal + (principal * (interest / 100));
                
                // Formata para a moeda de Moçambique (MT)
                displayTotal.innerText = total.toLocaleString('pt-MZ', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MT';
            }

            principalInput.addEventListener('input', calcularTotal);
            interestInput.addEventListener('input', calcularTotal);
            
            // Calcula no carregamento inicial caso haja valores de (old)
            calcularTotal();
        });
    </script>

</body>
</html>