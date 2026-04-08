<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('login', $request->login)
                    ->where('password', $request->password)
                    ->first();

        if ($user) {
            session(['user_id' => $user->id, 'user_name' => $user->name]);
            return redirect('/painel');
        }

        return back()->with('error', 'Usuário ou senha inválidos.');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}