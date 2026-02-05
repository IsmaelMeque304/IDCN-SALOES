<?php

namespace App\Traits;

use App\Models\Salao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

trait SalaoTrait
{
    protected function getSalon($id)
    {
        return Salao::with(['empresa', 'imagens', 'horarios', 'comodidades'])->findOrFail($id);
    }

    protected function validateSalonRequest(Request $request)
    {
        return $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'endereco' => 'required|string',
            'bairro' => 'required|string',
            'cidade' => 'required|string',
            'telefone' => 'required|string',
            'email' => 'required|email',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'horario_funcionamento' => 'required|array',
            'horario_funcionamento.*.abre' => 'required_with:horario_funcionamento.*.fecha|date_format:H:i',
            'horario_funcionamento.*.fecha' => 'required_with:horario_funcionamento.*.abre|date_format:H:i',
            'comodidades' => 'nullable|array',
            'comodidades.*' => 'exists:comodidades,slug',
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'imagem_destaque' => 'nullable|string'
        ]);
    }

    protected function logSalonOperation($operation, $salonId = null, $data = [])
    {
        Log::info("Salao {$operation}", [
            'salon_id' => $salonId,
            'data' => $data,
            'user_id' => auth()->id(),
        ]);
    }
} 