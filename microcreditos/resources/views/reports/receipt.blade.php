<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Pagamento #{{ $transaction->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 13px; }
        .receipt { max-width: 680px; margin: 30px auto; border: 1px solid #d1d5db; padding: 28px; }
        h1 { margin: 0 0 5px; font-size: 22px; }
        .muted { color: #6b7280; }
        .amount { margin: 24px 0; padding: 18px; background: #ecfdf5; color: #047857; font-size: 22px; font-weight: bold; }
        .row { padding: 9px 0; border-bottom: 1px solid #e5e7eb; }
        .label { display: inline-block; width: 170px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="receipt">
        <h1>Recibo de Pagamento</h1>
        <p class="muted">Recibo #{{ $transaction->id }} · Emitido em {{ $emitidoEm->format('d/m/Y H:i') }}</p>
        <div class="amount">{{ number_format($transaction->amount, 2, ',', ' ') }} MT</div>
        <div class="row"><span class="label">Cliente</span>{{ $transaction->loan->client->name }}</div>
        <div class="row"><span class="label">Referência do empréstimo</span>#{{ $transaction->loan_id }}</div>
        <div class="row"><span class="label">Data do pagamento</span>{{ $transaction->created_at->format('d/m/Y H:i') }}</div>
    </div>
</body>
</html>
