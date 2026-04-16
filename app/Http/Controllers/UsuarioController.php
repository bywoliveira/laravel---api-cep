<?php

// Namespace do controller (organização do Laravel)
namespace App\Http\Controllers;

// Importa a classe Request (para pegar dados do formulário)
use Illuminate\Http\Request;

// Importa o DB para mexer no banco de dados
use Illuminate\Support\Facades\DB;

// Cria o controller de usuário herdando do Controller base
class UsuarioController extends Controller
{
    // Método para mostrar a tela
    public function index()
    {
        return view('usuario');
        // Retorna a view chamada "usuario.blade.php"
    }

    // Método para salvar os dados do formulário
    public function salvar(Request $request)
    {
        // Insere os dados na tabela "usuarios"
        DB::table('usuarios')->insert([
            'nome' => $request->nome,
            'email' => $request->email,
            'cep' => $request->cep,
            'rua' => $request->rua,
            'bairro' => $request->bairro,
            'cidade' => $request->cidade,
            'estado' => $request->estado
        ]);

        // Redireciona de volta para a página /usuario
        return redirect('/usuario');
    }
}