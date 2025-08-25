<?php

use App\Models\atendimentos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/v1/ntwk', function(Request $request) {
    $nome = $request->input('nome');
    $pass = $request->input('pass');
    header('Content-Type: application/json');
    session_start();
    $_SESSION['token'] = md5("$pass");
    $token = $_SESSION['token'];
    $dateofacess = date('d-m-y');
    $array = array(
        'nome' => $nome,
        'token' => $token,
        'token2' => $token,
        'exp' => time() + 10,
        'acess_date' => $dateofacess
    );
    return response()->json($array);

});

Route::get('/v1/get-users-atendimentos', function () {
    $atendimentos = atendimentos::all();

    return response()->json($atendimentos);
});

Route::post('/v1/insert-db', function () {
    $novo_atendimento = new atendimentos;

    $novo_atendimento->user_name('GABRIEL SOUZA');
    $novo_atendimento->descricao_problem('Estou com problems, isso foi inserido pelo laravel');
    
    $novo_atendimento->departamento_problem('Fiscal');
    $novo_atendimento->image('68a32f43f3898.jpg');

    $novo_atendimento->save();
    return "Produto adicionado com sucesso!";
});