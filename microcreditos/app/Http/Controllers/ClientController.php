<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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
        // 1. Validação dos dados com verificação de duplicados e mensagens amigáveis
        $validatedData = $request->validate([
            'name'         => 'required|string|max:255',
            'bi_number'    => ['required', 'string', 'max:255', 'unique:clients,bi_number'],
            'cell_number'  => ['required', 'string', 'max:20', 'unique:clients,cell_number'],
            'cell_number2' => ['nullable', 'string', 'max:20', 'unique:clients,cell_number2'],
            'residence'    => 'required|string',
            'guarantee'    => 'nullable|string',
            'bi_document'  => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'whatsapp_reminder_consent' => 'nullable|boolean',
        ], [
            // Mensagens personalizadas para o utilizador
            'bi_number.unique'    => 'Este número de BI já está registado no sistema.',
            'bi_number.required'  => 'O número de BI é obrigatório.',
            'cell_number.unique'  => 'Este número de telefone principal já pertence a outro cliente.',
            'cell_number.required'=> 'O número de telefone principal é obrigatório.'
        ]);

        // 2. Processa o upload diretamente para a pasta htdocs/clients
        if ($request->hasFile('bi_document')) {
            $file = $request->file('bi_document');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Como o Laravel está na pasta 'core', subimos um nível para alcançar a 'htdocs/clients'
            $destino = base_path('../clients');
            
            // Se a pasta clients estiver mesmo dentro de htdocs e core for subpasta:
            if (!file_exists($destino)) {
                mkdir($destino, 0755, true);
            }

            $file->move($destino, $filename);
            
            $validatedData['bi_document'] = 'clients/' . $filename;
        }

        // 3. Injeta o ID do utilizador logado
        $validatedData['user_id'] = Auth::id(); 
        $validatedData['whatsapp_reminder_consent'] = $request->boolean('whatsapp_reminder_consent');
        $validatedData['whatsapp_reminder_consent_at'] = $validatedData['whatsapp_reminder_consent'] ? now() : null;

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
        $cliente = \App\Models\Client::with([
            'loans' => fn ($query) => $query
                ->select(['id', 'client_id', 'principal', 'total_amount', 'balance', 'due_date', 'created_at', 'status'])
                ->with('transactions:id,loan_id,amount,created_at'),
        ])->findOrFail($id);
        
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
            'bi_number' => ['required', 'string', 'max:255', Rule::unique('clients', 'bi_number')->ignore($id)],
            'cell_number' => ['required', 'string', 'max:20', Rule::unique('clients', 'cell_number')->ignore($id)],
            'cell_number2' => ['nullable', 'string', 'max:20', Rule::unique('clients', 'cell_number2')->ignore($id)],
            'residence' => 'required|string',
            'guarantee' => 'nullable|string',
            'bi_document' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'whatsapp_reminder_consent' => 'nullable|boolean',
        ]);

        $cliente = \App\Models\Client::findOrFail($id);
        $consentimentoAtivo = $request->boolean('whatsapp_reminder_consent');
        $validatedData['whatsapp_reminder_consent'] = $consentimentoAtivo;
        $validatedData['whatsapp_reminder_consent_at'] = $consentimentoAtivo
            ? ($cliente->whatsapp_reminder_consent_at ?? now())
            : null;

        // 2. Se enviou um novo documento, substitui o antigo
        if ($request->hasFile('bi_document')) {
            // Apaga o documento antigo se existir no servidor
            if ($cliente->bi_document) {
                $caminhoAntigo = base_path('../' . $cliente->bi_document);
                if (file_exists($caminhoAntigo)) {
                    @unlink($caminhoAntigo);
                }
            }

            $file = $request->file('bi_document');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Move o novo ficheiro para a pasta htdocs/clients
            $destino = base_path('../clients');
            if (!file_exists($destino)) {
                mkdir($destino, 0755, true);
            }

            $file->move($destino, $filename);
            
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
        if ($cliente->bi_document) {
            $caminhoAntigo = base_path('../' . $cliente->bi_document);
            if (file_exists($caminhoAntigo)) {
                @unlink($caminhoAntigo);
            }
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
        $cliente = \App\Models\Client::with([
            'loans:id,client_id,principal,total_amount,balance,due_date,status,created_at',
        ])->findOrFail($id);
        
        return view('Clientes.print', ['cliente' => $cliente]);
    }

    
}