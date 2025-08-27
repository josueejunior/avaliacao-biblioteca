<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioService
{
    public function listarUsuarios($params = [])
    {
        $perPage = $params['per_page'] ?? 15;

        $query = Usuario::query();

        if (isset($params['search'])) {
            $query->where('nome', 'like', '%' . $params['search'] . '%')
                  ->orWhere('email', 'like', '%' . $params['search'] . '%');
        }

        $query->orderBy('nome', 'asc');

        return $query->paginate($perPage);
    }

    public function buscarUsuario($id)
    {
        return Usuario::with('avaliacoes')->findOrFail($id);
    }

    public function salvarUsuario(array $data, $id = null)
    {
        return DB::transaction(function () use ($data, $id) {
            if (isset($data['senha'])) {
                $data['senha'] = Hash::make($data['senha']);
            }

            if ($id) {
                $usuario = Usuario::findOrFail($id);
                $usuario->update($data);
            } else {
                $usuario = Usuario::create($data);
            }

            return $usuario->load('avaliacoes');
        });
    }

    public function deletarUsuario($id)
    {
        try {
            $usuario = Usuario::withCount('avaliacoes')->findOrFail($id);

            if ($usuario->avaliacoes_count > 0) {
                throw new \Exception("Não é possível deletar o usuário porque existem avaliações associadas a ele.");
            }

            return $usuario->delete() ? 1 : 0;
        } catch (QueryException $e) {
            if ($e->getCode() == '23000' && str_contains($e->getMessage(), '1451')) {
                throw new \Exception("Não é possível deletar o usuário porque existem avaliações associadas a ele.");
            }
            throw $e;
        }
    }
}
