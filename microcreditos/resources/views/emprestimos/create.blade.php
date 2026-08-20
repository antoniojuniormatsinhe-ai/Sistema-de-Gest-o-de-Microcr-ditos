<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Empréstimo - Gestão Microcrédito</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg border border-gray-200">
        
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Conceder Empréstimo</h1>
            <p class="text-sm text-gray-500">Associe um valor e um prazo a um cliente existente.</p>
        </div>

        <!-- NOTA: A rota emprestimos.store será criada a seguir -->
        <form action="/emprestimos" method="POST" class="space-y-5">
            @csrf
            
            <!-- Selecionar Cliente -->
            <div>
                <label for="client_id" class="block text-sm font-semibold text-gray-700 mb-1">Selecione o Cliente</label>
                <select name="client_id" id="client_id" required
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled selected>Escolha um cliente da lista...</option>
                    <!-- O Laravel vai injetar os clientes aqui -->
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}">{{ $cliente->name }} (BI: {{ $cliente->bi_number }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Valor do Empréstimo (Capital) -->
            <div>
                <label for="principal" class="block text-sm font-semibold text-gray-700 mb-1">Valor Solicitado (MT)</label>
                <input type="number" step="0.01" name="principal" id="principal" placeholder="Ex: 5000" required
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Data de Validade -->
            <div>
                <label for="due_date" class="block text-sm font-semibold text-gray-700 mb-1">Data Limite de Pagamento</label>
                <input type="date" name="due_date" id="due_date" required
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Botões -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('dashboard.index') }}" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 font-medium">
                    Cancelar
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded-md text-white font-medium hover:bg-blue-700">
                    Gerar Empréstimo
                </button>
            </div>

        </form>
    </div>

</body>
</html>