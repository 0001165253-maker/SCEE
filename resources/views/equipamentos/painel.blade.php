@extends('layouts.app')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>📋 Painel de Equipamentos (Gerenciamento)</h2>
            <a href="/equipamentos/create" class="btn btn-success">➕ Adicionar Equipamento</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipamentos as $equipamento)
                    <tr>
                        <td>{{ $equipamento->id }}</td>
                        <td><strong>{{ $equipamento->nome }}</strong></td>
                        <td>{{ $equipamento->descricao }}</td>
                        <td>
                            @if($equipamento->status === 'Disponível')
                                <span class="status-disponivel">✓ Disponível</span>
                            @else
                                <span class="status-emprestado">✗ Emprestado</span>
                            @endif
                        </td>
                        <td class="actions">
                            @if($equipamento->status === 'Disponível')
                                <a href="/equipamentos/{{ $equipamento->id }}/emprestar" class="btn btn-primary">💼 Emprestar</a>
                                <a href="/equipamentos/{{ $equipamento->id }}/edit" class="btn btn-warning">✏️ Editar</a>
                                <form action="/equipamentos/{{ $equipamento->id }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza?')">🗑️ Excluir</button>
                                </form>
                            @else
                                <form action="/equipamentos/{{ $equipamento->id }}/devolver" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success">↩️ Devolver</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #7f8c8d;">Nenhum equipamento cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card" style="margin-top: 30px;">
        <h2>📊 Últimos Empréstimos Realizados</h2>
        
        @php
            $emprestimos = \App\Models\Emprestimo::whereNull('data_devolucao')->get();
        @endphp

        @if($emprestimos->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Equipamento</th>
                        <th>Requerente</th>
                        <th>Data do Empréstimo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($emprestimos as $emprestimo)
                        <tr>
                            <td>{{ $emprestimo->id }}</td>
                            <td>{{ $emprestimo->equipamento->nome }}</td>
                            <td>{{ $emprestimo->nome_requerente }}</td>
                            <td>{{ $emprestimo->data_emprestimo->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center; color: #7f8c8d; padding: 20px;">Nenhum empréstimo em aberto.</p>
        @endif
    </div>
@endsection