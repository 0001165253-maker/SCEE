@extends('layouts.app')

@section('content')
    <div class="form-container">
        <h2>💼 Registrar Novo Empréstimo</h2>

        <div class="card" style="background-color: #ecf0f1; margin-bottom: 20px; padding: 15px;">
            <h3>📦 Resumo do Equipamento</h3>
            <p><strong>Nome:</strong> {{ $equipamento->nome }}</p>
            <p><strong>Descrição:</strong> {{ $equipamento->descricao }}</p>
            <p><strong>Status:</strong> <span class="status-disponivel">✓ Disponível</span></p>
        </div>

        <form action="/equipamentos/{{ $equipamento->id }}/registrar-emprestimo" method="POST">
            @csrf

            <div class="form-group">
                <label for="nome_requerente">Nome do Requerente (Quem vai pegar) *</label>
                <input 
                    type="text" 
                    id="nome_requerente" 
                    name="nome_requerente" 
                    placeholder="Ex: João Silva, Maria Santos"
                    value="{{ old('nome_requerente') }}"
                    required
                >
                @error('nome_requerente')
                    <span style="color: #e74c3c; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <p style="font-size: 12px; color: #7f8c8d; margin-bottom: 20px;">
                A data do empréstimo será registrada automaticamente como a data/hora atual.
            </p>

            <button type="submit" class="btn btn-success" style="width: 100%; margin-bottom: 10px;">✅ Registrar Empréstimo</button>
            <a href="/painel" class="btn btn-secondary" style="width: 100%; text-align: center;">Cancelar</a>
        </form>
    </div>
@endsection