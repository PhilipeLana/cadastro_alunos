<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aluno</title>
    <style>
        body { font-family: sans-serif; margin: 40px; color: #333; }
        .container { max-width: 500px; margin: auto; }
        h1 { border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-update { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-back { color: #666; text-decoration: none; font-size: 14px; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Dados do Aluno</h1>

        <form action="{{ route('alunos.update', $aluno->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" value="{{ old('nome', $aluno->nome) }}" required>
            </div>
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" value="{{ old('email', $aluno->email) }}" required>
            </div>
            <div class="form-group">
                <label>Data de Nascimento</label>
                <input type="date" name="data_nascimento" value="{{ old('data_nascimento', $aluno->data_nascimento) }}" required>
            </div>
            
            <button type="submit" class="btn-update">Salvar Alterações</button>
            <a href="{{ route('alunos.index') }}" class="btn-back">Voltar</a>
        </form>
    </div>
</body>
</html>