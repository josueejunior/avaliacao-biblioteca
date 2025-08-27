<?php

namespace App\Http\Controllers;

use App\Services\EditoraService;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class EditorasController extends Controller
{
    protected $editoraService;

   
    public function __construct(EditoraService $editoraService)
    {
        $this->editoraService = $editoraService;
    }

    public function index(Request $request)
    {
        $livros = $this->editoraService->listarEditoras($request->all());
        return response()->json($livros);
    }

    public function show($id)
    {
        try {
            $livro = $this->editoraService->buscarEditora($id);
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

        $livro = $this->editoraService->salvarEditora($validatedData, $id);
 
        $statusCode = $id ? 200 : 201;
        return response()->json($livro, $statusCode);
    }
    
    public function destroy($id)
    {
        try {
            $resultado = $this->editoraService->deletarEditora($id);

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