<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extrato - {{ $cliente->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Tudo o que tiver a classe 'no-print' desaparece no papel */
        @media print {
            .no-print { display: none !important; }
            body { background-color: white !important; }
        }
    </style>
</head>
<body class="bg-gray-100 text-black font-sans p-8">

    <!-- Contentor do Documento -->
    <div class="max-w-4xl mx-auto bg-white p-10 shadow-sm border border-gray-200">
        
        <!-- Cabeçalho do Relatório -->
        <div class="border-b-2 border-gray-800 pb-4 mb-6 flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold uppercase tracking-wider text-gray-900">Gestão Microcrédito</h1>
                <p class="text-sm text-gray-600 font-medium mt-1">Ficha Individual de Cliente e Extrato</p>
            </div>
            <div class="text-right text-sm text-gray-600">
                <p>Data de Emissão: {{ date('d/m/Y') }}</p>
                <p>Hora: {{ date('H:i') }}</p>
            </div>
        </div>

        <!-- Secção 1: Dados do Cliente -->
        <div class="mb-8">
            <h2 class="text-sm font-bold bg-gray-200 text-gray-800 px-3 py-1 mb-4 uppercase">1. Dados Pessoais</h2>
            <table class="w-full text-sm text-left">
                <tbody>
                    <tr>
                        <th class="py-1.5 w-1/4 text-gray-600 font-semibold">Nome Completo:</th>
                        <td class="font-medium">{{ $cliente->name }}</td>
                    </tr>
                    <tr>
                        <th class="py-1.5 text-gray-600 font-semibold">Número do BI:</th>
                        <td>{{ $cliente->bi_number }}</td>
                    </tr>
                    <tr>
                        <th class="py-1.5 text-gray-600 font-semibold">Celular:</th>
                        <td>{{ $cliente->cell_number }}</td>
                    </tr>
                    <tr>
                        <th class="py-1.5 text-gray-600 font-semibold">Residência:</th>
                        <td>{{ $cliente->residence }}</td>
                    </tr>
                    <tr>
                        <th class="py-1.5 text-gray-600 font-semibold align-top">Garantia / Colateral:</th>
                        <td>{{ $cliente->guarantee ?: 'Nenhuma garantia registada.' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Secção 2: Extrato de Dívidas -->
        <div>
            <h2 class="text-sm font-bold bg-gray-200 text-gray-800 px-3 py-1 mb-4 uppercase">2. Posição Financeira (Empréstimos)</h2>
            
            @if($cliente->loans->isEmpty())
                <p class="text-gray-500 text-sm italic">O cliente não possui histórico de empréstimos.</p>
            @else
                <table class="min-w-full border border-gray-300 text-sm text-left">
                    <thead class="bg-gray-100 border-b border-gray-300">
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-700">Data Registo</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Capital Pedido</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Total a Pagar</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Saldo Devedor Atual</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @php $totalDevedor = 0; @endphp
                        
                        @foreach($cliente->loans as $loan)
                            @php $totalDevedor += $loan->balance; @endphp
                            <tr>
                                <td class="px-3 py-2">{{ \Carbon\Carbon::parse($loan->created_at)->format('d/m/Y') }}</td>
                                <td class="px-3 py-2">{{ number_format($loan->principal, 2, ',', ' ') }} MT</td>
                                <td class="px-3 py-2">{{ number_format($loan->total_amount, 2, ',', ' ') }} MT</td>
                                <td class="px-3 py-2 font-bold {{ $loan->balance > 0 ? 'text-gray-900' : 'text-gray-500' }}">
                                    {{ number_format($loan->balance, 2, ',', ' ') }} MT
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 font-bold border-t-2 border-gray-300">
                        <tr>
                            <td colspan="3" class="px-3 py-3 text-right uppercase text-xs tracking-wider text-gray-600">Dívida Total Acumulada:</td>
                            <td class="px-3 py-3 text-base">{{ number_format($totalDevedor, 2, ',', ' ') }} MT</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
        </div>
        
        <div class="mt-16 text-center text-xs text-gray-400 border-t pt-4">
            Documento gerado internamente pelo Sistema de Gestão de Microcréditos.
        </div>
    </div>

    <!-- Botões que não saem na impressão -->
    <div class="mt-8 text-center no-print space-x-4">
        <button onclick="window.print()" class="px-6 py-2 bg-blue-600 text-white rounded font-medium shadow hover:bg-blue-700">
            🖨️ Tentar Imprimir Novamente
        </button>
        <!-- O botão de fechar a aba -->
        <button onclick="window.close()" class="px-6 py-2 bg-gray-300 text-gray-800 rounded font-medium shadow hover:bg-gray-400">
            Fechar Separador
        </button>
    </div>

    <!-- Script de Automação -->
    <script>
        window.onload = function() {
            // Pequeno atraso (meio segundo) para garantir que o Tailwind carrega os estilos antes de abrir a caixa de impressão
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>