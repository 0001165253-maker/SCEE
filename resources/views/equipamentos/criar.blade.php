@extends('layouts.app')

@section('content')
    <div class="form-container">
        <h2>➕ Adicionar Novo Equipamento</h2>

        <form action="/equipamentos" method="POST">
            @csrf

            <div class="form-group">
                <label for="nome">Nome do Equipamento *</label>
                <input 
                    type="text" 
                    id="nome" 
                    name="nome" 
                    placeholder="Ex: Notebook A1, Projetor B2" 
                    value="{{ old('nome') }}"
                    required
                >
                @error('nome')
                    <span style="color: #e74c3c; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="descricao">Descrição (Opcional)</label>
                <textarea 
                    id="descricao" 
                    name="descricao" 
                    placeholder="Ex: Kit Arduino, processador i5, 8GB RAM..."
                >{{ old('descricao') }}</textarea>
                @error('descricao')
                    <span style="color: #e74c3c; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <p style="font-size: 12px; color: #7f8c8d; margin-bottom: 20px;">
                * Status "Disponível" será definido automaticamente
            </p>

            <button type="submit" class="btn btn-success" style="width: 100%; margin-bottom: 10px;">💾 Salvar Equipamento</button>
            <a href="/painel" class="btn btn-secondary" style="width: 100%; text-align: center;">Cancelar</a>
        </form>
    </div>
@endsection