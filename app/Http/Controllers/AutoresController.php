<?php

namespace App\Http\Controllers;

use App\Services\AutoresService;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AutoresController extends Controller
{
    protected $autorService;

    public function __construct(AutoresService $autorService)
    {
        $this->autorService = $autorService;
    }

    public function index(Request $request)
    {
        $livros = $this->autorService->listarAutores($request->all());
        return response()->json($livros);
    }

    public function show($id)
    {
        try {
            $livro = $this->autorService->buscarAutor($id);
            return response()->json($livro);
        } catch (ModelNotFoundException $e) {
            return response()->json(['mensagem' => 'Livro não encontrado.'], 404);
        }
    }

    public function store(Request $request, $id = null)
    { 
        $validatedData = $request->validate([
            'nome' => 'required|string|min:1',
            'descricao' => 'nullable|string',
        ]);

        $livro = $this->autorService->salvarAutor($validatedData, $id);
 
        $statusCode = $id ? 200 : 201;
        return response()->json($livro, $statusCode);
    }
    
    public function destroy($id)
    {
        try {
            $resultado = $this->autorService->deletarAutor($id);

            if ($resultado) {
                return response()->json(['mensagem' => 'Livro deletado com sucesso.'], 200);
            } else {
                return response()->json(['mensagem' => 'Livro não encontrado.'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['mensagem' => 'Erro ao deletar livro: ' . $e->getMessage()], 500);
        }
    }

}