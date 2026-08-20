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
        // 1. Validação dos dados
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'bi_number' => 'required|unique:clients,bi_number',
            'cell_number' => 'required|string',
            'cell_number2' => 'nullable|string',
            'residence' => 'required|string',
            'guarantee' => 'nullable|string',
            'bi_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048' // Máx 2MB
        ]);

        // 2. Processa o upload diretamente para a pasta pública (evita erros 403 no alojamento)
        if ($request->hasFile('bi_document')) {
            $file = $request->file('bi_document');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Move o ficheiro para 'public/clients'
            $file->move(public_path('clients'), $filename);
            
            $validatedData['bi_document'] = 'clients/' . $filename;
        }

        // 3. Injeta o ID do utilizador logado
        $validatedData['user_id'] = Auth::id(); 

        // 4. Cria o cliente
        Client::create($validatedData);

        return redirect()->route('dashboard.index')->with('success', 'Cliente e documento registados com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Vai buscar o cliente pelo ID e traz também todo o histórico de empréstimos dele
        $cliente = \App\Models\Client::with('loans')->findOrFail($id);
        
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
        // 1. Validação dos dados de edição
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'bi_number' => 'required|string|unique:clients,bi_number,' . $id,
            'cell_number' => 'required|string',
            'cell_number2' => 'nullable|string',
            'residence' => 'required|string',
            'guarantee' => 'nullable|string',
            'bi_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048'
        ]);

        $cliente = \App\Models\Client::findOrFail($id);

        // 2. Se enviou um novo documento, substitui o antigo
        if ($request->hasFile('bi_document')) {
            // Apaga o documento antigo se existir na pasta pública
            if ($cliente->bi_document && file_exists(public_path($cliente->bi_document))) {
                @unlink(public_path($cliente->bi_document));
            }

            $file = $request->file('bi_document');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Move o novo ficheiro para 'public/clients'
            $file->move(public_path('clients'), $filename);
            
            $validatedData['bi_document'] = 'clients/' . $filename;
        }

        // 3. Atualiza os dados do cliente
        $cliente->update($validatedData);

        return redirect()->route('dashboard.index')->with('success', 'Os dados do cliente foram atualizados!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cliente = \App\Models\Client::findOrFail($id);
        
        // Apaga todos os empréstimos associados a este cliente
        $cliente->loans()->delete(); 
        
        // Apaga o documento associado se existir fisicamente
        if ($cliente->bi_document && file_exists(public_path($cliente->bi_document))) {
            @unlink(public_path($cliente->bi_document));
        }

        // Apaga o cliente
        $cliente->delete();

        return redirect()->route('dashboard.index')->with('success', 'Cliente excluído com sucesso.');
    }

    /**
     * Gera a página otimizada para impressão.
     */
    public function print(string $id)
    {
        $cliente = \App\Models\Client::with('loans')->findOrFail($id);
        
        return view('Clientes.print', ['cliente' => $cliente]);
    }
}
