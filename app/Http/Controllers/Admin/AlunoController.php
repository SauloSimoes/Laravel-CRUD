<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Aluno;
use App\Models\Curso;

class AlunoController extends Controller
{

    public function index()
    {
        $rows = Aluno::all();

        return view('admin.alunos.index', compact('rows'));
    }


    public function adicionar()
    {
        $cursos = Curso::all();

        return view('admin.alunos.adicionar', compact('cursos'));
    }


    public function salvar(Request $request)
    {
        $dados = $request->all();

        if($request->hasFile('imagem')){

            $imagem = $request->file('imagem');

            $nomeImagem = time() . '.' .
            $imagem->guessClientExtension();

            $imagem->move(
                public_path('uploads/alunos'),
                $nomeImagem
            );

            $dados['imagem'] =
            'uploads/alunos/' . $nomeImagem;
        }

        Aluno::create($dados);

        return redirect()->route('admin.alunos');
    }


    public function editar($id)
    {
        $aluno = Aluno::find($id);

        if(!$aluno)
            return redirect()->route('admin.alunos');

        $cursos = Curso::all();

        return view(
            'admin.alunos.editar',
            compact('aluno', 'cursos')
        );
    }


    public function atualizar(Request $request, $id)
    {
        $aluno = Aluno::find($id);

        $dados = $request->all();

        if($request->hasFile('imagem')){

            if(
                $aluno->imagem &&
                file_exists(public_path($aluno->imagem))
            ){
                unlink(public_path($aluno->imagem));
            }

            $imagem = $request->file('imagem');

            $nomeImagem = time() . '.' .
            $imagem->getClientOriginalExtension();

            $imagem->move(
                public_path('uploads/alunos'),
                $nomeImagem
            );

            $dados['imagem'] =
            'uploads/alunos/' . $nomeImagem;
        }

        $aluno->update($dados);

        return redirect()->route('admin.alunos');
    }


    public function excluir($id)
    {
        $aluno = Aluno::find($id);

        $aluno->delete();

        return redirect()->route('admin.alunos');
    }

}