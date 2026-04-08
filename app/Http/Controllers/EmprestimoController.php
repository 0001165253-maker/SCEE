<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    public function index()
    {
        if (!session('user_id')) {
            return redirect('/');
        }

        $emprestimos = Emprestimo::where('data_devolucao', null)->get();
        return view('emprestimos.index', compact('emprestimos'));
    }
}