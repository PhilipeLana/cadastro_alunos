<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atribuir Tarefa</title>
    <style>
        body { font-family: sans-serif; margin: 40px; color: #333; }
        .container { max-width: 500px; margin: auto; }
        h1 { border-bottom: 2px solid #eee; padding-bottom: 10px; font-size: 24px; }
        .info-aluno { background: #f9f9f9; padding: 10px; border-radius: 4px; margin-bottom: 20px; border-left: 4px solid #007bff; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-back { color: #666; text-decoration: none; font-size: 14px; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Atribuir Nova Tarefa</h1>
        
        <div class="info-aluno">
            <strong>Aluno:</strong> {{ $aluno->nome }} <br>
            <small>E-mail: {{ $aluno->email }}</small>
        </div>

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input type="hidden" name="aluno_id" value="{{ $aluno->id }}">

            <div class="form-group">
                <label>Título da Tarefa</label>
                <input type="text" name="titulo" placeholder="Ex: Estudar Matemática" required autofocus>
            </div>
            
            <button type="submit" class="btn-save">Salvar Tarefa</button>
            <a href="{{ route('alunos.index') }}" class="btn-back">Cancelar</a>
        </form>
    </div>
</body>
</html>