<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Novo Cliente - Gestão Microcrédito</title>
    <!-- Importar o Tailwind CSS para o design -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans py-10">
    <!-- bem vindo fulano-->

    <!-- Caixa centralizada do formulário -->
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg border border-gray-200">
        
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Registar Cliente</h1>
            <p class="text-sm text-gray-500">Preencha os dados para o novo microcrédito.</p>
        </div>

        <!-- Mostrar mensagens de Sucesso -->
        @if(session('success'))
            <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Mostrar mensagens de Erro de Validação -->
        @if($errors->any())
            <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('clientes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <!-- Nome -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nome Completo</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Ex: Ataídes Rodrigues" required
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Número do BI -->
                <div>
                    <label for="bi_number" class="block text-sm font-semibold text-gray-700 mb-1">Número do BI</label>
                    <input type="text" name="bi_number" id="bi_number" value="{{ old('bi_number') }}" placeholder="Ex: 123456789M" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                </div>

                <!-- Celular -->
                <div>
                    <label for="cell_number" class="block text-sm font-semibold text-gray-700 mb-1">Número do Celular</label>
                    <input type="text" name="cell_number" id="cell_number" value="{{ old('cell_number') }}" placeholder="Ex: 84 123 4567" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                </div>
                
                <div class="md:col-span-2">
                    <label for="cell_number2" class="block text-sm font-semibold text-gray-700 mb-1">Segundo Número do Celular <span class="font-normal text-gray-400">(Opcional)</span></label>
                    <input type="text" name="cell_number2" id="cell_number2" value="{{ old('cell_number2') }}" placeholder="Ex: 84 123 4567"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                </div>
            </div>

            <!-- Residência -->
            <div>
                <label for="residence" class="block text-sm font-semibold text-gray-700 mb-1">Residência</label>
                <input type="text" name="residence" id="residence" value="{{ old('residence') }}" placeholder="Ex: Bairro Central..." required
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
            </div>

            <!-- Campo para Cópia do BI / Capturar Foto -->
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <label for="bi_document" class="block text-sm font-semibold text-gray-700 mb-1">Cópia do BI / Documento <span class="font-normal text-gray-400">(Opcional)</span></label>
                <input type="file" name="bi_document" id="bi_document" accept="image/*,.pdf"
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-md cursor-pointer">
                <p class="text-xs text-gray-400 mt-1">Tire uma foto direta com a câmara, escolha uma imagem da galeria ou PDF.</p>
            </div>

            <!-- Garantia -->
            <div>
                <label for="guarantee" class="block text-sm font-semibold text-gray-700 mb-1">Garantia / Colateral <span class="font-normal text-gray-400">(Opcional)</span></label>
                <textarea name="guarantee" id="guarantee" rows="3" placeholder="Ex: televisão, sofá, celular...."
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none">{{ old('guarantee') }}</textarea>
            </div>

            <!-- Botões -->
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('dashboard.index') }}" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded-md text-white font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    Guardar Cliente
                </button>
            </div>

        </form>
    </div>

</body>
</html>