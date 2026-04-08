@extends('layouts.app')

@section('content')
    <div class="form-container" style="max-width: 400px; margin-top: 50px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2>📦 SCEE</h2>
            <p>Sistema de Empréstimo de Equipamentos</p>
        </div>

        <h3 style="margin-bottom: 20px; text-align: center;">Área de Login</h3>

        <form action="/login" method="POST">
            @csrf

            <div class="form-group">
                <label for="login">Usuário/Login</label>
                <input type="text" id="login" name="login" placeholder="Digite seu usuário ou e-mail" required>
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <button type="submit" class="btn btn-primary" style="width: 100%;">ENTRAR</button>

            <p style="margin-top: 20px; text-align: center; font-size: 12px; color: #7f8c8d;">
                <strong>Dados de Testes:</strong><br>
                admin / 123<br>
                prof / qwer
            </p>
        </form>
    </div>
@endsection