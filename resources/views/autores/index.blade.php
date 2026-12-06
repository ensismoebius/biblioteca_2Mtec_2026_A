{{-- 
    View de Listagem de Autores
    Exibe os registros em formato de tabela (<x-tabela>), contagem de livros associados 
    e ações de edição/exclusão com alerta de confirmação.
--}}

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Lista de Autores</h1>
        <a href="{{ route('autores.create') }}" class="btn btn-primary">Novo Autor</a>
    </div>

    {{-- Alerta de sucesso após operações de CRUD --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Verifica se a coleção de autores está vazia (Estado Vazio Amigável) --}}
    @if($autores->isEmpty())
        <div class="alert alert-info">Nhum autor cadastrado até o momento.</div>
    @else
        <x-tabela>
            <x-slot name="head">
                <tr>
                    <th>Código</th>
                    <th>Nome</th>
                    <th>Pseudônimo</th>
                    <th>País</th>
                    <th>Qtd. Livros</th>
                    <th>Ações</th>
                </tr>
            </x-slot>
            <x-slot name="body">
                @foreach($autores as $autor)
                    <tr>
                        <td>{{ $autor->AUTCODIGO }}</td>
                        <td>{{ $autor->AUTNOME }}</td>
                        <td>{{ $autor->AUTPSEUDONIMO ?? '-' }}</td>
                        <td>{{ $autor->AUTPAISNASC ?? '-' }}</td>
                        <td>{{ $autor->livros_count ?? 0 }}</td>
                        <td>
                            {{-- Botão de Edição --}}
                            <a href="{{ route('autores.edit', $autor->AUTCODIGO) }}" class="btn btn-sm btn-warning">Editar</a>
                            
                            {{-- Formulário de Exclusão com Confirmação JavaScript --}}
                            <form action="{{ route('autores.destroy', $autor->AUTCODIGO) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Tem certeza que deseja excluir este autor?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </x-slot>
        </x-tabela>
    @endif
</div>
@endsection
