<?php

// Importa a classe de rotas do Laravel
use Illuminate\Support\Facades\Route;

// Rota principal do site (página inicial)
Route::get('/', function () {
    return view('welcome'); // Retorna a view "welcome"
});

// Importa o controller de usuário
use App\Http\Controllers\UsuarioController;

// Rota para acessar a página de usuários (método index do controller)
Route::get('/usuario',[UsuarioController::class,'index']);

// Rota para salvar dados do usuário (envio de formulário - método POST)
Route::post('/usuario/salvar',[UsuarioController::class,'salvar']);

?>