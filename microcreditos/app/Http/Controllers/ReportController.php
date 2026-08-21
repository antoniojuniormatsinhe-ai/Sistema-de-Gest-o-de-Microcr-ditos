<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Auth; // <-- Adiciona esta linha

class ReportController extends Controller
{
    public function geral()
    {
        $userId = Auth::id();

        // Puxa apenas os clientes do gestor logado, com os respetivos empréstimos
        $clientes = Client::where('user_id', $userId)
            ->with(['loans' => function($query) {
                $query->orderBy('created_at', 'desc');
            }])
            ->get();

        return view('reports.geral', compact('clientes'));
    }
}