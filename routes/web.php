<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\EmprestimoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rotas de Autenticação
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// Rotas de Equipamentos
Route::get('/painel', [EquipamentoController::class, 'index'])->name('equipamentos.painel');
Route::get('/equipamentos/create', [EquipamentoController::class, 'create'])->name('equipamentos.create');
Route::post('/equipamentos', [EquipamentoController::class, 'store'])->name('equipamentos.store');
Route::get('/equipamentos/{equipamento}/edit', [EquipamentoController::class, 'edit'])->name('equipamentos.edit');
Route::put('/equipamentos/{equipamento}', [EquipamentoController::class, 'update'])->name('equipamentos.update');
Route::delete('/equipamentos/{equipamento}', [EquipamentoController::class, 'destroy'])->name('equipamentos.destroy');

// Rotas de Empréstimos
Route::get('/equipamentos/{equipamento}/emprestar', [EquipamentoController::class, 'emprestar'])->name('equipamentos.emprestar');
Route::post('/equipamentos/{equipamento}/registrar-emprestimo', [EquipamentoController::class, 'registrarEmprestimo'])->name('equipamentos.registrarEmprestimo');
Route::post('/equipamentos/{equipamento}/devolver', [EquipamentoController::class, 'devolver'])->name('equipamentos.devolver');

// Rotas de Histórico
Route::get('/emprestimos', [EmprestimoController::class, 'index'])->name('emprestimos.index');