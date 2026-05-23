@extends('site')

@section('titulo', 'Adicionar Aluno')

@section('conteudo')
<div class="container">
    <h3 class="center">Adicionar Aluno</h3>

    <form action="{{ route('admin.alunos.salvar') }}" 
      method="post"
      enctype="multipart/form-data">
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
            <select name="id_curso" id="id_curso" required>
                <option value="" disabled selected>Escolha um curso...</option>
                @foreach($cursos as $curso)
                    <option value="{{ $curso->id }}">{{ $curso->titulo }}</option>
                @endforeach
            </select>
            <label>Curso Matriculado</label>
        </div>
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

        <button class="btn blue" type="submit">Salvar Aluno</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('select');
        var instances = M.FormSelect.init(elems);
    });
</script>
@endsection