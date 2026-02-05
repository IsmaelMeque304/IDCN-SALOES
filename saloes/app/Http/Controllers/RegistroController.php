<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuarios;
use App\Models\Empresa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use App\Services\PapelService;
use Illuminate\Support\Facades\Schema;

class RegistroController extends Controller
{
    public function registrar(Request $request)
    {
        try {
            (new PapelService())->ensureDefaultPapeis(['cliente', 'admin', 'superadmin']);

            $request->validate([
                'nome' => 'required|string|max:100',
                'email' => 'required|email|unique:usuarios,email',
                'password' => 'required|string|min:6|max:20',
                'telefone' => 'required|string|max:20|unique:usuarios,telefone',
                'tipo_conta' => 'required|in:cliente,admin,superadmin',
                'nome_empresa' => 'required_if:tipo_conta,admin|string|max:100|unique:empresa,nome',
                'descricao_empresa' => 'nullable|string'
            ]);

            DB::beginTransaction();

            $dadosUsuario = [
                'nome' => $request->nome,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'telefone' => $request->telefone,
            ];

            if (Schema::hasColumn('usuarios', 'status')) {
                $dadosUsuario['status'] = 'ativo';
            }
            if (Schema::hasColumn('usuarios', 'data_cadastro')) {
                $dadosUsuario['data_cadastro'] = now();
            }
            if (Schema::hasColumn('usuarios', 'create_at')) {
                $dadosUsuario['create_at'] = now();
            }
            if (Schema::hasColumn('usuarios', 'tipo_usuario')) {
                $dadosUsuario['tipo_usuario'] = $request->tipo_conta;
            }

            $usuario = Usuarios::create($dadosUsuario);

            // Atribuir papel
            $papelId = DB::table('papel')->where('nome', $request->tipo_conta)->value('id_papel');
            if (!$papelId) {
                throw ValidationException::withMessages([
                    'tipo_conta' => ['Papel não encontrado para o tipo de conta informado.']
                ]);
            }
            DB::table('usuario_papel')->insert([
                'papel_id_papel' => $papelId,
                'usuarios_id' => $usuario->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Criar empresa se for admin
            if ($request->tipo_conta === 'admin') {
                Empresa::create([
                    'nome' => $request->nome_empresa,
                    'descricao' => $request->descricao_empresa,
                    'usuarios_id' => $usuario->id,
                    'status' => 'pendente',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::commit();

            $token = JWTAuth::fromUser($usuario);

            return response()->json([
                'message' => 'Cadastro realizado com sucesso!',
                'access_token' => $token,
                'token_type' => 'bearer',
                'usuario_id' => $usuario->id
            ], 201);
        } catch (ValidationException $ve) {
            Log::warning('Erro de validacao no registro', [
                'errors' => $ve->errors(),
                'payload' => $request->except(['password'])
            ]);
            return response()->json([
                'message' => 'Erro de validaÃ§Ã£o',
                'errors' => $ve->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao cadastrar', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'payload' => $request->except(['password'])
            ]);
            return response()->json([
                'message' => 'Erro ao cadastrar.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
