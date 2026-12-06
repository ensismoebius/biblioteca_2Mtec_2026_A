{{-- 
    View de Cadastro de Novo Autor
    Encaminha os dados via método POST para a rota de armazenamento (store).
--}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Cadastrar Novo Autor</h1>

    <form action="{{ route('autores.store') }}" method="POST">
        {{-- Inclui o formulário reutilizável --}}
        @include('autores._form')
        
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="{{ route('autores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
