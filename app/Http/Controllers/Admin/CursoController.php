<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Curso; 

class CursoController extends Controller
{
    public function index()
    {
        $rows = Curso::all();

        return view('admin.index', compact('rows'));
    }

    public function adicionar()
    {
        return view('admin.adicionar');
    }

  public function salvar(Request $request)
{
    $dados = $request->all();

    $dados['publicado'] = isset($dados['publicado']) 
        ? 'sim' 
        : 'não';

    if($request->hasFile('imagem')){

        $imagem = $request->file('imagem');

        $nomeImagem = time() . '.' . $imagem->getClientOriginalExtension();

        $imagem->move(public_path('uploads/cursos'), $nomeImagem);

        $dados['imagem'] = 'uploads/cursos/' . $nomeImagem;
    }

    Curso::create($dados);

    return redirect()->route('admin.cursos');
}
    public function editar($id)
    {
        $curso = Curso::find($id);
        if(!$curso)
             return redirect()->route('admin.cursos');
        
        return view('admin.editar', compact('curso'));
    }

    public function atualizar(Request $request, $id)
{
    $curso = Curso::find($id);

    $dados = $request->all();

    $dados['publicado'] = isset($dados['publicado'])
        ? 'sim'
        : 'não';

    if($request->hasFile('imagem')){

        if($curso->imagem && file_exists(public_path($curso->imagem))){
            unlink(public_path($curso->imagem));
        }

        $imagem = $request->file('imagem');

        $nomeImagem = time() . '.' . $imagem->getClientOriginalExtension();

        $imagem->move(public_path('uploads/cursos'), $nomeImagem);

        $dados['imagem'] = 'uploads/cursos/' . $nomeImagem;
    }

    $curso->update($dados);

    return redirect()->route('admin.cursos');
}

    public function excluir($id)
    {
        $curso = Curso::find($id);
        $curso->delete();
        
        return redirect()->route('admin.cursos');
    }
}