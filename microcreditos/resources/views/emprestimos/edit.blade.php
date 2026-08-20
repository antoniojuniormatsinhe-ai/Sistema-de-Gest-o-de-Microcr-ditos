<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empréstimo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen py-10">

    <div class="max-w-2xl mx-auto px-4">
        
        <!-- Botão Voltar -->
        <div class="mb-6">
            <a href="{{ route('clientes.show', $loan->client_id) }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                <span>&larr;</span> Voltar ao Perfil do Cliente
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">✏️ Editar Empréstimo</h2>
            
            <form action="{{ route('emprestimos.update', $loan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Campo do Cliente (Bloqueado) -->
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cliente</label>
                    <input type="text" value="{{ $loan->client->name }}" disabled class="w-full border border-gray-300 rounded-md py-2 px-3 bg-gray-100 text-gray-600 cursor-not-allowed">
                    <p class="text-xs text-gray-500 mt-1">Não é possível trocar o cliente de um empréstimo já criado.</p>
                </div>

                <!-- Campo do Capital -->
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Capital Emprestado (Sem Juros)</label>
                    <div class="relative">
                        <input type="number" step="0.01" name="principal" value="{{ $loan->principal }}" required class="w-full border border-gray-300 rounded-md py-2 pl-3 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">MT</span>
                        </div>
                    </div>
                    <p class="text-xs text-blue-600 mt-1">Ao alterar o capital, o sistema recalculará automaticamente os 30% de juros e o saldo devedor.</p>
                </div>

                <!-- Campo da Data Limite -->
                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data Limite de Pagamento</label>
                    <input type="date" name="due_date" value="{{ \Carbon\Carbon::parse($loan->due_date)->format('Y-m-d') }}" required class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Botões -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('clientes.show', $loan->client_id) }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50 font-medium">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 font-medium shadow-sm">Guardar Alterações</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>