<?php
namespace App\Services;
use App\Models\Avaliacao;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class AvaliacaoService
{
    public function listarAvaliacoes(array $filters = [], $perPage = 15)
    {
        $query = Avaliacao::with(['usuario', 'livro'])
            ->orderBy('criado_em', 'desc'); 

        if (!empty($filters['usuario_id'])) {
            $query->where('usuario_id', $filters['usuario_id']);
        }

        if (!empty($filters['livro_id'])) {
            $query->where('livro_id', $filters['livro_id']);
        }

        if (!empty($filters['nota'])) {
            $query->where('nota', $filters['nota']);
        }

        return $query->paginate($perPage);
    }

    public function buscarAvaliacao($id)
    {
        return Avaliacao::with(['usuario', 'livro'])->findOrFail($id);
    }

    public function salvarAvaliacao(array $data, $id = null)
    {
        if ($id) {
            $avaliacao = Avaliacao::findOrFail($id);
            $avaliacao->update($data);
        } else {
            $avaliacao = Avaliacao::create($data);
        }

        return $avaliacao->load(['usuario', 'livro']);
    }

    public function deletarAvaliacao($id)
    {
        $avaliacao = Avaliacao::findOrFail($id);
        return $avaliacao->delete() ? 1 : 0;
    }
}
