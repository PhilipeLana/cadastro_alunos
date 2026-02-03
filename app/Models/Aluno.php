<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    //
    // Adicionando os campos permitidos conforme a imagem
    protected $fillable = [
        'nome',
        'email',
        'data_nascimento',
    ];
}
