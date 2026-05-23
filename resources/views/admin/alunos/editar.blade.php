@extends('site')

@section('conteudo')

<div class="container">

    <h1>Editar Aluno</h1>

    <hr>

    <form action="{{ route('admin.alunos.atualizar', $aluno->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.alunos._form')

        <button class="btn btn-primary">

            Atualizar Dados

        </button>

        <a href="{{ route('admin.alunos') }}"
           class="btn btn-secondary">

            Voltar

        </a>

    </form>

</div>

@endsection