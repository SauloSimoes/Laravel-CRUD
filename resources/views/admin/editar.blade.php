@extends('site')

@section('titulo', 'Editar Curso')

@section('conteudo')
<div class="container">
    <h3 class="center">Editar {{ $curso->titulo }}</h3>

    <form action="{{ route('admin.cursos.atualizar', $curso->id) }}" method="post" enctype="multipart/form-data">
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

        @if(isset($curso->imagem) && $curso->imagem)
            <div class="input-field">
                <p>Imagem atual:</p>
                <img width="150" src="{{ asset($curso->imagem) }}" alt="{{ $curso->titulo }}" style="border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
            </div>
            <br>
        @endif

        <div class="file-field input-field">
            <div class="btn blue-grey">
                <span>Nova Imagem</span>
                <input type="file" name="imagem">
            </div>
            <div class="file-path-wrapper">
                <input class="file-path validate" type="text" placeholder="Selecione uma nova imagem se desejar alterá-la">
            </div>
        </div>
        <br>

        <button class="btn orange" type="submit">Atualizar</button>
        <a class="btn grey" href="{{ route('admin.cursos') }}">Cancelar</a>
    </form>
</div>
@endsection