<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Extrato Geral de Creditos</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 11px; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        .muted { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th { background: #e5e7eb; }
        th, td { border: 1px solid #d1d5d9; padding: 6px; text-align: left; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h1>Extrato Geral de Creditos</h1>
    <p class="muted">Emitido em {{ $emitidoEm->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Contacto</th>
                <th>Empréstimo</th>
                <th class="right">Capital</th>
                <th class="right">Total</th>
                <th class="right">Saldo</th>
                <th>Vencimento</th>
            </tr>
        </thead>
        <tbody>
            @php $totalCents = 0; @endphp
            @foreach ($clientes as $cliente)
                @foreach ($cliente->loans as $loan)
                    @php $totalCents += $loan->getCurrentBalanceCents(); @endphp
                    <tr>
                        <td>{{ $cliente->name }}</td>
                        <td>{{ $cliente->cell_number }}</td>
                        <td>#{{ $loan->id }}</td>
                        <td class="right">{{ number_format($loan->principal, 2, ',', ' ') }}</td>
                        <td class="right">{{ number_format($loan->total_amount, 2, ',', ' ') }}</td>
                        <td class="right">{{ number_format($loan->balance, 2, ',', ' ') }}</td>
                        <td>{{ \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <p class="right"><strong>Total em dívida: {{ number_format($totalCents / 100, 2, ',', ' ') }} MT</strong></p>
</body>
</html>
