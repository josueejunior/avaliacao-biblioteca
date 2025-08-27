<?php

namespace App\Services;

use App\Models\Editora;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class EditoraService
{
    public function listarEditoras($params = [])
    {
        $perPage = $params['per_page'] ?? 15;

        $query = Editora::query();

        if (isset($params['search'])) {
            $query->where('nome', 'like', '%' . $params['search'] . '%');
        }

        $query->orderBy('nome', 'asc');

        return $query->paginate($perPage);
    }

    public function buscarEditora($id)
    {
        return Editora::with('livros')->findOrFail($id);
    }

    public function salvarEditora(array $data, $id = null)
    {
        return DB::transaction(function () use ($data, $id) {
            if ($id) {
                $editora = Editora::findOrFail($id);
                $editora->update($data);
            } else {
                $editora = Editora::create($data);
            }

            return $editora->load('livros');
        });
    }

    public function deletarEditora($id)
    {
        try {
            $editora = Editora::findOrFail($id);
            $deleted = $editora->delete();
            return $deleted ? 1 : 0;
        } catch (QueryException $e) {
            if ($e->getCode() == '23000' && str_contains($e->getMessage(), '1451')) {
                throw new \Exception("Não é possível deletar a editora porque existem livros associados a ela.");
            }
            throw $e; 
        }
    }

}
