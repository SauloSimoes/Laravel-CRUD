@extends('site')

@section('conteudo')

<div class="container">

    <h1>Lista de Alunos</h1>

    <hr>

    <a href="{{ route('admin.alunos.adicionar') }}"
       class="btn btn-success">

        Novo Aluno

    </a>

    <br><br>

    <table class="table table-bordered table-hover">

        <thead>

            <tr>

                <th>ID</th>
                <th>Nome</th>
                <th>Celular</th>
                <th>Imagem</th>
                <th>Curso</th>
                <th width="180">Ações</th>

            </tr>

        </thead>

        <tbody>

            @foreach($rows as $aluno)

            <tr>

                <td>{{ $aluno->id }}</td>

                <td>{{ $aluno->nome }}</td>

                <td>{{ $aluno->celular }}</td>

                <td>

                    @if($aluno->imagem)

                        <img src="{{ asset($aluno->imagem) }}"
                             width="80"
                             class="img-thumbnail">

                    @endif

                </td>

                <td>

                    {{ $aluno->curso->titulo ?? '' }}

                </td>

                <td>

                    <a href="{{ route('admin.alunos.editar', $aluno->id) }}"
                       class="btn btn-primary btn-sm">

                        Editar

                    </a>

                    <a href="{{ route('admin.alunos.excluir', $aluno->id) }}"
                       class="btn btn-danger btn-sm">

                        Excluir

                    </a>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection