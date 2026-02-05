<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Salao;
use App\Models\Horario;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DisponibilidadeController extends Controller
{
    /**
     * Retorna os dias disponíveis para agendamento em um determinado mês
     */
    public function diasDisponiveis(Request $request, $salaoId)
    {
        try {
            $request->validate([
                'mes' => 'required|integer|between:1,12',
                'ano' => 'required|integer|min:2024'
            ]);

            $mes = $request->mes;
            $ano = $request->ano;

            // Buscar configurações de horário do salão
            $horarios = Horario::where('saloes_id', $salaoId)
                ->where('fechado', 0)
                ->get();

            if ($horarios->isEmpty()) {
                return response()->json([
                    'message' => 'Nenhum horário cadastrado para este salão'
                ], 404);
            }

            // Mapear dias da semana para português
            $diasSemanaMap = [
                'sunday' => 'domingo',
                'monday' => 'segunda',
                'tuesday' => 'terça',
                'wednesday' => 'quarta',
                'thursday' => 'quinta',
                'friday' => 'sexta',
                'saturday' => 'sábado'
            ];

            // Gerar datas do mês
            $dataInicio = Carbon::create($ano, $mes, 1);
            $dataFim = $dataInicio->copy()->endOfMonth();
            $diasDisponiveis = [];

            while ($dataInicio <= $dataFim) {
                $diaSemanaIngles = strtolower($dataInicio->format('l'));
                $diaSemanaPortugues = $diasSemanaMap[$diaSemanaIngles] ?? null;

                // Verificar se o dia da semana está nos horários abertos
                $horarioDia = $horarios->firstWhere('dia_semana', $diaSemanaPortugues);
                
                if ($horarioDia) {
                    $diasDisponiveis[] = [
                        'data' => $dataInicio->format('Y-m-d'),
                        'dia_semana' => $diaSemanaPortugues,
                        'hora_abertura' => $horarioDia->hora_abertura,
                        'hora_fechamento' => $horarioDia->hora_fechamento
                    ];
                }

                $dataInicio->addDay();
            }

            return response()->json([
                'dias_disponiveis' => $diasDisponiveis
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao buscar dias disponíveis: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao processar a requisição'
            ], 500);
        }
    }

    /**
     * Retorna os horários disponíveis para uma data específica
     */
    public function horariosDisponiveis(Request $request, $salaoId)
    {
        try {
            $request->validate([
                'data' => 'required|date'
            ]);

            $data = Carbon::parse($request->data);
            $diaSemanaIngles = strtolower($data->format('l'));
            
            // Mapear dia da semana para português
            $diasSemanaMap = [
                'sunday' => 'domingo',
                'monday' => 'segunda',
                'tuesday' => 'terça',
                'wednesday' => 'quarta',
                'thursday' => 'quinta',
                'friday' => 'sexta',
                'saturday' => 'sábado'
            ];

            $diaSemana = $diasSemanaMap[$diaSemanaIngles] ?? null;

            if (!$diaSemana) {
                return response()->json([
                    'message' => 'Dia da semana inválido'
                ], 400);
            }

            // Buscar horário do salão para o dia
            $horario = Horario::where('saloes_id', $salaoId)
                ->where('dia_semana', $diaSemana)
                ->where('fechado', 0)
                ->first();

            if (!$horario) {
                return response()->json([]);
            }

            // Gerar horários disponíveis
            $horaInicio = strtotime($horario->hora_abertura);
            $horaFim = strtotime($horario->hora_fechamento);
            $intervalo = ($horario->intervalo_minutos ?? 30) * 60;

            // Buscar horários ocupados
            $horariosOcupados = DB::table('agendamentos_horarios')
                ->join('reservas', 'agendamentos_horarios.reservas_id', '=', 'reservas.id')
                ->where('reservas.saloes_id', $salaoId)
                ->whereDate('agendamentos_horarios.data_agendamento', $data->format('Y-m-d'))
                ->select('agendamentos_horarios.hora_inicio', 'agendamentos_horarios.hora_fim')
                ->get();

            $ocupados = [];
            foreach ($horariosOcupados as $h) {
                $inicio = strtotime($h->hora_inicio);
                $fim = strtotime($h->hora_fim);
                while ($inicio < $fim) {
                    $ocupados[] = date('H:i', $inicio);
                    $inicio += $intervalo;
                }
            }

            $horariosDisponiveis = [];
            while ($horaInicio < $horaFim) {
                $horario = date('H:i', $horaInicio);
                $horariosDisponiveis[] = [
                    'horario' => $horario,
                    'disponivel' => !in_array($horario, $ocupados)
                ];
                $horaInicio += $intervalo;
            }

            return response()->json($horariosDisponiveis);

        } catch (\Exception $e) {
            Log::error('Erro ao buscar horários disponíveis: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao processar a requisição'
            ], 500);
        }
    }
} 