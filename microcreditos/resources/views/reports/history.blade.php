@extends('layouts.app')

@section('title', 'Histórico de Pagamentos')

@section('content')
<main class="report-page max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Histórico de Pagamentos</h1>
            <p class="text-sm text-slate-500">Todas as transações dos seus clientes.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            Voltar ao painel
        </a>
    </div>

    <div class="report-card bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-3 text-left">Data</th>
                        <th class="px-5 py-3 text-left">Cliente</th>
                        <th class="px-5 py-3 text-left">Empréstimo</th>
                        <th class="px-5 py-3 text-right">Valor</th>
                        <th class="px-5 py-3 text-right">Recibo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td class="px-5 py-4 text-slate-700">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $transaction->loan->client->name }}</td>
                            <td class="px-5 py-4 text-slate-600">#{{ $transaction->loan_id }}</td>
                            <td class="px-5 py-4 text-right font-bold text-emerald-600">
                                {{ number_format($transaction->amount, 2, ',', ' ') }} MT
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('pagamentos.receipt', $transaction->id) }}"
                                    class="inline-flex rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                                    Baixar PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Nenhum pagamento registado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transactions->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $transactions->links() }}</div>
        @endif
    </div>
</main>
@endsection
