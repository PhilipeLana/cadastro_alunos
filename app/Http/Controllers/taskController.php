<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Aluno;
use Illuminate\Http\Request; // Importação essencial para o formulário funcionar

class TaskController extends Controller
{
    /**
     * Exibe o formulário para criar uma tarefa para um aluno específico.
     */
    public function create(Aluno $aluno)
    {
        // Retorna a view tasks/create.blade.php passando o aluno selecionado
        return view('tasks.create', compact('aluno'));
    }

    /**
     * Salva a nova tarefa vinculada ao aluno.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'aluno_id' => 'required|exists:alunos,id',
        ]);

        Task::create([
            'titulo' => $request->titulo,
            'aluno_id' => $request->aluno_id,
            'concluida' => false,
        ]);

        // Redireciona para a index de alunos com mensagem de sucesso
        return redirect()->route('alunos.index')->with('success', 'Tarefa atribuída com sucesso!');
    }

    /**
     * Remove uma tarefa.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back()->with('success', 'Tarefa removida!');
    }
}