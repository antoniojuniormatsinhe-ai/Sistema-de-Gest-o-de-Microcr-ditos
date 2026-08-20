<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente - {{ $cliente->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans py-10">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg border border-gray-200">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Editar Cliente</h1>
            <p class="text-sm text-gray-500">Altere os dados de {{ $cliente->name }}.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT') 
            
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nome Completo</label>
                <input type="text" name="name" id="name" value="{{ old('name', $cliente->name) }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="bi_number" class="block text-sm font-semibold text-gray-700 mb-1">Número do BI</label>
                    <input type="text" name="bi_number" id="bi_number" value="{{ old('bi_number', $cliente->bi_number) }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label for="cell_number" class="block text-sm font-semibold text-gray-700 mb-1">Celular Principal</label>
                    <input type="text" name="cell_number" id="cell_number" value="{{ old('cell_number', $cliente->cell_number) }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label for="cell_number2" class="block text-sm font-semibold text-gray-700 mb-1">Segundo Celular <span class="font-normal text-gray-400">(Opcional)</span></label>
                    <input type="text" name="cell_number2" id="cell_number2" value="{{ old('cell_number2', $cliente->cell_number2) }}" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div>
                <label for="residence" class="block text-sm font-semibold text-gray-700 mb-1">Residência</label>
                <input type="text" name="residence" id="residence" value="{{ old('residence', $cliente->residence) }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <!-- Gestão de Documento / Foto na Edição com Modal -->
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Cópia do BI / Documento</label>
                
                @if($cliente->bi_document)
                    <div class="mb-3">
                        <span class="text-xs text-gray-500 block mb-1">Documento atual:</span>
                        
                        @php
                            $extensao = pathinfo($cliente->bi_document, PATHINFO_EXTENSION);
                        @endphp

                        @if(in_array(strtolower($extensao), ['jpg', 'jpeg', 'png']))
                            <div onclick="abrirModal('{{ asset($cliente->bi_document) }}')" class="cursor-pointer inline-block group">
                                <img src="{{ asset($cliente->bi_document) }}" alt="BI Atual" class="w-20 h-20 object-cover rounded-md border shadow-sm group-hover:opacity-90 transition-opacity">
                            </div>
                            <span class="text-[10px] text-gray-400 block mt-1">Clique na imagem para ampliar no ecrã.</span>
                        @else
                            <a href="{{ asset($cliente->bi_document) }}" target="_blank" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium text-xs bg-white px-3 py-2 rounded border border-blue-100 shadow-sm">
                                📄 Ver Documento PDF Atual
                            </a>
                        @endif
                    </div>
                @endif

                <input type="file" name="bi_document" id="bi_document" accept="image/*,.pdf"
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-md cursor-pointer">
                <p class="text-xs text-gray-400 mt-1">Se enviar um novo ficheiro, este substituirá o anterior.</p>
            </div>

            <div>
                <label for="guarantee" class="block text-sm font-semibold text-gray-700 mb-1">Garantia / Colateral</label>
                <textarea name="guarantee" id="guarantee" rows="3" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none resize-none">{{ old('guarantee', $cliente->guarantee) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('dashboard.index') }}" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 font-medium">Cancelar</a>
                <button type="submit" class="px-4 py-2 bg-yellow-500 rounded-md text-white font-medium hover:bg-yellow-600 focus:ring-2 focus:ring-yellow-400">Atualizar Cliente</button>
            </div>
        </form>
    </div>

    <!-- MODAL DE PREVISUALIZAÇÃO DE IMAGEM (LIGHTBOX) -->
    <div id="imageModal" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4 cursor-pointer" onclick="fecharModal()">
        <div class="relative max-w-3xl w-full flex justify-center" onclick="event.stopPropagation()">
            <img id="modalImage" src="" class="max-h-[85vh] rounded-lg shadow-2xl object-contain border-2 border-white/20">
            <button onclick="fecharModal()" class="absolute -top-10 right-0 text-white bg-black/60 hover:bg-red-600 rounded-full w-8 h-8 flex items-center justify-center font-bold text-lg transition-colors">&times;</button>
        </div>
    </div>

    <!-- SCRIPT DO MODAL -->
    <script>
        function abrirModal(url) {
            document.getElementById('modalImage').src = url;
            document.getElementById('imageModal').classList.remove('hidden');
        }
        function fecharModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }
    </script>

</body>
</html>