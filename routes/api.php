<?php

use App\Http\Controllers\LivroController;
use App\Http\Controllers\EditorasController;
use App\Http\Controllers\AutoresController;
use App\Http\Controllers\AvaliacaoController;
use App\Http\Controllers\UsuariosController;
use App\Http\Middleware\ApiAuthMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware([ApiAuthMiddleware::class])->group(function () {

    Route::apiResource('livros', LivroController::class)->except(['update']);
    Route::post('/livros/{id?}', [LivroController::class, 'store']);

    Route::apiResource('editoras', EditorasController::class)->except(['update']);
    Route::post('/editoras/{id?}', [EditorasController::class, 'store']);

    Route::apiResource('autores', AutoresController::class)->except(['update']);
    Route::post('/autores/{id?}', [AutoresController::class, 'store']);

    Route::apiResource('avaliacoes', AvaliacaoController::class)->except(['update']);
    Route::post('avaliacoes/{id?}', [AvaliacaoController::class, 'store']);

    Route::apiResource('usuarios', UsuariosController::class)->except(['update']);
    Route::post('usuarios/{id?}', [UsuariosController::class, 'store']);

});
?>