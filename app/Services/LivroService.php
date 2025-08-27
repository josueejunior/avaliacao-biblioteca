<?php

namespace App\Services;

use App\Models\Livro;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Exception;

class LivroService
{
    public function listarLivros($params)
    {
        $perPage = $params['per_page'] ?? 15;

        $query = Livro::with('editora', 'autores');

        if (isset($params['search'])) {
            $query->where('titulo', 'like', '%' . $params['search'] . '%');
        }

        $query->orderBy('titulo', 'asc');

        return $query->paginate($perPage);
    }

    public function buscarLivro($id)
    {
        return Livro::with('editora', 'autores')->findOrFail($id);
    }

    public function salvarLivro(array $data, $id = null)
    {
        return DB::transaction(function () use ($data, $id) {
            if ($id) {
                $livro = Livro::findOrFail($id);
                $livro->update($data);
            } else {
                $livro = Livro::create($data);
            }

            if (isset($data['autores'])) {
                $livro->autores()->sync($data['autores']);
            }

            return $livro->load('editora', 'autores');
        });
    }

    public function deletarLivro($id)
    {
        try {
            $livro = Livro::findOrFail($id);
            $deletado = $livro->delete();

            return $deletado ? 1 : 0;
        } catch (ModelNotFoundException $e) {
            return 0;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function vincularAutores($livroId, array $autores)
    {
        $livro = Livro::with('autores')->findOrFail($livroId);

        $autoresExistentes = $livro->autores->pluck('id')->toArray();

        $duplicados = array_intersect($autoresExistentes, $autores);

        if (!empty($duplicados)) {
            throw new Exception("Um ou mais autores já estão vinculados ao livro: " . implode(', ', $duplicados));
        }

        $livro->autores()->attach($autores);

        return $livro->load('autores');
    }

    public function desvincularAutores($livroId, array $autores)
    {
        $livro = Livro::findOrFail($livroId);

        $livro->autores()->detach($autores);

        return $livro->load('autores');
    }
}
