{{-- 
    View de Edição de Autor Existente
    Utiliza o método HTTP PUT (@method('PUT')) para atualizar o registro no banco.
--}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Autor</h1>

    <form action="{{ route('autores.update', $autor->AUTCODIGO) }}" method="POST">
        @method('PUT')
        
        {{-- Inclui o formulário reutilizável já preenchido com os dados do autor --}}
        @include('autores._form')
        
        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('autores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
