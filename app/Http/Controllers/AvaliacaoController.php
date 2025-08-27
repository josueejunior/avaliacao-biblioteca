<?php

namespace App\Http\Controllers;

use App\Services\AvaliacaoService;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AvaliacaoController extends Controller
{
    protected $avaliacaoService;

    public function __construct(AvaliacaoService $avaliacaoService)
    {
        $this->avaliacaoService = $avaliacaoService;
    }

    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 15);
        $filters = $request->only(['usuario_id', 'livro_id', 'nota']);

        $avaliacoes = $this->avaliacaoService->listarAvaliacoes($filters, $perPage);
        return response()->json($avaliacoes);
    }
 
    public function show($id)
    {
        try {
            $avaliacao = $this->avaliacaoService->buscarAvaliacao($id);
            return response()->json($avaliacao);
        } catch (ModelNotFoundException) {
            return response()->json(['mensagem' => 'Avaliação não encontrada.'], 404);
        }
    }

    public function store(Request $request, $id = null)
    {
        $rules = [
            'usuario_id' => 'required|exists:usuarios,id',
            'livro_id' => 'required|exists:livros,id',
            'nota' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string',
        ];

        $validatedData = $request->validate($rules);

        $avaliacao = $this->avaliacaoService->salvarAvaliacao($validatedData, $id);

        $statusCode = $id ? 200 : 201;
        return response()->json($avaliacao, $statusCode);
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->avaliacaoService->deletarAvaliacao($id);
            return response()->json(['registros_deletados' => $deleted]);
        } catch (ModelNotFoundException) {
            return response()->json(['mensagem' => 'Avaliação não encontrada.'], 404);
        }
    }
}  