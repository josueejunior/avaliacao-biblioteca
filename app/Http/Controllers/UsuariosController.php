<?php

namespace App\Http\Controllers;

use App\Services\UsuarioService;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UsuariosController extends Controller
{
    protected $usuarioService;

    public function __construct(UsuarioService $usuarioService)
    {
        $this->usuarioService = $usuarioService;
    }

    public function index(Request $request)
    {
        $usuarios = $this->usuarioService->listarUsuarios($request->all());
        return response()->json($usuarios);
    }

    public function show($id)
    {
        try {
            $usuario = $this->usuarioService->buscarUsuario($id);
            return response()->json($usuario);
        } catch (ModelNotFoundException $e) {
            return response()->json(['mensagem' => 'Usuário não encontrado.'], 404);
        }
    }

    public function store(Request $request, $id = null)
    {
        $rules = [
            'nome' => 'required|string|min:1',
            'email' => 'required|email|unique:usuarios,email' . ($id ? ',' . $id : ''),
            'senha' => $id ? 'nullable|string|min:6' : 'required|string|min:6',
        ];

        $validatedData = $request->validate($rules);

        $usuario = $this->usuarioService->salvarUsuario($validatedData, $id);

        $statusCode = $id ? 200 : 201;
        return response()->json($usuario, $statusCode);
    }

    public function destroy($id)
    {
        try {
            $registrosDeletados = $this->usuarioService->deletarUsuario($id);
            return response()->json(['registros_deletados' => $registrosDeletados]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['mensagem' => 'Usuário não encontrado.'], 404);
        } catch (\Exception $e) {
            return response()->json(['mensagem' => $e->getMessage()], 400);
        }
    }
}
