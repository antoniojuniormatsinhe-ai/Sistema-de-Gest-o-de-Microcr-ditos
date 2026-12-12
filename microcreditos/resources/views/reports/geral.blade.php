<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Extrato Geral de Clientes e Dívidas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}">
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
            table { font-size: 11px; }
        }
    </style>
</head>
<body class="app-ui report-page bg-gray-100 text-gray-800 p-8">

    <div class="report-card max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <!-- Cabeçalho do Relatório -->
        <div class="flex justify-between items-center border-b pb-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Extrato Geral de Créditos</h1>
                <p class="text-sm text-gray-500">Emitido em: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
            </div>
            <div class="no-print">
                <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Imprimir Extrato / PDF
                </button>
                <a href="{{ route('dashboard') }}" class="ml-2 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg font-semibold hover:bg-gray-400 transition">
                    Voltar
                </a>
            </div>
        </div>

        <!-- Tabela de Dados -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-gray-700 uppercase text-xs tracking-wider">
                        <th class="p-3 border">Cliente</th>
                        <th class="p-3 border">Contacto / BI</th>
                        <th class="p-3 border">Capital (MT)</th>
                        <th class="p-3 border">Total a Pagar (MT)</th>
                        <th class="p-3 border">Saldo Devedor (MT)</th>
                        <th class="p-3 border">Vencimento</th>
                        <th class="p-3 border">Estado</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-200">
                    @php $totalGeralDividaCents = 0; @endphp
                    @foreach($clientes as $client)
                        @foreach($client->loans as $loan)
                            @php $totalGeralDividaCents += $loan->getCurrentBalanceCents(); @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 border font-medium text-gray-900">{{ $client->name }}</td>
                                <td class="p-3 border text-gray-600">
                                    {{ $client->cell_number }} <br>
                                    <span class="text-xs text-gray-400">{{ $client->bi_number }}</span>
                                </td>
                                <td class="p-3 border">{{ number_format($loan->principal, 2, ',', '.') }} MT</td>
                                <td class="p-3 border">{{ number_format($loan->balance, 2, ',', '.') }} MT</td>
                                <td class="p-3 border font-bold text-rose-600">{{ number_format($loan->balance, 2, ',', '.') }} MT</td>
                                <td class="p-3 border">{{ \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') }}</td>
                                <td class="p-3 border">
                                    @if($loan->balance <= 0)
                                        <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded font-semibold">Liquidado</span>
                                    @elseif(\Carbon\Carbon::parse($loan->due_date)->isPast())
                                        <span class="px-2 py-1 text-xs bg-rose-100 text-rose-800 rounded font-semibold">Em Atraso</span>
                                    @else
                                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded font-semibold">Ativo</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Rodapé / Totais -->
        <div class="mt-6 flex justify-end border-t pt-4">
            <div class="text-right">
                <p class="text-sm text-gray-500">Total Geral em Dívida no Sistema:</p>
                <p class="text-2xl font-bold text-rose-600">{{ number_format($totalGeralDividaCents / 100, 2, ',', '.') }} MT</p>
            </div>
        </div>
    </div>

</body>
</html>
#codigo fonte