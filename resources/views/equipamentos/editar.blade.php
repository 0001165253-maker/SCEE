@extends('layouts.app')

@section('content')
    <div class="form-container">
        <h2>✏️ Editar Equipamento</h2>

        <form action="/equipamentos/{{ $equipamento->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nome">Nome do Equipamento *</label>
                <input 
                    type="text" 
                    id="nome" 
                    name="nome" 
                    value="{{ $equipamento->nome }}"
                    required
                >
                @error('nome')
                    <span style="color: #e74c3c; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea 
                    id="descricao" 
                    name="descricao"
                    required
                >{{ $equipamento->descricao }}</textarea>
                @error('descricao')
                    <span style="color: #e74c3c; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;">💾 Salvar Alterações</button>
            <a href="/painel" class="btn btn-secondary" style="width: 100%; text-align: center;">Cancelar</a>
        </form>
    </div>
@endsection