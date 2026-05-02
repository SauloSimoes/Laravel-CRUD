<?php

namespace App\Http\Controllers\Admin;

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
        
        $dados['publicado'] = isset($dados['publicado']) ? 'sim' : 'nao';        
        $dados['imagem'] = ''; 
        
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
        $dados = $request->all();
        $dados['publicado'] = isset($dados['publicado']) ? 'sim' : 'nao';
        $dados['imagem'] = ''; 

        Curso::find($id)->update($dados);

        return redirect()->route('admin.cursos');
    }

    public function excluir($id)
    {
        $curso = Curso::find($id);
        $curso->delete();
        
        return redirect()->route('admin.cursos');
    }
}