<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Servico;
use App\Models\Salao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservaConfirmada;


class AgendamentoController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefone' => 'required|string|max:20',
            'data' => 'required|date|after_or_equal:today',
            'horario' => 'required|string',
            'servicos' => 'required|json',
            'salao_id' => 'required|exists:saloes,id',
            'observacoes' => 'nullable|string|max:1000'
        ]);

        try {
            DB::beginTransaction();

            $servicos = json_decode($validated['servicos'], true);

            // Validação extra: garantir que pelo menos um serviço foi selecionado
            if (empty($servicos) || !isset($servicos[0]['id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selecione pelo menos um serviço para agendar.'
                ], 422);
            }

            $duracaoTotal = 0;
            foreach ($servicos as $servico) {
                $s = \App\Models\Servico::find($servico['id']);
                if ($s && $s->duracao) {
                    $duracaoTotal += $s->duracao;
                }
            }

            $inicioNovo = strtotime($validated['horario']);
            $fimNovo = $inicioNovo + ($duracaoTotal * 60); // fim calculado

            // Verificar sobreposição
            $conflitos = DB::table('agendamentos_horarios')
                ->join('reservas', 'agendamentos_horarios.reservas_id', '=', 'reservas.id')
                ->where('reservas.saloes_id', $validated['salao_id'])
                ->whereDate('agendamentos_horarios.data_agendamento', $validated['data'])
                ->get();

            foreach ($conflitos as $agendamento) {
                $inicioExistente = strtotime($agendamento->hora_inicio);
                $fimExistente = strtotime($agendamento->hora_fim);

                if ($inicioNovo < $fimExistente && $fimNovo > $inicioExistente) {
                    return response()->json([
                        'success' => false,
                        'message' => 'O horário selecionado já está reservado. Por favor, escolha outro horário disponível.',
                        'codigo_reserva' => null
                    ], 409);
                }
            }

            // Gerar código de reserva único
            $codigoReserva = 'IDCI-' . strtoupper(Str::random(6));

            // Criar a reserva
            $reserva = \App\Models\Reserva::create([
                'saloes_id' => $validated['salao_id'],
                'servico_id' => $servicos[0]['id'], // ou null se quiser criar múltiplas ligações em tabela pivot
                'status' => 'pendente',
                'data_hora' => $validated['data'] . ' ' . $validated['horario'],
                'codigo_reserva' => $codigoReserva,
            ]);

            // Criar agendamento do horário
            \App\Models\AgendamentoHorario::create([
                'reservas_id' => $reserva->id,
                'data_agendamento' => $validated['data'],
                'hora_inicio' => date('H:i:s', $inicioNovo),
                'hora_fim' => date('H:i:s', $fimNovo)
            ]);

            // Se houver imagem, salvar
            if ($request->hasFile('foto_referencia')) {
                $imagem = $request->file('foto_referencia');
                Log::info('Imagem recebida: ' . $imagem->getClientOriginalName());
            
                $caminho = $imagem->store('reservas/referencias', 'public');
            
                \App\Models\ReservaImagem::create([
                    'reservas_id' => $reserva->id,
                    'imagem_url' => $caminho,
                    'tipo' => 'individual'
                ]);
            }
            

            DB::commit();

            // Buscar nome do salão
            $salaoNome = \App\Models\Salao::find($validated['salao_id'])->nome ?? 'Salão';

            Mail::to($validated['email'])->send(new ReservaConfirmada(
                $validated['nome'],
                $validated['data'],
                $validated['horario'],
                $salaoNome,
                $codigoReserva
            ));

            return response()->json([
                'success' => true,
                'reserva_id' => $reserva->id,
                'codigo_reserva' => $codigoReserva,
                'message' => 'Agendamento criado com sucesso!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar agendamento',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function getHorariosDisponiveis(Request $request, $salaoId)
    {
        $request->validate([
            'data' => 'required|date'
        ]);

        $diasSemanaMap = [
            'sunday' => 'domingo',
            'monday' => 'segunda',
            'tuesday' => 'terça',
            'wednesday' => 'quarta',
            'thursday' => 'quinta',
            'friday' => 'sexta',
            'saturday' => 'sábado',
        ];

        $diaIngles = strtolower(date('l', strtotime($request->data)));
        $diaSemana = $diasSemanaMap[$diaIngles] ?? null;

        if (!$diaSemana) {
            return response()->json([
                'message' => 'Dia da semana inválido'
            ], 400);
        }

        try {
            $salao = Salao::findOrFail($salaoId);
            $horariosFuncionamento = $salao->horarios()
                ->where('dia_semana', $diaSemana)
                ->first();

            if (!$horariosFuncionamento) {
                return response()->json([]);
            }

            $horaInicio = strtotime($horariosFuncionamento->hora_abertura);
            $horaFim = strtotime($horariosFuncionamento->hora_fechamento);
            $intervalo = ($horariosFuncionamento->intervalo_minutos ?? 30) * 60;


            // Buscar horários ocupados (início e fim)
            $horariosOcupados = DB::table('agendamentos_horarios')
                ->join('reservas', 'agendamentos_horarios.reservas_id', '=', 'reservas.id')
                ->where('reservas.saloes_id', $salaoId)
                ->whereDate('agendamentos_horarios.data_agendamento', $request->data)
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
            return response()->json([
                'message' => 'Erro ao buscar horários disponíveis',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
