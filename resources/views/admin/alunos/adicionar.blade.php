@extends('site')

@section('conteudo')
<div class="container">
    <h3 class="center">Adicionar Aluno</h3>
    <hr>

    <form action="{{ route('admin.alunos.salvar') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="input-field">
            <input type="text" name="nome" id="nome" required>
            <label for="nome">Nome do Aluno</label>
        </div>

        <div class="input-field">
            <input type="text" name="celular" id="celular" required>
            <label for="celular">Celular</label>
        </div>

        <div class="input-field">
            <select name="id_curso" id="id_curso">
                <option value="" disabled selected>Escolha um curso...</option>
                @foreach($cursos as $curso)
                    <option value="{{ $curso->id }}">{{ $curso->titulo }}</option>
                @endforeach
            </select>
            <label>Curso Matriculado</label>
        </div>

        <div class="file-field input-field">
            <div class="btn blue">
                <span>Imagem</span>
                <input type="file" name="imagem">
            </div>
            <div class="file-path-wrapper">
                <input class="file-path validate" type="text">
            </div>
        </div>

        <br>

        <button class="btn green" type="submit">
            Salvar Aluno
        </button>
        
        <a href="{{ route('admin.alunos') }}" class="btn grey">
            Voltar
        </a>
    </form>
</div>
@endsection