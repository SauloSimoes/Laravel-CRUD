<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';

    protected $fillable = [
        'titulo',
        'descricao',
        'imagem',
        'valor',
        'publicado',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
    ];

    // UM Curso possui MUITOS Alunos
    public function alunos()
    {
        return $this->hasMany(Aluno::class, 'id_curso');
    }
}