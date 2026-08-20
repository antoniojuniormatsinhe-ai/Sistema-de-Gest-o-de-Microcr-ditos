<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empréstimo - Gestão Microcrédito</title>
    
    <!-- Fonte Inter -->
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
<body class="bg-slate-50 flex items-center justify-center min-h-screen font-sans py-10">

    <div class="max-w-2xl w-full mx-auto px-4">
        
        <!-- Botão Voltar -->
        <div class="mb-6">
            <a href="{{ route('clientes.show', $loan->client_id) }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-2 transition-colors w-fit px-3 py-1.5 rounded-lg hover:bg-blue-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Voltar ao Perfil do Cliente
            </a>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
            
            <div class="mb-6 flex justify-between items-center border-b border-slate-100 pb-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Editar Empréstimo</h1>
                    <p class="text-sm text-slate-500 mt-1">Altere o capital ou a taxa de juros do contrato.</p>
                </div>
                <div class="bg-amber-100 p-3 rounded-full text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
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

            <form action="{{ route('emprestimos.update', $loan->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Campo do Cliente (Bloqueado) -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Cliente Vinculado</label>
                    <input type="text" value="{{ $loan->client->name }} (BI: {{ $loan->client->bi_number }})" disabled 
                        class="w-full border border-slate-200 rounded-lg py-2.5 px-4 bg-slate-50 text-slate-500 font-medium cursor-not-allowed">
                    <p class="text-xs text-slate-400 mt-1">Não é possível trocar o cliente de um contrato já emitido.</p>
                </div>

                <!-- Campo do Capital -->
                <div>
                    <label for="principal" class="block text-sm font-semibold text-slate-700 mb-1">Novo Capital Emprestado (Sem Juros) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" step="0.01" name="principal" id="principal" value="{{ old('principal', $loan->principal) }}" required 
                            class="w-full border border-slate-300 rounded-lg pl-4 pr-12 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-500 text-lg font-medium text-slate-900 transition-shadow">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <span class="text-slate-400 font-semibold">MT</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Taxa de Juros -->
                    <div>
                        <label for="interest_rate" class="block text-sm font-semibold text-slate-700 mb-1">Nova Taxa de Juros <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <!-- Usa o valor que está na DB, se não existir usa 30 por defeito -->
                            <input type="number" step="0.01" name="interest_rate" id="interest_rate" value="{{ old('interest_rate', $loan->interest_rate ?? 30) }}" required 
                                class="w-full border border-slate-300 rounded-lg pl-4 pr-8 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-500 font-medium transition-shadow">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-slate-400 font-bold">%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Data Limite -->
                    <div>
                        <label for="due_date" class="block text-sm font-semibold text-slate-700 mb-1">Nova Data Limite <span class="text-red-500">*</span></label>
                        <input type="date" name="due_date" id="due_date" value="{{ old('due_date', \Carbon\Carbon::parse($loan->due_date)->format('Y-m-d')) }}" required 
                            class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-500 text-slate-700 font-medium transition-shadow">
                    </div>
                </div>

                <!-- Simulação Dinâmica (JavaScript) -->
                <div class="p-4 bg-amber-50 rounded-lg border border-amber-200 mt-2">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-semibold text-amber-800">Novo Total Projetado (Capital + Juros):</span>
                        <span id="valor-simulado" class="text-xl font-bold text-amber-900">0,00 MT</span>
                    </div>
                    <p class="text-xs text-amber-700">Ao guardar, o sistema irá subtrair automaticamente os pagamentos que o cliente já fez a este novo total.</p>
                </div>

                <!-- Botões -->
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('clientes.show', $loan->client_id) }}" class="px-5 py-2.5 bg-white border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 font-medium transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-amber-500 rounded-lg text-white font-medium hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition-all shadow-sm">
                        Guardar Alterações
                    </button>
                </div>
            </form>
        </div>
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

            // Escuta as mudanças em tempo real nos campos
            principalInput.addEventListener('input', calcularTotal);
            interestInput.addEventListener('input', calcularTotal);
            
            // Calcula logo que a página carrega usando os valores preenchidos da Base de Dados
            calcularTotal();
        });
    </script>

</body>
</html>