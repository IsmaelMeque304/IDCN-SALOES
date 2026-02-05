<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\Usuarios;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    public function solicitarReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $usuario = Usuarios::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json(['message' => 'E-mail não encontrado.'], 404);
        }

        $token = Str::random(60);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now()]
        );

        Mail::raw("Seu token de redefinição de senha é: {$token}", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Redefinição de senha');
        });

        return response()->json(['message' => 'Token enviado para o e-mail.']);
    }

    public function redefinirSenha(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'nova_senha' => 'required|string|min:6'
        ]);

        $reset = DB::table('password_resets')
                    ->where('email', $request->email)
                    ->where('token', $request->token)
                    ->first();

        if (!$reset) {
            return response()->json(['message' => 'Token inválido.'], 400);
        }

        Usuarios::where('email', $request->email)->update([
            'senha' => Hash::make($request->nova_senha),
        ]);

        DB::table('password_resets')->where('email', $request->email)->delete();

        return response()->json(['message' => 'Senha redefinida com sucesso.']);
    }
}

