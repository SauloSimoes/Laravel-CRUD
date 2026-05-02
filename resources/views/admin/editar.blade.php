@extends('site')

@section('titulo', 'Editar Curso')

@section('conteudo')
<div class="container">
    <h3 class="center">Editar {{ $curso->titulo }}</h3>

    <form action="{{ route('admin.cursos.atualizar', $curso->id) }}" method="post">
        @csrf
        
        @method('put')

        <div class="input-field">
            <input type="text" name="titulo" id="titulo" value="{{ $curso->titulo }}" required>
            <label for="titulo">Título</label>
        </div>

        <div class="input-field">
            <input type="text" name="descricao" id="descricao" value="{{ $curso->descricao }}" required>
            <label for="descricao">Descrição</label>
        </div>

        <div class="input-field">
            <input type="text" name="valor" id="valor" value="{{ $curso->valor }}" required>
            <label for="valor">Valor</label>
        </div>

        <p>
            <label>
                <input type="checkbox" name="publicado" {{ $curso->publicado == 'sim' ? 'checked' : '' }} />
                <span>Publicar?</span>
            </label>
        </p>
        <br>

        <button class="btn orange" type="submit">Atualizar</button>
        <a class="btn grey" href="{{ route('admin.cursos') }}">Cancelar</a>
    </form>
</div>
@endsection