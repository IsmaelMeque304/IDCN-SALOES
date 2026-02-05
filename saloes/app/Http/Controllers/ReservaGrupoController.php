<?php

namespace App\Http\Controllers;

use App\Models\ReservaGrupo;
use App\Models\ReservaGrupoParticipante;
use App\Models\Reserva;
use App\Models\AgendamentoHorario;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ReservaGrupoController extends Controller
{
    // Listar reservas em grupo
    public function index()
    {
        $grupos = ReservaGrupo::with(['participantes', 'reservas.agendamento'])->get();
        return response()->json($grupos);
    }

    private function verificarConflitoHorario($salaoId, $dataHora, $duracao)
    {
        $data = date('Y-m-d', strtotime($dataHora));
        $horaInicio = date('H:i:s', strtotime($dataHora));
        $horaFimPrevista = date('H:i:s', strtotime($dataHora . ' +' . $duracao . ' minutes'));

        return AgendamentoHorario::whereHas('reserva', function ($query) use ($salaoId) {
            $query->where('saloes_id', $salaoId);
        })
            ->where('data_agendamento', $data)
            ->where(function ($query) use ($horaInicio, $horaFimPrevista) {
                $query->whereBetween('hora_inicio', [$horaInicio, $horaFimPrevista])
                    ->orWhereBetween('hora_fim', [$horaInicio, $horaFimPrevista])
                    ->orWhere(function ($query) use ($horaInicio, $horaFimPrevista) {
                        $query->where('hora_inicio', '<=', $horaInicio)
                            ->where('hora_fim', '>=', $horaFimPrevista);
                    });
            })
            ->exists();
    }

    private function sugerirHorariosDisponiveis($salaoId, $dataHoraInicial, $duracao, $quantidadeSugestoes = 5)
    {
        $sugestoes = [];
        $tentativas = 0;
        $maxTentativas = 30; // Tenta no máximo 30 horários (para evitar laço infinito)

        $dataHoraAtual = strtotime($dataHoraInicial);

        while (count($sugestoes) < $quantidadeSugestoes && $tentativas < $maxTentativas) {
            $novaDataHora = date('Y-m-d H:i:s', $dataHoraAtual);

            if (!$this->verificarConflitoHorario($salaoId, $novaDataHora, $duracao)) {
                $sugestoes[] = $novaDataHora;
            }

            // Incrementa 30 minutos para próxima tentativa
            $dataHoraAtual = strtotime('+30 minutes', $dataHoraAtual);
            $tentativas++;
        }

        return $sugestoes;
    }



    // Criar reserva em grupo completa
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'apelido' => 'nullable|string|max:100',
            'email' => 'nullable|email',
            'telefone' => 'nullable|string|max:20',
            'data_hora' => 'required|date',
            'participantes' => 'required|array|min:1',
            'participantes.*.nome' => 'required|string',
            'participantes.*.servicos' => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        $codigoReserva = 'IDCG-' . strtoupper(Str::random(6));

        try {
            $grupo = ReservaGrupo::create([
                'usuarios_id' => $request->user()->id ?? null,
                'nome' => $request->nome,
                'apelido' => $request->apelido,
                'email' => $request->email,
                'telefone' => $request->telefone,
                'data_hora' => $request->data_hora,
                'codigo_reserva' => $codigoReserva,
                'status' => 'pendente',
                'observacao' => $request->observacao,
                'tipo_reserva' => 'grupo',
            ]);

            foreach ($request->participantes as $p) {
                $participante = ReservaGrupoParticipante::create([
                    'reservas_grupo_id' => $grupo->id,
                    'nome_participante' => $p['nome'],
                    'apelido_participante' => $p['apelido'] ?? null,
                    'email_participante' => $p['email'] ?? null,
                    'telefone_participante' => $p['telefone'] ?? null,
                    'status' => 'pendente',
                    'observacoes' => $p['observacoes'] ?? null,
                ]);

                foreach ($p['servicos'] as $servico) {

                    // 🔥 Checar conflito de horário ANTES de criar reserva
                    if ($this->verificarConflitoHorario($servico['salao_id'], $request->data_hora, $servico['duracao'])) {
                        DB::rollBack();
                    
                        $sugestoes = $this->sugerirHorariosDisponiveis($servico['salao_id'], $request->data_hora, $servico['duracao']);
                    
                        return response()->json([
                            'error' => 'Conflito de agendamento: o salão já está reservado nesse horário.',
                            'sugestoes' => $sugestoes
                        ], 409);
                    }
                    

                    $reserva = Reserva::create([
                        'reservas_grupo_id' => $grupo->id,
                        'reserva_grupo_participantes_id' => $participante->id,
                        'servico_id' => $servico['servico_id'],
                        'saloes_id' => $servico['salao_id'],
                        'data_hora' => $request->data_hora,
                        'status' => 'pendente',
                    ]);

                    AgendamentoHorario::create([
                        'reservas_id' => $reserva->id,
                        'data_agendamento' => date('Y-m-d', strtotime($request->data_hora)),
                        'hora_inicio' => date('H:i:s', strtotime($request->data_hora)),
                        'hora_fim' => $this->calcularHoraFim($servico['duracao'], $request->data_hora),
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Reserva em grupo criada com sucesso.',
                'reserva' => $grupo
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Erro ao criar reserva',
                'exception' => $e->getMessage()
            ], 500);
        }
    }



    private function calcularHoraFim($duracao, $dataHora)
    {
        return date('H:i:s', strtotime($dataHora . ' +' . $duracao . ' minutes'));
    }

    // Mostrar reserva em grupo pelo código (público)
    public function showByCodigo($codigo)
    {
        $grupo = ReservaGrupo::with([
            'participantes.reservas.servico',
            'participantes.reservas.salao',
            'reservas.agendamento'
        ])->where('codigo_reserva', $codigo)->first();

        if (!$grupo) {
            return response()->json(['error' => 'Reserva não encontrada.'], 404);
        }

        return response()->json($grupo);
    }
}
