<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // 1. Validação (incluindo validação do ficheiro)
    $validadeData = $request->validate([
        'name' => 'required|string|max:255',
        'bi_number' => 'required|unique:clients,bi_number',
        'cell_number' => 'required|string',
        'cell_number2' => 'required|string',
        'residence' => 'required|string',
        'guarantee' => 'nullable|string',
        'bi_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048' // Máx 2MB
    ]);

    // 2. Se o utilizador enviou um documento, processamos o upload
    if ($request->hasFile('bi_document')) {
        // Guarda o ficheiro na pasta 'storage/app/public/clients'
        $path = $request->file('bi_document')->store('clients', 'public');
        $validadeData['bi_document'] = $path; // Substitui o ficheiro pelo caminho em texto para a BD
    }

    // 3. Injeta o ID do utilizador logado
    $validadeData['user_id'] = Auth::id(); 

    // 4. Cria o cliente
    Client::create($validadeData);

    return redirect()->route('dashboard.index')->with('success', 'Cliente e documento registados com sucesso!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Vai buscar o cliente pelo ID e traz também todo o histórico de empréstimos dele
        $cliente = \App\Models\Client::with('loans')->findOrFail($id);
        
        // Manda os dados para uma nova página que vamos criar a seguir
        return view('Clientes.show', ['cliente' => $cliente]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cliente = \App\Models\Client::findOrFail($id);
        return view('Clientes.edit', ['cliente' => $cliente]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'bi_number' => 'required|string|unique:clients,bi_number,' . $id,
            'cell_number' => 'required|string',
            'residence' => 'required|string',
            'guarantee' => 'nullable|string',
        ]);

        $cliente = \App\Models\Client::findOrFail($id);
        $cliente->update($validatedData);

        return redirect()->route('dashboard.index')->with('success', 'Os dados do cliente foram atualizados!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cliente = \App\Models\Client::findOrFail($id);
        
        // Apaga todos os empréstimos associados a este cliente antes de apagar o cliente (para não deixar dados "órfãos" na base de dados)
        $cliente->loans()->delete(); 
        
        // Apaga o cliente
        $cliente->delete();

        return redirect()->route('dashboard.index')->with('success', 'Cliente excluído com sucesso.');
    }

    // 4. Gera a página otimizada para impressão
    public function print(string $id)
    {
        // Vai buscar o cliente e as respetivas dívidas
        $cliente = \App\Models\Client::with('loans')->findOrFail($id);
        
        return view('Clientes.print', ['cliente' => $cliente]);
    }
}
