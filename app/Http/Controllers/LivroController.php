<?php

namespace App\Http\Controllers;

use App\Services\LivroService;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class LivroController extends Controller
{
    protected $livroService;

    public function __construct(LivroService $livroService)
    {
        $this->livroService = $livroService;
    }

    public function index(Request $request)
    {
        $livros = $this->livroService->listarLivros($request->all());
        return response()->json($livros);
    }

    public function show($id)
    {
        try {
            $livro = $this->livroService->buscarLivro($id);
            return response()->json($livro);
        } catch (ModelNotFoundException $e) {
            return response()->json(['mensagem' => 'Livro não encontrado.'], 404);
        }
    }

    public function store(Request $request, $id = null)
    { 
        $validatedData = $request->validate([
            'editora_id' => 'required|exists:editoras,id',
            'titulo' => 'required|string|min:1',
            'data_publicacao' => 'required|date',
            'sinopse' => 'nullable|string',
            'autores' => 'nullable|array',
            'autores.*' => 'exists:autores,id',
        ]);

        $livro = $this->livroService->salvarLivro($validatedData, $id);
 
        $statusCode = $id ? 200 : 201;
        return response()->json($livro, $statusCode);
    }
    
    public function destroy($id)
    {
        try {
            $registrosDeletados = $this->livroService->deletarLivro($id);
            return response()->json(['registros_deletados' => $registrosDeletados]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['mensagem' => 'Livro não encontrado.'], 404);
        }
    }

    public function vincularAutores(Request $request, $id)
    {
        $data = $request->validate([
            'autores' => 'required|array',
            'autores.*' => 'exists:autores,id',
        ]);

        try {
            $livro = $this->livroService->vincularAutores($id, $data['autores']);
            return response()->json($livro, 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['erro' => $e->getMessage()], 422);
        }
    }

    public function desvincularAutores(Request $request, $id)
    {
        $data = $request->validate([
            'autores' => 'required|array',
            'autores.*' => 'exists:autores,id',
        ]);

        $livro = $this->livroService->desvincularAutores($id, $data['autores']);
        return response()->json($livro, 200);
    }
}