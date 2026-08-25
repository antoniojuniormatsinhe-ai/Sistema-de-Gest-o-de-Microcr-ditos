<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PagamentoController;
    use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

use App\Http\Controllers\ReportController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aqui estão registadas todas as rotas do teu sistema de gestão de microcrédito.
|
*/

// As rotas de autenticação do Breeze (Login, Registo, Password, etc.)
require __DIR__.'/auth.php';

// =========================================================================
// ZONA PROTEGIDA: O utilizador só acede a isto se fizer LOGIN com sucesso
// =========================================================================
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. Painel Principal / Dashboard (Abre logo na raiz após o login)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Gestão de Clientes
    Route::get('/clientes/criar', [ClientController::class, 'create'])->name('clientes.create');
    Route::post('/clientes', [ClientController::class, 'store'])->name('clientes.store');
    Route::get('/clientes/{id}', [ClientController::class, 'show'])->name('clientes.show');
    Route::get('/clientes/{id}/editar', [ClientController::class, 'edit'])->name('clientes.edit');
    Route::put('/clientes/{id}', [ClientController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{id}', [ClientController::class, 'destroy'])->name('clientes.destroy');
    Route::get('/clientes/{id}/imprimir', [ClientController::class, 'print'])->name('clientes.print');
    Route::put('/clientes/{id}/redefinir-senha', [ClientController::class, 'redefinirSenha'])->name('clientes.redefinirSenha');

    // 3. Gestão de Empréstimos
    Route::get('/emprestimos/criar', [LoanController::class, 'create'])->name('emprestimos.create');
    Route::post('/emprestimos', [LoanController::class, 'store'])->name('emprestimos.store');
    Route::get('/emprestimos/{id}/editar', [LoanController::class, 'edit'])->name('emprestimos.edit');
    Route::put('/emprestimos/{id}', [LoanController::class, 'update'])->name('emprestimos.update');
    Route::delete('/emprestimos/{emprestimo}', [App\Http\Controllers\LoanController::class, 'destroy'])->name('emprestimos.destroy');

    // 4. Registo de Pagamentos
    Route::post('/pagamentos', [TransactionController::class, 'store'])->name('pagamentos.store');

    // 5. Perfil do Utilizador (Definições da conta do gestor)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    

Route::post('/pagamentos', [PagamentoController::class, 'store'])->name('pagamentos.store');
    
Route::get('/relatorio-geral', [ReportController::class, 'geral'])->middleware(['auth'])->name('relatorio.geral');




    

});