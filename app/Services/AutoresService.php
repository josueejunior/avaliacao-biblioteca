<?php

namespace App\Services;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class AutoresService
{
    public function listarAutores($params = [])
    {
        $perPage = $params['per_page'] ?? 15;

        $query = Autor::query();

        if (isset($params['search'])) {
            $query->where('nome', 'like', '%' . $params['search'] . '%');
        }

        $query->orderBy('nome', 'asc');

        return $query->paginate($perPage);
    }

    public function buscarAutor($id)
    {
        
        return Autor::with('livros')->findOrFail($id);
    }

    public function salvarAutor(array $data, $id = null)
    {
        return DB::transaction(function () use ($data, $id) {
            if ($id) {
                $autor = Autor::findOrFail($id);
                $autor->update($data);
            } else {
                $autor = Autor::create($data);
            }

            return $autor->load('livros');
        });
    }

    public function deletarAutor($id)
    {
        try {
            $autor = Autor::withCount('livros')->findOrFail($id);

            if ($autor->livros_count > 0) {
                throw new \Exception("Não é possível deletar o autor porque existem livros associados a ele.");
            }

            return $autor->delete() ? 1 : 0;
        } catch (QueryException $e) {
            if ($e->getCode() == '23000' && str_contains($e->getMessage(), '1451')) {
                throw new \Exception("Não é possível deletar o autor porque existem livros associados a ele.");
            }
            throw $e;
        }
    }
}
