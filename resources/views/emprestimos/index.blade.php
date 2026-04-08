@extends('layouts.app')

@section('content')
    <div class="card">
        <h2>📊 Histórico de Empréstimos em Aberto</h2>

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

        <div style="margin-top: 20px;">
            <a href="/painel" class="btn btn-primary">← Voltar ao Painel</a>
        </div>
    </div>
@endsection