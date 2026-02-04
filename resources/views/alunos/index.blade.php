<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos</title>
    <style>
        body { font-family: sans-serif; margin: 20px; color: #333; line-height: 1.5; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }
        ul { margin: 0; padding-left: 15px; font-size: 13px; color: #555; }
        .btn { text-decoration: none; font-size: 13px; margin-right: 12px; font-weight: bold; }
        .btn-task { color: #28a745; }
        .btn-edit { color: #007bff; }
        .btn-delete { color: #dc3545; border: none; background: none; cursor: pointer; padding: 0; font-family: inherit; font-weight: bold; }
        .alert { padding: 10px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Alunos</h1>
        <a href="{{ route('alunos.create') }}" style="color: #28a745; text-decoration: none; font-weight: bold;">+ Novo Aluno</a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Tarefas Atribuídas</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alunos as $aluno)
            <tr>
                <td><strong>{{ $aluno->nome }}</strong></td>
                <td>
                    @if($aluno->tasks->count() > 0)
                        <ul>
                            @foreach($aluno->tasks as $task)
                                <li>{{ $task->titulo }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span style="color: #ccc; font-size: 13px;">Nenhuma tarefa</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('tasks.create', $aluno->id) }}" class="btn btn-task">Atribuir Task</a>
                    
                    <a href="{{ route('alunos.edit', $aluno->id) }}" class="btn btn-edit">Editar</a>
                    
                    <form action="{{ route('alunos.destroy', $aluno->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Excluir aluno?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-delete">Excluir</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align: center;">Vazio.</td></tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>