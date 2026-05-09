@extends('site')

@section('titulo', 'Adicionar Curso')

@section('conteudo')
<div class="container">
    <h3 class="center">Adicionar Curso</h3>

    <form action="{{ route('admin.cursos.salvar') }}" 
      method="post"
      enctype="multipart/form-data">
        @csrf

        <div class="input-field">
            <input type="text" name="titulo" id="titulo" required>
            <label for="titulo">Título</label>
        </div>

        <div class="input-field">
            <input type="text" name="descricao" id="descricao" required>
            <label for="descricao">Descrição</label>
        </div>

        <div class="input-field">
            <input type="text" name="valor" id="valor" required>
            <label for="valor">Valor</label>
        </div>

        <p>
            <label>
                <input type="checkbox" name="publicado" />
                <span>Publicar?</span>
            </label>
        </p>
        <br>

        <div class="file-field input-field">
    <div class="btn">
        <span>Imagem</span>
        <input type="file" name="imagem">
    </div>

    <div class="file-path-wrapper">
        <input class="file-path validate" type="text">
    </div>
</div>

        <button class="btn blue" type="submit">Salvar</button>
    </form>
</div>
@endsection