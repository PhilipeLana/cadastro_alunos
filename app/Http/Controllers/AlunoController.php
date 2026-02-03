<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;

class AlunoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $alunos = Aluno::all(); //Aqui é responsavel por  buscar todos os alunos no DB
        return view('alunos.index', compact('alunos')); // retorna para a tela de listagem 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Ele só mostra a pagina com formulario vazia 
        return view('alunos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Recebe os dados e Salva no db
        $request->validate([
            'nome' => 'required|min:3', // com verificação para minimo de 3 caracteres  
            'email' => 'required|email|unique:alunos,email', // unico 
            'data_nascimento' => 'required|date', // unico
            ]);
        Aluno::create($request->all());
        return redirect()->route('alunos.index')->with('success', 'Aluno cadastrado!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //Busca um aluno específico pelo ID e mostra o formulário preenchido para edição
        $aluno = Aluno::findOrFail($id); // Caso não achar o aluno, dá erro 404 automaticamente
        return view('alunos.edit', compact('aluno'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //Recebe os dados novos do formulário de edição e atualiza o banco
        $aluno = Aluno::findOrFail($id);

        $request->validate([
            'nome' => 'required|min:3',
            'email' => 'required|email|unique:alunos,email,' . $id,
            'data_nascimento' => 'required|date',
        ]);
        $aluno->update($request->all());
        return redirect()->route('alunos.index')->with('success', 'Aluno atualizado!'); 

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $aluno = Aluno::findOrFail($id);
        $aluno->delete();
        return redirect()->route('alunos.index')->with('success', 'Aluno removido!');
    }
}
