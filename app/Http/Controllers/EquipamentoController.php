<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\Emprestimo;
use Illuminate\Http\Request;

class EquipamentoController extends Controller
{
    public function index()
    {
        if (!session('user_id')) {
            return redirect('/');
        }

        $equipamentos = Equipamento::all();
        return view('equipamentos.painel', compact('equipamentos'));
    }

    public function create()
    {
        if (!session('user_id')) {
            return redirect('/');
        }

        return view('equipamentos.criar');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'descricao' => 'required|string',
        ]);

        Equipamento::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'status' => 'Disponível',
        ]);

        return redirect('/painel')->with('success', 'Equipamento adicionado com sucesso!');
    }

    public function edit(Equipamento $equipamento)
    {
        if (!session('user_id')) {
            return redirect('/');
        }

        return view('equipamentos.editar', compact('equipamento'));
    }

    public function update(Request $request, Equipamento $equipamento)
    {
        $request->validate([
            'nome' => 'required|string',
            'descricao' => 'required|string',
        ]);

        $equipamento->update([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
        ]);

        return redirect('/painel')->with('success', 'Equipamento atualizado com sucesso!');
    }

    public function destroy(Equipamento $equipamento)
    {
        $equipamento->delete();
        return redirect('/painel')->with('success', 'Equipamento deletado com sucesso!');
    }

    public function emprestar(Equipamento $equipamento)
    {
        if (!session('user_id')) {
            return redirect('/');
        }

        return view('emprestimos.emprestar', compact('equipamento'));
    }

    public function registrarEmprestimo(Request $request, Equipamento $equipamento)
    {
        $request->validate([
            'nome_requerente' => 'required|string',
        ]);

        Emprestimo::create([
            'equipamento_id' => $equipamento->id,
            'nome_requerente' => $request->nome_requerente,
            'data_emprestimo' => now(),
        ]);

        $equipamento->update(['status' => 'Emprestado']);

        return redirect('/painel')->with('success', 'Equipamento emprestado com sucesso!');
    }

    public function devolver(Equipamento $equipamento)
    {
        $emprestimo = Emprestimo::where('equipamento_id', $equipamento->id)
                                ->whereNull('data_devolucao')
                                ->first();

        if ($emprestimo) {
            $emprestimo->update(['data_devolucao' => now()]);
        }

        $equipamento->update(['status' => 'Disponível']);

        return redirect('/painel')->with('success', 'Equipamento devolvido com sucesso!');
    }
}