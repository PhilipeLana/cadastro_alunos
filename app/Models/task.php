<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Corrigido para os nomes da sua migration e incluído o aluno_id
    protected $fillable = ['titulo', 'concluida', 'aluno_id'];

    // Relacionamento (Dica: use letras minúsculas para o nome da função)
    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }
}