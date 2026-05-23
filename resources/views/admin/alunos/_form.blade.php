<div class="mb-3">

    <label class="form-label">

        Nome do Aluno

    </label>

    <input type="text"
           name="nome"
           class="form-control"
           value="{{ $aluno->nome ?? '' }}"
           required>

</div>


<div class="mb-3">

    <label class="form-label">

        Celular

    </label>

    <input type="text"
           name="celular"
           class="form-control"
           value="{{ $aluno->celular ?? '' }}"
           required>

</div>


<div class="mb-3">

    <label class="form-label">

        Curso

    </label>

    <select name="id_curso"
            class="form-control"
            required>

        <option value="">

            Selecione um curso

        </option>

        @foreach($cursos as $curso)

            <option value="{{ $curso->id }}"

                @if(isset($aluno) && $aluno->id_curso == $curso->id)
                    selected
                @endif

            >

                {{ $curso->titulo }}

            </option>

        @endforeach

    </select>

</div>


<div class="mb-3">

    <label class="form-label">

        Imagem

    </label>

    <input type="file"
           name="imagem"
           class="form-control">

</div>


@if(isset($aluno) && $aluno->imagem)

<div class="mb-3">

    <label class="form-label">

        Imagem Atual

    </label>

    <br>

    <img src="{{ asset($aluno->imagem) }}"
         width="120"
         class="img-thumbnail">

</div>

@endif