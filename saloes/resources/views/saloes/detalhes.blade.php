    @extends('layouts.cliente')

    @section('title', $salao->nome . ' - Detalhes')

    @section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 mb-4">
                <div class="card shadow-sm p-0" style="border-radius: 20px; overflow: hidden;">
                    <div class="row g-4 align-items-center flex-column flex-md-row">
                        <!-- Galeria de Fotos -->
                        <div class="col-md-6 d-flex align-items-stretch p-0" style="background: #fff;">
                            <div class="position-relative w-100 h-100">
                                <img src="{{ $imagens->isNotEmpty() ? $imagens->first()['url'] : asset('images/default-salon.jpg') }}"
                                    alt="{{ $salao->nome }}"
                                    class="img-fluid w-100 main-image"
                                    style="object-fit:cover; height:420px; width:100%; border-radius:0;">
                                @if($imagens->isNotEmpty())
                                <div class="mini-gallery position-absolute start-50 translate-middle-x" style="bottom: 0; z-index: 2; display: flex; gap: 8px;">
                                    @foreach($imagens as $imagem)
                                    <img src="{{ $imagem['url'] }}"
                                        alt="Miniatura"
                                        class="mini-thumb rounded shadow"
                                        style="width:56px; height:56px; object-fit:cover; border: 2px solid #fff;">
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </div>
                        <!-- Informações do Salão -->
                        <div class="col-md-6 d-flex align-items-center p-4">
                            <div class="w-100">
                                <h1 class="display-5 fw-bold mb-3">{{ $salao->nome }}</h1>
                                <ul class="list-unstyled mb-4">
                                    <li class="mb-2">
                                        <i class="fas fa-map-marker-alt text-pink me-2"></i> {{ $enderecoCompleto }}
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-phone text-pink me-2"></i> {{ $salao->telefone }}
                                    </li>
                                    @if($salao->email)
                                    <li class="mb-2">
                                        <i class="fas fa-envelope text-pink me-2"></i> {{ $salao->email }}
                                    </li>
                                    @endif
                                    @if($salao->website)
                                    <li>
                                        <i class="fas fa-globe text-pink me-2"></i>
                                        <a href="{{ $salao->website }}" target="_blank" class="text-decoration-none">{{ $salao->website }}</a>
                                    </li>
                                    @endif
                                </ul>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <button class="btn-details text-white btn-agendar">
                                        <i class="fas fa-calendar-alt me-2"></i>Agendar Horário
                                    </button>
                                    <button class="btn btn-outline-pink btn-favoritar">
                                        <i class="far fa-heart me-2"></i><span>Favoritar</span>
                                    </button>
                                    <button class="btn btn-outline-primary btn-compartilhar">
                                        <i class="fas fa-share-alt me-2"></i>Compartilhar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Área Central: Tabs, Destaque e Grid de Serviços -->
        <div class="container my-5">
            <div class="row">
                <!-- Área Central -->
                <div class="col-lg-8 mb-4">
                    <!-- Tabs no topo da área central -->
                    <ul class="nav nav-pills mb-4 gap-2" id="salaoTabs">
                        <li class="nav-item">
                            <a class="nav-link {{ (isset($abaAtiva) ? $abaAtiva == 'sobre' : request()->is('saloes/'.$salao->id)) ? 'active' : '' }}" href="{{ url('saloes/'.$salao->id) }}">Sobre</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ (isset($abaAtiva) ? $abaAtiva == 'servicos' : request()->is('saloes/'.$salao->id.'/servicos')) ? 'active' : '' }}" href="{{ url('saloes/'.$salao->id.'/servicos') }}">Serviços</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ (isset($abaAtiva) ? $abaAtiva == 'horarios' : request()->is('saloes/'.$salao->id.'/horarios')) ? 'active' : '' }}" href="{{ url('saloes/'.$salao->id.'/horarios') }}">Horários</a>
                        </li>
                    </ul>
                    <!-- Conteúdo dinâmico das abas -->
                    <div id="tab-content" class="tab-content-panel bg-white rounded-4 shadow p-4 mb-4" style="border: 1px solid #f3f3f3;">
                        <!-- Sobre -->
                        <div class="tab-pane {{ (!isset($abaAtiva) || $abaAtiva == 'sobre') ? 'active' : '' }}" id="tab-sobre">
                            <h3 class="fw-bold mb-3">Sobre o Salão</h3>
                            <p class="mb-4">{{ $salao->descricao }}</p>
                            <h5 class="fw-semibold mb-3 mt-4" style="color:#ff69b4;"><i class="material-icons me-2">style</i>Comodidades</h5>
                            <div class="row g-3 mb-3 amenities-row">
                                @foreach($comodidadesFormatadas as $categoria)
                                @foreach($categoria['items'] as $item)
                                @if($item['selected'])
                                <div class="col-md-3 col-6">
                                    <div class="amenity-box bg-light rounded-3 p-3 text-center">
                                        <i class="material-icons text-pink amenity-icon mb-2">{{ $item['icone'] }}</i>
                                        <div>{{ $item['nome'] }}</div>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                                @endforeach
                            </div>
                        </div>
                        <!-- Serviços -->
                        <div class="tab-pane {{ (isset($abaAtiva) && $abaAtiva == 'servicos') ? 'active' : '' }}" id="tab-servicos">
                            @if($servicos->isNotEmpty())
                            <h3 class="fw-bold mb-4">Nossos Serviços</h3>
                            <div class="highlight-service position-relative mb-5">
                                <div id="servicosCarousel" class="carousel-custom">
                                    @foreach($servicos as $idx => $servico)
                                    <div class="carousel-slide {{ $idx === 0 ? 'active' : '' }}">
                                        <div class="servico-card-horizontal p-4 bg-white rounded-4 shadow-sm d-flex flex-column flex-md-row align-items-stretch gap-4">
                                            <div class="servico-img-col d-flex align-items-center justify-content-center mb-3 mb-md-0" style="min-width:280px; max-width:380px;">
                                                <img src="{{ $servico['imagem_url'] ?? asset('images/default-service.jpg') }}" alt="{{ $servico['nome'] }}" class="img-fluid rounded-4 shadow" style="width:100%; max-width:360px; height:240px; object-fit:cover;">
                                            </div>
                                            <div class="servico-info-col flex-fill d-flex flex-column justify-content-between">
                                                <div>
                                                    <h4 class="fw-bold mb-2 text-pink">{{ $servico['nome'] }}</h4>
                                                    <p class="text-muted mb-3">{{ $servico['descricao'] }}</p>
                                                    @if(isset($servico['caracteristicas']) && is_array($servico['caracteristicas']) && count($servico['caracteristicas']))
                                                    <ul class="servico-caracteristicas mb-3">
                                                        @foreach($servico['caracteristicas'] as $carac)
                                                        <li><i class="fas fa-check-circle text-pink me-2"></i>{{ $carac }}</li>
                                                        @endforeach
                                                    </ul>
                                                    @endif
                                                </div>
                                                <div class="d-flex flex-wrap align-items-center gap-4 mt-2">
                                                    <div class="servico-preco-duracao">
                                                        <div class="fw-bold text-pink" style="font-size:1.3rem;">{{ number_format($servico['preco'], 2, ',', '.') }} MT</div>
                                                        <div class="text-muted"><i class="far fa-clock me-1"></i>{{ $servico['duracao'] }} min</div>
                                                    </div>
                                                    <div class="servico-actions d-flex gap-2 mt-2 mt-md-0">
                                                        <button class="btn-details btn-schedule" data-servico-id="{{ $servico['id'] }}">
                                                            <i class="far fa-calendar-alt me-2"></i>Agendar
                                                        </button>
                                                        <button class="btn btn-gallery" data-bs-toggle="modal" data-bs-target="#galeriaServicoModal" data-servico-id="{{ $servico['id'] }}">
                                                            <i class="far fa-images me-2"></i>Ver Fotos
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="carousel-controls mt-3">
                                    <button class="carousel-arrow" id="carouselPrev"><i class="fas fa-chevron-left"></i></button>
                                    <div class="carousel-dots">
                                        @foreach($servicos as $idx => $servico)
                                        <button class="carousel-dot {{ $idx === 0 ? 'active' : '' }}" data-slide="{{ $idx }}"></button>
                                        @endforeach
                                    </div>
                                    <button class="carousel-arrow" id="carouselNext"><i class="fas fa-chevron-right"></i></button>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-info">Nenhum serviço cadastrado para este salão.</div>
                            @endif
                        </div>
                        <!-- Horários -->
                        <div class="tab-pane {{ (isset($abaAtiva) && $abaAtiva == 'horarios') ? 'active' : '' }}" id="tab-horarios">
                            <h3 class="fw-bold mb-4">Horários de Funcionamento</h3>
                            <div class="row g-3 mb-3">
                                @foreach($horarios as $horario)
                                <div class="col-md-4 col-6">
                                    <div class="bg-light rounded-3 p-3 text-center horario-box">
                                        <strong>{{ $horario['dia'] }}</strong><br>
                                        {{ $horario['abertura'] }} - {{ $horario['fechamento'] }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="alert alert-light mt-3" style="color:#ff69b4; font-size:1rem;">
                                <i class="fas fa-info-circle me-2"></i>Os horários podem variar em feriados. Entre em contato para confirmar.
                            </div>
                        </div>
                    </div>
                    <!-- Grid de Serviços -->
                    <h5 class="fw-bold mb-3">Todos os Serviços</h5>
                    <div class="row g-4">
                        @foreach($servicos as $servico)
                        <div class="col-md-6">
                            <div class="service-card p-4 h-100 bg-white rounded-4 shadow-sm text-center">
                                <img src="{{ $servico['imagem_url'] ?? asset('images/default-service.jpg') }}" alt="{{ $servico['nome'] }}" class="mb-3 rounded-3" style="width:100%; height:120px; object-fit:cover;">
                                <h6 class="fw-bold mb-1">{{ $servico['nome'] }}</h6>
                                <p class="text-muted mb-2">{{ $servico['descricao'] }}</p>
                                <div class="fw-bold mb-2" style="color:#ff69b4;"> {{ number_format($servico['preco'], 2, ',', '.') }} MT</div>
                                <button class="btn-details btn-agendar-servico" data-servico-id="{{ $servico['id'] }}">
                                    <i class="far fa-calendar-alt me-2"></i>Agendar
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <!-- Sidebar -->
                <div class="col-lg-4"></div>
            </div>
        </div>
    </div>

    <!-- Modal Galeria de Fotos do Serviço -->
    <div class="modal fade" id="galeriaServicoModal" tabindex="-1" aria-labelledby="galeriaServicoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 py-2">
                    <h5 class="modal-title fw-bold" id="galeriaServicoModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="galeriaServicoCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <!-- As imagens serão carregadas via JavaScript -->
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#galeriaServicoCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#galeriaServicoCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Próximo</span>
                        </button>
                    </div>
                    <div class="mini-gallery-container p-2 bg-light">
                        <div class="row g-1" id="servicoMiniaturas">
                            <!-- As miniaturas serão carregadas via JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Agendamento de Serviço -->
    <div class="modal fade" id="agendarModal" tabindex="-1" aria-labelledby="agendarModalLabel" aria-hidden="true" data-salao-id="{{ $salao->id }}">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="position: relative;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="agendarModalLabel">Agendar Serviço</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <!-- Loader Overlay para o modal de agendamento -->
                    <div id="agendarLoaderOverlay" style="display:none; position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.85); z-index: 1055; align-items: center; justify-content: center; border-radius: 16px;">
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                            <div class="spinner-border text-pink" style="width: 3rem; height: 3rem;" role="status"></div>
                            <div class="fw-bold mt-3 text-pink" style="font-size:1.2rem;">Processando agendamento...</div>
                        </div>
                    </div>
                    <form id="formAgendamento">
                        <!-- Informações do Cliente -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Informações do Cliente</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nome</label>
                                    <input type="text" class="form-control" name="nome" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Telefone</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-bold" id="prefixoTelefone">+258</span>
                                        <input type="text" class="form-control" name="telefone" id="telefoneCliente" maxlength="9" pattern="[0-9]{9}" required placeholder="Ex: 841234567" aria-describedby="prefixoTelefone">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                            </div>
                        </div>

                        <!-- Seleção de Serviços -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Selecione os Serviços</h6>
                            <div class="row g-3" id="servicosContainer">
                                @foreach($servicos as $servico)
                                <div class="col-md-6">
                                    <div class="servico-mini-card" data-servico-id="{{ $servico['id'] }}">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="servico-nome mb-2">{{ $servico['nome'] }}</h6>
                                                <div class="servico-preco text-pink fw-bold mb-1">{{ number_format($servico['preco'], 2, ',', '.') }} MT</div>
                                                <div class="servico-duracao text-muted small">
                                                    <i class="far fa-clock me-1"></i>{{ $servico['duracao'] }} min
                                                </div>
                                            </div>
                                            <div class="servico-check">
                                                <i class="fas fa-check"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Data e Horário -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Data e Horário</h6>
                            <div class="row g-3">
                                <div class="col-md-6 agendamento-col">
                                    <div class="calendar-container bg-white rounded-3 p-3 shadow-sm">
                                        <div class="calendar-header d-flex justify-content-between align-items-center mb-3">
                                            <button type="button" class="btn btn-link text-pink" id="prevMonth">
                                                <i class="fas fa-chevron-left"></i>
                                            </button>
                                            <h5 class="calendar-title mb-0 text-pink" id="currentMonth"></h5>
                                            <button type="button" class="btn btn-link text-pink" id="nextMonth">
                                                <i class="fas fa-chevron-right"></i>
                                            </button>
                                        </div>
                                        <div class="calendar-grid" id="calendarGrid"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 agendamento-col">
                                    <h6 class="fw-bold mb-3">Horários Disponíveis</h6>
                                    <div class="horarios-container bg-white rounded-3 p-3 shadow-sm">

                                        <div id="horariosContainer">
                                            <div class="text-center p-3">
                                                <div class="spinner-border text-pink" role="status"></div>
                                                <p class="mt-2 text-muted">Selecione uma data para ver os horários disponíveis</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Observações -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Observações</h6>
                            <textarea class="form-control" name="observacoes" rows="3" placeholder="Adicione observações ou pedidos especiais..."></textarea>
                        </div>
                        <!-- Foto de referência (opcional) -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto de referência (opcional)</label>
                            <input type="file" class="form-control" name="foto_referencia" id="fotoReferenciaInput" accept="image/*">
                            <div class="mt-2" id="preview-foto-referencia"></div>
                            <small class="text-muted">Envie uma foto do modelo desejado, se quiser.</small>
                        </div>
                        <!-- Modal para preview ampliado da foto de referência -->
                        <div class="modal fade" id="modalFotoReferencia" tabindex="-1" aria-labelledby="modalFotoReferenciaLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content bg-dark text-center border-0">
                                    <div class="modal-header border-0 justify-content-end">
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                    </div>
                                    <div class="modal-body p-0">
                                        <img id="imgModalFotoReferencia" src="" alt="Foto de referência" style="max-width:100%; max-height:70vh; border-radius:12px; margin:auto; display:block;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Participantes -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-0 mb-3">Participantes</h6>
                            <div id="participantesContainer">
                                <!-- Os participantes serão adicionados dinamicamente aqui -->
                            </div>
                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="btnAddParticipante">
                                    <i class="fas fa-plus me-2"></i>Adicionar Participante
                                </button>
                            </div>
                        </div>

                        <!-- Campos ocultos para data e horário -->
                        <input type="hidden" name="data">
                        <input type="hidden" name="horario">

                        <!-- Resumo da Seleção (agora no final) -->
                        <div class="mb-4" id="resumoSelecao" style="display: none;">
                            <!-- Novo conteúdo do resumo será inserido via JS -->
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn-details">
                                <i class="fas fa-check me-2"></i>Confirmar Agendamento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Sucesso com Código da Reserva -->
    <div class="modal fade" id="salao-modal-success" tabindex="-1" aria-labelledby="salaoModalSuccessLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: #fff; border-radius: 18px; box-shadow: 0 8px 40px 0 rgba(124, 58, 237, 0.18), 0 1.5px 8px 0 rgba(255, 105, 180, 0.10); border: 2.5px solid #ff69b4;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="salaoModalSuccessLabel">Sucesso!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="fas fa-check-circle text-success fa-4x mb-3"></i>
                    <p class="mb-2">Agendamento realizado com sucesso!</p>
                    <div class="alert alert-light border-pink mt-3" style="font-size:1.1rem;">
                        <span class="fw-bold">Código da Reserva:</span><br>
                        <span id="codigoReserva" class="text-pink fs-5 fw-bold" style="letter-spacing:2px;"></span>
                        <button class="btn btn-sm btn-outline-pink ms-2" id="btnCopiarCodigo" title="Copiar código"><i class="fas fa-copy"></i></button>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn-details" data-bs-dismiss="modal">
                        <i class="fas fa-check me-2"></i>OK
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Erro -->
    <div class="modal fade" id="salao-modal-error" tabindex="-1" aria-labelledby="salaoModalErrorLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: #fff; border-radius: 18px; box-shadow: 0 8px 40px 0 rgba(124, 58, 237, 0.18), 0 1.5px 8px 0 rgba(255, 105, 180, 0.10); border: 2.5px solid #ff69b4;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="salaoModalErrorLabel">Ops!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="fas fa-exclamation-circle text-danger fa-4x mb-3"></i>
                    <p class="mb-0" id="salao-modal-error-message">Erro ao processar a requisição</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn-details" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Fechar
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .btn-pink {
            background: #ff69b4;
            color: #fff;
            border: none;
        }

        .btn-pink:hover,
        .btn-outline-pink:hover {
            background: #092143e6;
            color: #fff;
        }

        .btn-outline-pink {
            border: 2px solid #e6a756;
            color: #092143e6;
            background: #fff;
        }

        .text-pink {
            color: #092143e6;
        }

        .border-pink {
            border-color: #ff69b4 !important;
        }

        .mini-gallery {
            align-items: flex-end;
            padding-bottom: 8px;
            background: none !important;
            box-shadow: none !important;
        }

        .mini-thumb {
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
            border: 2px solid #fff;
        }

        .mini-thumb:hover {
            opacity: 0.8;
        }

        .bg-white {
            background: #fff !important;
        }

        .dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin: 0 2px;
        }

        .bg-pink {
            background: #ff69b4 !important;
        }

        @media (max-width: 767px) {
            .mini-gallery {
                bottom: 4px;
            }

            .mini-thumb {
                width: 44px;
                height: 44px;
            }
        }

        .btn-gallery {
            background: #7c3aed;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-gallery:hover {
            background: #6d28d9;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(124, 58, 237, 0.25);
        }

        .highlight-service {
            transition: box-shadow 0.2s;
            box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.06);
        }

        .highlight-service h3,
        .highlight-service h4 {
            letter-spacing: -1px;
        }

        .highlight-service ul li i {
            font-size: 1.1em;
            vertical-align: middle;
        }

        .highlight-service .btn {
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.05rem;
        }

        .highlight-service .badge {
            border-radius: 50px;
            font-weight: 500;
        }

        /* Tabs estilo moderno */
        #salaoTabs {
            background: none;
            box-shadow: none;
            border-radius: 0;
            padding: 0;
            margin-bottom: 2rem;
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        #salaoTabs .nav-link {
            border-radius: 24px;
            color: #222;
            font-weight: 500;
            background: transparent;
            padding: 8px 28px;
            transition: background 0.2s, color 0.2s;
            margin: 0 2px;
        }

        #salaoTabs .nav-link.active,
        #salaoTabs .nav-link:focus,
        #salaoTabs .nav-link:hover {
            background: #ff69b4;
            color: #fff;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.08);
        }

        /* Carrossel custom */
        .highlight-service .carousel-controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 18px;
            margin-top: 1.5rem;
        }

        .carousel-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #eee;
            margin: 0;
            border: none;
            transition: all 0.3s ease;
            cursor: pointer;
            padding: 0;
        }

        .carousel-dot:hover {
            background: #ffd1e6;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.25);
        }

        .carousel-dot.active {
            background: #e6a756;
            transform: scale(1.2);
            box-shadow: 0 2px 12px rgba(255, 105, 180, 0.4);
        }

        .carousel-arrow {
            background: #fff;
            border: 1.5px solid #eee;
            color: #e6a756;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .carousel-arrow:hover {
            background: #e6a756;
            border-color: #ff69b4;
            color: #fff;
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.3);
        }

        /* Painel universal para abas */
        .tab-content-panel {
            border: 1px solid #f3f3f3;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.06);
            margin-bottom: 2rem;
        }

        .amenities-row .amenity-box {
            min-height: 90px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 1.08rem;
            font-weight: 500;
            letter-spacing: -0.5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            transition: box-shadow 0.2s;
        }

        .amenity-box:hover {
            box-shadow: 0 4px 16px rgba(255, 105, 180, 0.10);
        }

        .amenity-icon {
            font-size: 2rem;
            display: block;
            margin-bottom: 0.25rem;
        }

        .horario-box {
            font-size: 1.08rem;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            min-height: 80px;
            transition: box-shadow 0.2s;
        }

        .horario-box strong {
            color: #ff69b4;
            font-size: 1.1em;
        }

        /* --- MODO NOTURNO DETALHES --- */
        [data-theme="dark"] .bg-white,
        [data-theme="dark"] .tab-content-panel,
        [data-theme="dark"] .service-card,
        [data-theme="dark"] .highlight-service,
        [data-theme="dark"] .amenity-box,
        [data-theme="dark"] .horario-box {
            background: #23232b !important;
            color: #f8f9fa !important;
            border-color: #404040 !important;
            box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.18) !important;
        }

        [data-theme="dark"] .tab-content-panel {
            border: 1px solid #404040 !important;
        }

        [data-theme="dark"] .card,
        [data-theme="dark"] .shadow-sm {
            background: #23232b !important;
            color: #f8f9fa !important;
            border-color: #404040 !important;
        }

        [data-theme="dark"] .mini-thumb {
            border: 2px solid #23232b !important;
            background: #18181f !important;
        }

        [data-theme="dark"] .mini-thumb:hover {
            box-shadow: 0 0 0 3px #ff69b4;
        }

        [data-theme="dark"] .btn-pink,
        [data-theme="dark"] .btn-pink:hover {
            background: #ff69b4 !important;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-outline-pink {
            border: 2px solid #ff69b4 !important;
            color: #ff69b4 !important;
            background: #23232b !important;
        }

        [data-theme="dark"] .btn-outline-pink:hover {
            background: #ff69b4 !important;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-gallery {
            background: #9c27b0 !important;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-gallery:hover {
            background: #7c3aed !important;
        }

        [data-theme="dark"] #salaoTabs .nav-link {
            color: #f8f9fa !important;
            background: transparent !important;
        }

        [data-theme="dark"] #salaoTabs .nav-link.active,
        [data-theme="dark"] #salaoTabs .nav-link:focus,
        [data-theme="dark"] #salaoTabs .nav-link:hover {
            background: #ff69b4 !important;
            color: #fff !important;
        }

        [data-theme="dark"] .carousel-dot {
            background: #444 !important;
        }

        [data-theme="dark"] .carousel-dot.active {
            background: #ff69b4 !important;
        }

        [data-theme="dark"] .carousel-arrow {
            background: #23232b !important;
            border: 1.5px solid #444 !important;
            color: #ff69b4 !important;
        }

        [data-theme="dark"] .carousel-arrow:hover {
            background: #ff69b4 !important;
            color: #fff !important;
            border: 1.5px solid #ff69b4 !important;
        }

        [data-theme="dark"] .text-muted,
        [data-theme="dark"] .text-dark {
            color: #adb5bd !important;
        }

        [data-theme="dark"] .fw-bold,
        [data-theme="dark"] h1,
        [data-theme="dark"] h3,
        [data-theme="dark"] h5,
        [data-theme="dark"] h6 {
            color: #fff !important;
        }

        [data-theme="dark"] .badge.bg-light {
            background: #343a40 !important;
            color: #ffd700 !important;
        }

        [data-theme="dark"] .alert-light {
            background: #23232b !important;
            color: #ff69b4 !important;
            border-color: #404040 !important;
        }

        /* Estilos para o Modal de Galeria */
        .modal-content {
            border-radius: 16px;
            overflow: hidden;
            border: none;
            height: calc(100vh - 200px);
            max-height: 700px;
        }

        .modal-header {
            padding: 0.75rem 1rem;
            background: #fff;
            position: relative;
            z-index: 1;
        }

        .modal-body {
            display: flex;
            flex-direction: column;
            height: calc(100% - 49px);
            /* 49px é a altura do header */
        }

        #galeriaServicoCarousel {
            flex: 1;
            background: #000;
            position: relative;
            overflow: hidden;
        }

        #galeriaServicoCarousel .carousel-inner,
        #galeriaServicoCarousel .carousel-item {
            height: 100%;
        }

        #galeriaServicoCarousel .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #000;
        }

        .mini-gallery-container {
            border-top: 1px solid #eee;
            background: #fff;
            padding: 8px;
        }

        .mini-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            border-radius: 8px;
        }

        .mini-thumb:hover,
        .mini-thumb.active {
            border-color: #ff69b4;
            transform: scale(1.05);
        }

        .carousel-control-prev,
        .carousel-control-next {
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.7;
        }

        .carousel-control-prev {
            left: 20px;
        }

        .carousel-control-next {
            right: 20px;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 1;
        }

        /* Modo escuro */
        [data-theme="dark"] .modal-header,
        [data-theme="dark"] .mini-gallery-container {
            background: #23232b !important;
            border-color: #404040;
        }

        [data-theme="dark"] .modal-content {
            background: #18181f;
        }

        [data-theme="dark"] #galeriaServicoCarousel {
            background: #000;
        }

        #servicoMiniaturas {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 4px;
            scrollbar-width: thin;
            scrollbar-color: #e6a756 #f0f0f0;
        }

        #servicoMiniaturas::-webkit-scrollbar {
            height: 6px;
        }

        #servicoMiniaturas::-webkit-scrollbar-track {
            background: #f0f0f0;
            border-radius: 10px;
        }

        #servicoMiniaturas::-webkit-scrollbar-thumb {
            background: #e6a756;
            border-radius: 10px;
        }

        [data-theme="dark"] #servicoMiniaturas::-webkit-scrollbar-track {
            background: #2d2d37;
        }

        /* Estilos específicos para as tabs */
        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Ajuste para o conteúdo das tabs */
        #tab-content {
            min-height: 300px;
        }

        /* Estilo ativo para as tabs */
        #salaoTabs .nav-link {
            color: #666;
            background: transparent;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        #salaoTabs .nav-link:hover {
            color: #e6a756;
            background: rgba(255, 105, 180, 0.1);
        }

        #salaoTabs .nav-link.active {
            color: #fff;
            background: #e6a756;
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.2);
        }

        [data-theme="dark"] #salaoTabs .nav-link {
            color: #adb5bd;
        }

        [data-theme="dark"] #salaoTabs .nav-link:hover {
            color: #ff69b4;
            background: rgba(255, 105, 180, 0.15);
        }

        [data-theme="dark"] #salaoTabs .nav-link.active {
            color: #fff;
            background: #ff69b4;
        }

        .btn-schedule {
            background: #e6a756;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-schedule:hover {
            background: #e055a1;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 105, 180, 0.25);
        }

        .carousel-navigation {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-top: 1.5rem;
            padding: 0.5rem;
        }

        .nav-arrow {
            background: #fff;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff69b4;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .nav-arrow:hover {
            background: #e6a756;
            color: #fff;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.2);
        }

        /* Modo escuro */
        [data-theme="dark"] .btn-schedule {
            background: #ff69b4;
            color: #fff;
        }

        [data-theme="dark"] .btn-schedule:hover {
            background: #e055a1;
        }

        [data-theme="dark"] .nav-arrow {
            background: #2d2d37;
            color: #ff69b4;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        [data-theme="dark"] .nav-arrow:hover {
            background: #ff69b4;
            color: #fff;
        }

        .service-title {
            font-size: 2rem;
            font-weight: 600;
            color: #ff69b4;
            margin-bottom: 0.5rem;
        }

        .service-description {
            font-size: 1rem;
            color: #666;
            margin-bottom: 1.5rem;
        }

        .price-tag h3 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #ff69b4;
            margin: 0;
        }

        .duration-tag {
            font-size: 1.1rem;
            color: #666;
        }

        .duration-tag i {
            color: #ff69b4;
            font-size: 1.2rem;
        }

        .service-actions {
            margin-top: auto;
        }

        /* Modo escuro */
        [data-theme="dark"] .service-description {
            color: #adb5bd;
        }

        [data-theme="dark"] .duration-tag {
            color: #adb5bd;
        }

        [data-theme="dark"] .duration-tag i {
            color: #ff69b4;
        }

        /* Estilos para o Modal de Agendamento */
        #agendarModal .modal-content {
            max-height: 90vh;
            border-radius: 16px;
            overflow: hidden;
        }

        #agendarModal .modal-body {
            max-height: calc(90vh - 130px);
            /* 130px é a soma das alturas do header e footer */
            overflow-y: auto;
            padding: 1.5rem;
        }

        /* Estilização da scrollbar */
        #agendarModal .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        #agendarModal .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        #agendarModal .modal-body::-webkit-scrollbar-thumb {
            background: #ff69b4;
            border-radius: 4px;
        }

        #agendarModal .modal-body::-webkit-scrollbar-thumb:hover {
            background: #e055a1;
        }

        /* Modo escuro */
        [data-theme="dark"] #agendarModal .modal-body::-webkit-scrollbar-track {
            background: #2d2d37;
        }

        [data-theme="dark"] #agendarModal .modal-body::-webkit-scrollbar-thumb {
            background: #ff69b4;
        }

        [data-theme="dark"] #agendarModal .modal-body::-webkit-scrollbar-thumb:hover {
            background: #e055a1;
        }

        /* Ajustes para o conteúdo do modal */
        #agendarModal .participante-block {
            background: #fff;
            border: 1px solid #eee;
            transition: all 0.3s ease;
        }

        #agendarModal .participante-block:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        [data-theme="dark"] #agendarModal .participante-block {
            background: #23232b;
            border-color: #404040;
        }

        [data-theme="dark"] #agendarModal .participante-block:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Mantém o header e footer fixos */
        #agendarModal .modal-header,
        #agendarModal .modal-footer {
            background: #fff;
            position: sticky;
            z-index: 1020;
        }

        #agendarModal .modal-header {
            top: 0;
        }

        #agendarModal .modal-footer {
            bottom: 0;
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
        }

        [data-theme="dark"] #agendarModal .modal-header,
        [data-theme="dark"] #agendarModal .modal-footer {
            background: #23232b;
        }

        [data-theme="dark"] #agendarModal .modal-footer {
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.2);
        }

        .resumo-reserva {
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            margin-top: 20px;
        }

        .participante-resumo {
            background-color: white;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .participante-resumo h5 {
            color: #333;
            margin-bottom: 12px;
            font-size: 1rem;
        }

        .servicos-lista {
            margin-bottom: 10px;
        }

        .servico-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .servico-nome {
            color: #666;
        }

        .servico-preco {
            color: #28a745;
            font-weight: 500;
        }

        .total-participante {
            margin-top: 10px;
            text-align: right;
            color: #666;
        }

        .total-geral {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #dee2e6;
            text-align: right;
            font-size: 1.1rem;
            color: #28a745;
        }

        /* Dark mode */
        @media (prefers-color-scheme: dark) {
            .resumo-reserva {
                background-color: #2d3238;
            }

            .participante-resumo {
                background-color: #343a40;
            }

            .participante-resumo h5 {
                color: #e9ecef;
            }

            .servico-item {
                border-bottom-color: #495057;
            }

            .servico-nome {
                color: #adb5bd;
            }

            .total-participante {
                color: #adb5bd;
            }

            .total-geral {
                border-top-color: #495057;
            }
        }

        /* Estilos para os mini-cards de serviços */
        .servico-mini-card {
            background: #fff;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .servico-mini-card:hover {
            border-color: #ff69b4;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.15);
        }

        .servico-mini-card.selected {
            border-color: #ff69b4;
            background: #fff5f9;
        }

        .servico-mini-card .servico-nome {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }

        .servico-mini-card .servico-preco {
            font-weight: 600;
            color: #ff69b4;
            margin-bottom: 0.25rem;
        }

        .servico-mini-card .servico-duracao {
            font-size: 0.875rem;
            color: #718096;
        }

        .servico-mini-card .servico-check {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #ff69b4;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: scale(0.5);
            transition: all 0.2s ease;
        }

        .servico-mini-card.selected .servico-check {
            opacity: 1;
            transform: scale(1);
        }

        .servico-mini-card .servico-check i {
            color: #fff;
            font-size: 0.875rem;
        }

        /* Estilos para o modo escuro */
        [data-theme="dark"] .servico-mini-card {
            background: #2d2d37;
            border-color: #3f3f4a;
        }

        [data-theme="dark"] .servico-mini-card:hover {
            border-color: #ff69b4;
            background: #363642;
        }

        [data-theme="dark"] .servico-mini-card.selected {
            background: #3a2a33;
        }

        [data-theme="dark"] .servico-mini-card .servico-nome {
            color: #e2e8f0;
        }

        [data-theme="dark"] .servico-mini-card .servico-duracao {
            color: #a0aec0;
        }

        /* Estilos para os badges de serviço */
        .servicos-selecionados .badge {
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            background: #ff69b4;
            color: #fff;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .servicos-selecionados .badge .btn-close {
            font-size: 0.75rem;
            padding: 0.25rem;
            margin-left: 0.25rem;
            opacity: 0.75;
            transition: opacity 0.2s ease;
        }

        .servicos-selecionados .badge .btn-close:hover {
            opacity: 1;
        }

        /* Estilos para o resumo da reserva */
        #resumoReserva {
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        [data-theme="dark"] #resumoReserva {
            background: #2d2d37;
            border-color: #3f3f4a;
        }

        #resumoReserva .total-geral {
            border-top: 1px solid #e2e8f0;
            padding-top: 1rem;
            margin-top: 1rem;
        }

        [data-theme="dark"] #resumoReserva .total-geral {
            border-color: #3f3f4a;
        }

        /* Estilos para o Modal de Agendamento */
        .servico-card {
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .servico-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .servico-card.selected {
            border-color: #ff69b4;
            background-color: #fff5f9;
        }

        .servico-card .form-check {
            position: absolute;
            top: 1rem;
            right: 1rem;
        }

        .form-check-input:checked {
            background-color: #ff69b4;
            border-color: #ff69b4;
        }

        #servicosContainer .card-body {
            padding: 1.5rem;
        }

        #servicosContainer .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        #servicosContainer .card-text {
            color: #666;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        #resumoAgendamento {
            font-size: 0.95rem;
        }

        #resumoAgendamento .servico-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        #resumoAgendamento .servico-item:last-child {
            border-bottom: none;
        }

        #resumoAgendamento .total {
            font-size: 1.2rem;
            font-weight: 600;
            color: #ff69b4;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px solid #e9ecef;
        }

        /* Dark mode */
        [data-theme="dark"] .servico-card {
            background: #2d2d37;
            border-color: #3f3f4a;
        }

        [data-theme="dark"] .servico-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        [data-theme="dark"] .servico-card.selected {
            background: #3a2a33;
            border-color: #ff69b4;
        }

        [data-theme="dark"] #servicosContainer .card-title {
            color: #e2e8f0;
        }

        [data-theme="dark"] #servicosContainer .card-text {
            color: #a0aec0;
        }

        [data-theme="dark"] #resumoAgendamento .servico-item {
            border-color: #3f3f4a;
        }

        [data-theme="dark"] #resumoAgendamento .total {
            border-color: #3f3f4a;
        }

        /* Estilos para os horários disponíveis */
        .salao-modal-horario-funcionamento {
            background: #fff;
            border: 1.5px solid #ff69b4;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(255, 105, 180, 0.07);
        }

        .salao-modal-horarios {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 16px;
            max-height: 300px;
            overflow-y: auto;
        }

        .horario-item {
            background: #fff;
            border: 2px solid #ff69b4;
            border-radius: 12px;
            padding: 18px 0 12px 0;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(.4, 0, .2, 1);
            color: #c2185b;
            font-weight: 600;
            font-size: 1.13rem;
            position: relative;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.04);
            z-index: 1;
        }

        .horario-item:not(.disabled):hover {
            border-color: #ff69b4;
            background: linear-gradient(90deg, #fff0f7 0%, #ffe3f2 100%);
            color: #b1004b;
            box-shadow: 0 6px 18px rgba(255, 105, 180, 0.13);
            transform: translateY(-2px) scale(1.04);
        }

        .horario-item.selected {
            background: linear-gradient(135deg, #ff69b4 0%, #ffb6d5 100%);
            color: #3a003a;
            border-color: #fff;
            box-shadow: 0 6px 24px 0 rgba(255, 105, 180, 0.22);
            font-weight: 700;
            outline: 2.5px solid #fff;
            outline-offset: -4px;
        }

        .horario-item.selected::after {
            content: '\2714';
            position: absolute;
            top: 8px;
            right: 14px;
            font-size: 1.2em;
            color: #fff;
            background: #c2185b;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.18);
            z-index: 2;
            font-weight: bold;
        }

        .horario-item.disabled {
            opacity: 0.6;
            cursor: not-allowed;
            background: #f3f3f3;
            border-color: #e0e0e0;
            color: #b0b0b0;
            box-shadow: none;
        }

        .horario-texto {
            font-size: 1.15rem;
            font-weight: 700;
            display: block;
            letter-spacing: 0.5px;
        }

        .horario-status {
            font-size: 0.85rem;
            display: block;
            margin-top: 4px;
            color: #b0b0b0;
            font-weight: 500;
        }

        @media (max-width: 600px) {
            .salao-modal-horarios {
                grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
            }
        }

        /* Sobrescrever .btn-outline-primary para roxo do sistema */
        .btn-outline-primary {
            --bs-btn-color: #7c3aed;
            --bs-btn-border-color: #7c3aed;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #7c3aed;
            --bs-btn-hover-border-color: #7c3aed;
            --bs-btn-focus-shadow-rgb: 124, 58, 237;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #7c3aed;
            --bs-btn-active-border-color: #7c3aed;
            --bs-btn-disabled-color: #7c3aed;
            --bs-btn-disabled-bg: transparent;
            --bs-btn-disabled-border-color: #7c3aed;
            --bs-gradient: none;
            background: var(--gradient, linear-gradient(90deg, #ff69b4 0%, #7c3aed 100%));
            color: var(--white, #fff);
            border-color: none;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-primary:active {
            background: var(--gradient, linear-gradient(90deg, #e6a756 0%, #7c3aed 100%));
            color: var(--white, #fff);
            border-color: none;
            box-shadow: 0 4px 16px rgba(255, 105, 180, 0.13);
        }


        .btn-details {
            margin-top: auto;
            background: var(--gradient, linear-gradient(90deg, #ff69b4 0%, #7c3aed 100%));
            border: none;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            color: var(--white, #fff);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: var(--transition, 0.3s cubic-bezier(.4, 0, .2, 1));
            text-align: center;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
            z-index: 1;
            box-shadow: 0 4px 16px rgba(255, 105, 180, 0.13);
        }

        .btn-details::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: translateX(-100%);
            transition: 0.6s;
            z-index: -1;
        }

        .btn-details:hover::before {
            transform: translateX(100%);
        }

        .btn-details:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 20px rgba(255, 105, 180, 0.22);
        }

        .btn-details.btn-sm {
            padding: 0.5rem 1.1rem;
            font-size: 0.98rem;
            border-radius: 8px;
        }

        .calendar-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .calendar-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 0.5rem;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .calendar-day:hover {
            background: #f8f9fa;
        }

        .calendar-day.available {
            color: #333;
            font-weight: 500;
        }

        .calendar-day.unavailable {
            color: #ccc;
            pointer-events: none;
        }

        .calendar-day.selected {
            background: #ff69b4;
            color: white;
        }

        .calendar-day-header {
            text-align: center;
            font-weight: 600;
            color: #666;
            font-size: 0.9rem;
            padding: 0.5rem 0;
        }

        /* Estilos para os horários */
        .horarios-container {
            height: 100%;
            min-height: 300px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .horarios-container h6 {
            margin-bottom: 1rem;
        }

        #horariosContainer {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .horario-item {
            display: inline-block;
            padding: 0.5rem 1rem;
            margin: 0.25rem;
            border: 1px solid #ff69b4;
            border-radius: 50px;
            color: #ff69b4;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .horario-item:hover {
            background: #fff5f9;
            transform: translateY(-1px);
        }

        .horario-item.selected {
            background: #ff69b4;
            color: white;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.3);
        }

        .horario-item.disabled {
            border-color: #ddd;
            color: #999;
            cursor: not-allowed;
            background: #f8f9fa;
        }


        /* Estilo customizado para o campo de upload de foto de referência */
        #fotoReferenciaInput {
            border: 2px dashed #ff69b4;
            background: #fff5f9;
            color: #7c3aed;
            padding: 1.1rem 1rem;
            border-radius: 12px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        #fotoReferenciaInput:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 2px #e9d5ff;
            background: #fff;
        }

        #fotoReferenciaInput::-webkit-file-upload-button {
            background: linear-gradient(90deg, #ff69b4 0%, #7c3aed 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
            content: 'Selecionar arquivo';
        }

        #fotoReferenciaInput::file-selector-button {
            background: linear-gradient(90deg, #ff69b4 0%, #7c3aed 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
            content: 'Selecionar arquivo';
        }

        #fotoReferenciaInput::-webkit-file-upload-button:after,
        #fotoReferenciaInput::file-selector-button:after {
            content: 'Selecionar arquivo';
        }

        #fotoReferenciaInput::-webkit-file-upload-button:hover,
        #fotoReferenciaInput::file-selector-button:hover {
            background: linear-gradient(90deg, #7c3aed 0%, #ff69b4 100%);
        }

        #preview-foto-referencia img {
            margin-top: 8px;
            border: 2px solid #ff69b4;
            background: #fff;
            cursor: pointer;
            transition: box-shadow 0.2s;
        }

        #preview-foto-referencia img:hover {
            box-shadow: 0 0 0 4px #7c3aed33;
        }


        /* Scrollbar personalizada */
        .horarios-container::-webkit-scrollbar {
            width: 6px;
        }

        .horarios-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .horarios-container::-webkit-scrollbar-thumb {
            background: #ff69b4;
            border-radius: 3px;
        }

        .horarios-container::-webkit-scrollbar-thumb:hover {
            background: #e055a1;
        }

        /* Modo escuro */
        [data-theme="dark"] .calendar-container,
        [data-theme="dark"] .horarios-container {
            background: #2d2d37 !important;
            border-color: #404040 !important;
        }

        [data-theme="dark"] .calendar-day {
            color: #adb5bd;
        }

        [data-theme="dark"] .calendar-day:hover {
            background: #3a2a33;
            color: #ff69b4;
        }

        [data-theme="dark"] .calendar-day.available {
            color: #e2e8f0;
        }

        [data-theme="dark"] .calendar-day.unavailable {
            color: #495057;
        }

        [data-theme="dark"] .calendar-day.selected {
            background: #ff69b4;
            color: white;
        }

        [data-theme="dark"] .calendar-day-header {
            color: #adb5bd;
        }

        [data-theme="dark"] .horario-item {
            border-color: #ff69b4;
            color: #ff69b4;
        }

        [data-theme="dark"] .horario-item:hover {
            background: #3a2a33;
        }

        [data-theme="dark"] .horario-item.selected {
            background: #ff69b4;
            color: white;
        }

        [data-theme="dark"] .horario-item.disabled {
            border-color: #495057;
            color: #6c757d;
            background: #343a40;
        }

        [data-theme="dark"] .horarios-container::-webkit-scrollbar-track {
            background: #343a40;
        }

        [data-theme="dark"] .horarios-container::-webkit-scrollbar-thumb {
            background: #ff69b4;
        }

        /* Ajuste para altura igual entre calendário e horários */
        .row.g-3 {
            display: flex;
            align-items: stretch;
        }

        .agendamento-col {
            display: flex;
            flex-direction: column;
            height: 400px;
            /* ajuste conforme necessário */
        }

        .calendar-container,
        .horarios-container {
            flex: 1 1 auto;
            height: 100%;
            min-height: 0;
            max-height: 100%;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        /* Estilo para o botão de horário selecionado */
        .horario-btn.selected,
        .horario-btn.btn-primary {
            background: linear-gradient(90deg, #ff69b4 0%, #7c3aed 100%) !important;
            color: #fff !important;
            border-color: #ff69b4 !important;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.13);
        }

        .horario-btn {
            background: #fff;
            border: 2px solid #ff69b4;
            color: #ff69b4;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.05);
            margin-bottom: 8px;
        }

        .horario-btn:hover,
        .horario-btn:focus {
            background: #fff0f7;
            color: #e055a1;
            border-color: #e055a1;
        }

        .horario-btn.selected,
        .horario-btn.btn-primary {
            background: linear-gradient(90deg, #ff69b4 0%, #7c3aed 100%) !important;
            color: #fff !important;
            border-color: #ff69b4 !important;
            font-weight: 600;
            box-shadow: 0 4px 16px rgba(255, 105, 180, 0.13);
        }

        .horario-btn.disabled,
        .horario-btn:disabled {
            background: #f3f3f3;
            color: #b0b0b0;
            border-color: #eee;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .servicos-lista-novo {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .servico-card-horizontal {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            border: 1px solid #f3f3f3;
        }

        @media (min-width: 768px) {
            .servico-card-horizontal {
                flex-direction: row;
                align-items: stretch;
            }

            .servico-img-col {
                min-width: 180px;
                max-width: 220px;
            }
        }

        .servico-info-col {
            flex: 1 1 0%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .servico-caracteristicas {
            list-style: none;
            padding: 0;
            margin: 0 0 0 0;
        }

        .servico-caracteristicas li {
            font-size: 1rem;
            color: #444;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
        }

        .servico-preco-duracao {
            min-width: 120px;
        }

        .servico-actions .btn-details,
        .servico-actions .btn-gallery {
            min-width: 120px;
            font-size: 1.05rem;
            padding: 0.7rem 1.2rem;
            border-radius: 10px;
            font-weight: 600;
        }

        .servico-actions .btn-details {
            background: linear-gradient(50deg, rgb(230, 167, 86), rgba(9, 33, 67, 0.9));
            color: #fff;
            border: none;
        }

        .servico-actions .btn-details:hover {
            background: rgba(9, 33, 67, 0.9);
            color: #fff;
        }

        .servico-actions .btn-gallery {
            background: linear-gradient(50deg, rgb(230, 167, 86), rgba(9, 33, 67, 0.9));
            color: #fff;
            border: none;
        }

        .servico-actions .btn-gallery:hover {
            background: rgba(9, 33, 67, 0.9);
            color: #fff;
        }

        .carousel-custom {
            position: relative;
            width: 100%;
            min-height: 260px;
        }

        .carousel-slide {
            display: none;
            width: 100%;
            opacity: 0;
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            transition: opacity 0.5s, transform 0.5s;
            transform: translateX(40px);
            z-index: 1;
        }

        .carousel-slide.active {
            display: block;
            opacity: 1;
            position: relative;
            transform: translateX(0);
            z-index: 2;
            animation: fadeInSlide 0.5s;
        }

        @keyframes fadeInSlide {
            from {
                opacity: 0;
                transform: translateX(40px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .carousel-controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 18px;
            margin-top: 1.5rem;
        }

        .carousel-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #eee;
            margin: 0 3px;
            border: none;
            transition: all 0.3s ease;
            cursor: pointer;
            padding: 0;
        }

        .carousel-dot.active {
            background: #e6a756;
            transform: scale(1.2);
            box-shadow: 0 2px 12px rgba(255, 105, 180, 0.4);
        }

        .carousel-arrow {
            background: #fff;
            border: 1.5px solid #eee;
            color: #e6a756;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .carousel-arrow:hover {
            background: #092143e6;
            border-color: #ff69b4;
            color: #fff;
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.3);
        }

        .servico-img-col {
            min-width: 280px !important;
            max-width: 380px !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .servico-img-col img {
            width: 100%;
            max-width: 360px;
            height: 240px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.10);
            background: #f8f8f8;
        }

        @media (max-width: 767px) {
            .servico-img-col {
                min-width: 100% !important;
                max-width: 100% !important;
            }

            .servico-img-col img {
                max-width: 100%;
                height: 180px;
            }
        }

        .mini-thumb.selected,
        .mini-thumb.active {
            border: 2.5px solid #ff69b4 !important;
            box-shadow: 0 0 0 2px #ffd1e6;
            outline: none;
        }

        /* Novo estilo para o resumo da reserva */
        .resumo-reserva-novo.card {
            background: #f8f9fa;
            border: 1.5px solid #f3f3f3;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.04);
        }

        .resumo-reserva-novo h5 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .resumo-reserva-novo ul {
            margin-bottom: 0.5rem;
        }

        .resumo-reserva-novo li {
            font-size: 1rem;
            padding: 2px 0;
            border-bottom: 1px dashed #eee;
        }

        .resumo-reserva-novo li:last-child {
            border-bottom: none;
        }

        .resumo-reserva-novo .text-pink {
            font-weight: 600;
        }

        .resumo-reserva-novo .text-primary {
            color: #7c3aed !important;
        }

        .resumo-reserva-novo .fw-bold {
            font-weight: 700 !important;
        }

        .resumo-reserva-novo .text-end {
            text-align: right;
        }

        .resumo-reserva-novo .mb-2 {
            margin-bottom: 0.5rem !important;
        }

        .resumo-reserva-novo .mt-2 {
            margin-top: 0.5rem !important;
        }

        .resumo-reserva-novo .fs-5 {
            font-size: 1.15rem !important;
        }

        /* Modo escuro */
        [data-theme="dark"] .resumo-reserva-novo.card {
            background: #23232b;
            border-color: #404040;
        }

        [data-theme="dark"] .resumo-reserva-novo li {
            border-bottom: 1px dashed #444;
        }

        /* Modal de Sucesso e Erro - Destaque visual */
        #salao-modal-success .modal-content,
        #salao-modal-error .modal-content {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 40px 0 rgba(124, 58, 237, 0.18), 0 1.5px 8px 0 rgba(255, 105, 180, 0.10);
            border: 2.5px solid #ff69b4;
        }
        #salao-modal-success .modal-title,
        #salao-modal-success .text-success {
            color: #28a745 !important;
        }
        #salao-modal-success .alert-light {
            background: #fff0f7;
            border: 2px solid #ff69b4;
            color: #ff69b4;
        }
        #salao-modal-error .modal-title,
        #salao-modal-error .text-danger {
            color: #dc3545 !important;
        }
        #salao-modal-error .modal-content {
            border: 2.5px solid #dc3545;
        }
        #salao-modal-error .alert-light {
            background: #fff5f5;
            border: 2px solid #dc3545;
            color: #dc3545;
        }

        /* Estilos para a galeria principal */
        .main-image {
            transition: opacity 0.3s ease;
        }
        .main-image.fade-out {
            opacity: 0.2;
        }
        .mini-thumb {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .mini-thumb.active {
            border: 2.5px solid #ff69b4 !important;
            box-shadow: 0 0 0 2px #ffd1e6;
            transform: scale(1.05);
        }
        .mini-gallery-nav {
            transition: all 0.3s ease;
        }
        .mini-gallery-nav:hover {
            background: #ff69b4 !important;
            color: #fff !important;
            transform: translateY(-50%) scale(1.1);
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Abrir modal ao clicar no botão "Agendar Horário"
            document.querySelector('.btn-agendar').addEventListener('click', function() {
                const modal = new bootstrap.Modal(document.getElementById('agendarModal'), {
                    backdrop: 'static',
                    keyboard: false
                });
                modal.show();
            });

            // Abrir modal ao clicar nos botões "Agendar" dos serviços
            document.querySelectorAll('.btn-agendar-servico').forEach(button => {
                button.addEventListener('click', function() {
                    const modal = new bootstrap.Modal(document.getElementById('agendarModal'), {
                        backdrop: 'static',
                        keyboard: false
                    });
                    modal.show();
                });
            });

            const modal = document.getElementById('agendarModal');
            const salaoId = modal.getAttribute('data-salao-id');
            let currentDate = new Date();
            let diasDisponiveis = [];

            // Função para formatar a data
            function formatDate(date) {
                return date.toISOString().split('T')[0];
            }

            // Função para carregar os dias disponíveis
            async function carregarDiasDisponiveis() {
                const mes = currentDate.getMonth() + 1;
                const ano = currentDate.getFullYear();

                try {
                    const response = await fetch(`/api/saloes/${salaoId}/dias-disponiveis?mes=${mes}&ano=${ano}`);
                    const data = await response.json();

                    if (response.ok) {
                        diasDisponiveis = data.dias_disponiveis;
                        renderizarCalendario();
                    }
                } catch (error) {
                    console.error('Erro ao carregar dias disponíveis:', error);
                }
            }

            // Função para renderizar o calendário
            function renderizarCalendario() {
                const calendarGrid = document.getElementById('calendarGrid');
                const currentMonth = document.getElementById('currentMonth');

                // Limpar o grid
                calendarGrid.innerHTML = '';

                // Adicionar cabeçalhos dos dias da semana
                const diasSemana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
                diasSemana.forEach(dia => {
                    const header = document.createElement('div');
                    header.className = 'calendar-day-header';
                    header.textContent = dia;
                    calendarGrid.appendChild(header);
                });

                // Configurar o título do mês
                const options = {
                    month: 'long',
                    year: 'numeric'
                };
                currentMonth.textContent = currentDate.toLocaleDateString('pt-BR', options);

                // Obter primeiro dia do mês
                const primeiroDia = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
                const ultimoDia = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0);

                // Adicionar dias vazios no início
                for (let i = 0; i < primeiroDia.getDay(); i++) {
                    const emptyDay = document.createElement('div');
                    emptyDay.className = 'calendar-day';
                    calendarGrid.appendChild(emptyDay);
                }

                // Adicionar dias do mês
                for (let dia = 1; dia <= ultimoDia.getDate(); dia++) {
                    const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), dia);
                    const formattedDate = formatDate(date);

                    const dayElement = document.createElement('div');
                    dayElement.className = 'calendar-day';
                    dayElement.textContent = dia;
                    dayElement.setAttribute('data-date', formattedDate); // <-- Adiciona o atributo data-date

                    // Verificar se o dia está disponível
                    const diaDisponivel = diasDisponiveis.find(d => d.data === formattedDate);
                    if (diaDisponivel) {
                        dayElement.classList.add('available');
                        dayElement.addEventListener('click', () => selecionarDia(formattedDate));
                    } else {
                        dayElement.classList.add('unavailable');
                    }

                    calendarGrid.appendChild(dayElement);
                }
            }

            // Função para selecionar um dia
            async function selecionarDia(data) {
                // Remover seleção anterior
                document.querySelectorAll('.calendar-day.selected').forEach(day => {
                    day.classList.remove('selected');
                });

                // Adicionar seleção ao dia clicado usando data-date
                const clickedDay = document.querySelector(`.calendar-day[data-date='${data}']`);
                if (clickedDay) {
                    clickedDay.classList.add('selected');
                }

                // Carregar horários disponíveis
                await carregarHorariosDisponiveis(data);
            }

            // Função para carregar horários disponíveis
            async function carregarHorariosDisponiveis(data) {
                const horariosContainer = document.getElementById('horariosContainer');
                horariosContainer.innerHTML = `
                    <div class="text-center p-3">
                        <div class="spinner-border text-pink" role="status"></div>
                        <p class="mt-2">Carregando horários...</p>
                    </div>
                `;

                try {
                    const response = await fetch(`/api/saloes/${salaoId}/horarios-disponiveis?data=${data}`);
                    const horarios = await response.json();

                    if (response.ok) {
                        renderizarHorarios(horarios, data);
                    }
                } catch (error) {
                    console.error('Erro ao carregar horários:', error);
                    horariosContainer.innerHTML = `
                        <div class="alert alert-danger">
                            Erro ao carregar horários disponíveis
                        </div>
                    `;
                }
            }

            // Função para renderizar os horários
            function renderizarHorarios(horarios, data) {
                const horariosContainer = document.getElementById('horariosContainer');

                if (horarios.length === 0) {
                    horariosContainer.innerHTML = `
                        <div class="alert alert-warning">
                            Não há horários disponíveis para esta data
                        </div>
                    `;
                    return;
                }

                const horariosGrid = document.createElement('div');
                horariosGrid.className = 'row g-2';

                horarios.forEach(horario => {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4';

                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = `btn btn-outline-primary w-100 horario-btn ${horario.disponivel ? '' : 'disabled'}`;
                    button.textContent = horario.horario;
                    button.setAttribute('data-horario', horario.horario);

                    if (horario.disponivel) {
                        button.addEventListener('click', () => {
                            // Remover seleção de todos os botões
                            document.querySelectorAll('#horariosContainer .horario-btn').forEach(btn => {
                                btn.classList.remove('btn-primary', 'selected');
                                btn.classList.add('btn-outline-primary');
                            });
                            // Adicionar seleção ao botão clicado
                            button.classList.remove('btn-outline-primary');
                            button.classList.add('btn-primary', 'selected');
                            // Atualizar o campo de data e horário no formulário
                            document.querySelector('input[name="data"]').value = data;
                            document.querySelector('input[name="horario"]').value = horario.horario;
                            atualizarResumo();
                        });
                    }

                    col.appendChild(button);
                    horariosGrid.appendChild(col);
                });

                horariosContainer.innerHTML = '';
                horariosContainer.appendChild(horariosGrid);
            }

            // Event listeners para navegação do calendário
            document.getElementById('prevMonth').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                carregarDiasDisponiveis();
            });

            document.getElementById('nextMonth').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                carregarDiasDisponiveis();
            });

            // Inicializar o calendário
            carregarDiasDisponiveis();

            // Seleção de serviços
            const servicoCards = document.querySelectorAll('.servico-mini-card');
            servicoCards.forEach(card => {
                card.addEventListener('click', function() {
                    this.classList.toggle('selected');
                    atualizarResumo();
                });
            });

            document.querySelector('input[name="data"]').addEventListener('change', atualizarResumo);
            document.querySelector('input[name="horario"]').addEventListener('change', atualizarResumo);

            // Manipulador do formulário de agendamento
            const formAgendamento = document.getElementById('formAgendamento');
            if (formAgendamento) {
                formAgendamento.addEventListener('submit', function(e) {
                    e.preventDefault();
                    mostrarLoader();
                    requestAnimationFrame(async () => {
                        // Validação frontend: pelo menos um serviço selecionado
                        const servicosSelecionadosFront = document.querySelectorAll('#servicosContainer .servico-mini-card.selected');
                        if (servicosSelecionadosFront.length === 0) {
                            esconderLoader();
                            if (window.mostrarAlerta) {
                                window.mostrarAlerta('Selecione pelo menos um serviço para agendar.', 'Ops!');
                            } else {
                                alert('Selecione pelo menos um serviço para agendar.');
                            }
                            return;
                        }
                        const formData = new FormData(formAgendamento);
                        formData.append('salao_id', salaoId);
                        // Adicionar serviços selecionados (corrigido para .servico-mini-card.selected)
                        const servicosSelecionados = [];
                        document.querySelectorAll('#servicosContainer .servico-mini-card.selected').forEach(card => {
                            const servicoId = card.getAttribute('data-servico-id');
                            if (servicoId) {
                                servicosSelecionados.push({
                                    id: servicoId,
                                    nome: card.querySelector('.servico-nome').textContent,
                                    preco: card.querySelector('.servico-preco').textContent.replace(' MT', '').replace('.', '').replace(',', '.')
                                });
                            }
                        });
                        formData.append('servicos', JSON.stringify(servicosSelecionados));
                        try {
                            const response = await fetch('/api/agendamentos', {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });
                            const data = await response.json();
                            esconderLoader();
                            if (response.ok && data.codigo_reserva) {
                                document.getElementById('codigoReserva').textContent = data.codigo_reserva;
                                await fetch('/api/enviar-email-confirmacao', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        nome: formData.get('nome'),
                                        data: formData.get('data'),
                                        hora: formData.get('horario'),
                                        salao: '{{ $salao->nome }}',
                                        codigo: data.codigo_reserva,
                                        email: formData.get('email')
                                    })
                                });
                                const modalSuccess = new bootstrap.Modal(document.getElementById('salao-modal-success'));
                                modalSuccess.show();
                            } else {
                                document.getElementById('salao-modal-error-message').textContent = data.message || 'Erro ao criar agendamento';
                                const modalError = new bootstrap.Modal(document.getElementById('salao-modal-error'));
                                modalError.show();
                            }
                        } catch (error) {
                            esconderLoader();
                            document.getElementById('salao-modal-error-message').textContent = 'Erro ao processar a requisição';
                            const modalError = new bootstrap.Modal(document.getElementById('salao-modal-error'));
                            modalError.show();
                        }
                    });
                });
            }

            // Fechar modal de sucesso: limpar e fechar modal de agendamento
            const modalSuccessEl = document.getElementById('salao-modal-success');
            if (modalSuccessEl) {
                modalSuccessEl.addEventListener('hidden.bs.modal', function() {
                    limparModalAgendamento();
                    const agendarModal = document.getElementById('agendarModal');
                    if (agendarModal) {
                        const modalInstance = bootstrap.Modal.getInstance(agendarModal);
                        if (modalInstance) modalInstance.hide();
                    }
                });
            }

            // Função para atualizar o resumo da seleção
            function atualizarResumo() {
                const resumoSelecao = document.getElementById('resumoSelecao');
                // Seleciona apenas os serviços do cliente principal
                const servicosSelecionados = Array.from(document.querySelectorAll('#servicosContainer .servico-mini-card.selected'));
                const data = document.querySelector('input[name="data"]').value;
                const horario = document.querySelector('input[name="horario"]').value;
                const nomeCliente = document.querySelector('input[name="nome"]').value;
                let totalGeral = 0;
                let html = '';

                if (servicosSelecionados.length > 0 || document.querySelectorAll('#participantesContainer .participante-block').length > 0) {
                    resumoSelecao.style.display = '';
                    html += `<div class="resumo-reserva-novo card p-3 mb-3">
                        <h5 class="fw-bold mb-2 text-pink">Cliente</h5>
                        <div class="mb-2"><strong>Nome:</strong> ${nomeCliente || '-'}</div>`;
                    if (servicosSelecionados.length > 0) {
                        html += `<div class="mb-2"><strong>Serviços:</strong></div><ul class="list-unstyled ms-3 mb-2">`;
                        servicosSelecionados.forEach(card => {
                            const nome = card.querySelector('.servico-nome').textContent;
                            const preco = parseFloat(card.querySelector('.servico-preco').textContent.replace(' MT', '').replace('.', '').replace(',', '.'));
                            totalGeral += preco;
                            html += `<li class="d-flex justify-content-between"><span>${nome}</span><span class="text-pink">${preco.toLocaleString('pt-MZ', {minimumFractionDigits: 2})} MT</span></li>`;
                        });
                        html += `</ul>`;
                    }
                    if (data && horario) {
                        html += `<div class="mb-2"><strong>Data e Horário:</strong> ${data.split('-').reverse().join('/')} às ${horario}</div>`;
                    }
                    html += `<div class="fw-bold text-end mt-2">Total: <span class="text-pink">${totalGeral.toLocaleString('pt-MZ', {minimumFractionDigits: 2})} MT</span></div>`;
                    html += `</div>`;

                    // Participantes
                    const participantes = document.querySelectorAll('#participantesContainer .participante-block');
                    participantes.forEach((part, idx) => {
                        const nomePart = part.querySelector('input[name="nome"]').value;
                        const apelidoPart = part.querySelector('input[name="apelido"]').value;
                        let totalPart = 0;
                        html += `<div class="resumo-reserva-novo card p-3 mb-3">
                            <h5 class="fw-bold mb-2 text-primary">Participante ${idx + 1}</h5>
                            <div class="mb-2"><strong>Nome:</strong> ${nomePart || '-'}</div>`;
                        if (apelidoPart) {
                            html += `<div class=\"mb-2\"><strong>Apelido:</strong> ${apelidoPart}</div>`;
                        }
                        // Serviços do participante (apenas dentro do bloco do participante)
                        const servicosPart = part.querySelectorAll('.servicos-participante .servico-mini-card.selected');
                        if (servicosPart.length > 0) {
                            html += `<div class="mb-2"><strong>Serviços:</strong></div><ul class="list-unstyled ms-3 mb-2">`;
                            servicosPart.forEach(card => {
                                const nome = card.querySelector('.servico-nome').textContent;
                                const preco = parseFloat(card.querySelector('.servico-preco').textContent.replace(' MT', '').replace('.', '').replace(',', '.'));
                                totalPart += preco;
                                html += `<li class="d-flex justify-content-between"><span>${nome}</span><span class="text-pink">${preco.toLocaleString('pt-MZ', {minimumFractionDigits: 2})} MT</span></li>`;
                            });
                            html += `</ul>`;
                        }
                        html += `<div class="fw-bold text-end mt-2">Total: <span class="text-pink">${totalPart.toLocaleString('pt-MZ', {minimumFractionDigits: 2})} MT</span></div>`;
                        html += `</div>`;
                        totalGeral += totalPart;
                    });

                    html += `<div class="fw-bold fs-5 text-end">Total Geral: <span class="text-pink">${totalGeral.toLocaleString('pt-MZ', {minimumFractionDigits: 2})} MT</span></div>`;
                } else {
                    resumoSelecao.style.display = 'none';
                }
                resumoSelecao.innerHTML = html;
            }

            // Chame atualizarResumo() sempre que selecionar/desselecionar serviço
            // e ao selecionar data ou horário

            document.querySelectorAll('.servico-card').forEach(card => {
                card.addEventListener('click', atualizarResumo);
            });

            document.querySelector('input[name="data"]').addEventListener('change', atualizarResumo);
            document.querySelector('input[name="horario"]').addEventListener('change', atualizarResumo);

            // Função para criar um novo participante (estilo script externo)
            function criarParticipante(index) {
                const novoParticipante = document.createElement('div');
                novoParticipante.className = 'participante-block card mb-4 p-3 position-relative';
                novoParticipante.dataset.index = index;

                novoParticipante.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Participante ${index}</h6>
                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-participante">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <!-- Dados do Participante -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Nome</label>
                            <input type="text" class="form-control" name="nome" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apelido</label>
                            <input type="text" class="form-control" name="apelido">
                        </div>
                    </div>
                    <!-- Seção de Contato Extra (inicialmente oculta) -->
                    <div class="row g-3 mt-2 extra-contact-row d-none">
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="email@exemplo.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contacto</label>
                            <input type="text" class="form-control" name="telefone" placeholder="(+258) 84 000 0000">
                        </div>
                    </div>
                    <div class="mt-2 mb-4">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-add-contact">
                            <i class="fas fa-plus-circle"></i> Adicionar contacto
                        </button>
                    </div>
                    <!-- Serviços do Participante -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Serviços</h6>
                        <div class="servicos-participante row g-3">
                            <!-- Os serviços serão carregados aqui -->
                        </div>
                    </div>
                    <!-- Observações do Participante -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Observações</h6>
                        <textarea class="form-control" name="observacoes" rows="3" placeholder="Adicione observações ou pedidos especiais..."></textarea>
                    </div>
                `;

                // Remover participante
                const btnRemove = novoParticipante.querySelector('.btn-remove-participante');
                if (btnRemove) {
                    btnRemove.addEventListener('click', function() {
                        // Criar alerta dinâmico acima do participante
                        const alerta = document.createElement('div');
                        alerta.className = 'alert alert-danger py-2 mb-3';
                        alerta.textContent = 'Participante removido com sucesso!';
                        novoParticipante.parentNode.insertBefore(alerta, novoParticipante);
                        setTimeout(() => {
                            alerta.remove();
                        }, 2000);
                        novoParticipante.remove();
                        atualizarNumeracaoParticipantes();
                        atualizarResumo();
                    });
                }

                // Adicionar/remover contato extra
                const btnAddContact = novoParticipante.querySelector('.btn-add-contact');
                if (btnAddContact) {
                    btnAddContact.addEventListener('click', function() {
                        const extraContactRow = novoParticipante.querySelector('.extra-contact-row');
                        if (extraContactRow) {
                            extraContactRow.classList.toggle('d-none');
                            this.innerHTML = extraContactRow.classList.contains('d-none') ?
                                '<i class="fas fa-plus-circle"></i> Adicionar contacto' :
                                '<i class="fas fa-minus-circle"></i> Remover contacto';
                        }
                    });
                }

                // Carregar serviços para este participante
                const servicosContainer = novoParticipante.querySelector('.servicos-participante');
                if (servicosContainer) {
                    // Carregar os serviços disponíveis do DOM principal
                    const servicosCards = Array.from(document.querySelectorAll('#servicosContainer .servico-mini-card'));
                    servicosContainer.innerHTML = servicosCards.map(card => {
                        const servicoId = card.getAttribute('data-servico-id');
                        const servicoNome = card.querySelector('.servico-nome')?.textContent || '';
                        const servicoPreco = card.querySelector('.servico-preco')?.textContent || '';
                        const servicoDuracao = card.querySelector('.servico-duracao')?.textContent?.match(/\d+/)?.[0] || '0';
                        return `
                            <div class="col-md-6">
                                <div class="servico-mini-card" data-servico-id="${servicoId}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="servico-nome mb-2">${servicoNome}</h6>
                                            <div class="servico-preco text-pink fw-bold mb-1">${servicoPreco}</div>
                                            <div class="servico-duracao text-muted small">
                                                <i class="far fa-clock me-1"></i>${servicoDuracao} min
                                            </div>
                                        </div>
                                        <div class="servico-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }).join('');

                    // Event listeners para seleção de serviços
                    servicosContainer.querySelectorAll('.servico-mini-card').forEach(card => {
                        card.addEventListener('click', function() {
                            this.classList.toggle('selected');
                            atualizarResumo();
                        });
                    });
                }

                return novoParticipante;
            }

            // Evento para botão de adicionar participante
            const btnAddParticipante = document.getElementById('btnAddParticipante');
            if (btnAddParticipante) {
                btnAddParticipante.addEventListener('click', function() {
                    const participantesContainer = document.getElementById('participantesContainer');
                    if (participantesContainer) {
                        const novoParticipante = criarParticipante(1); // O número será atualizado depois
                        participantesContainer.appendChild(novoParticipante);
                        atualizarNumeracaoParticipantes();
                        atualizarResumo();
                    }
                });
            }

            // Carrossel animado com auto-slide
            const slides = document.querySelectorAll('#servicosCarousel .carousel-slide');
            const dots = document.querySelectorAll('.carousel-dot');
            let currentSlide = 0;
            let autoSlideTimer = null;
            const AUTO_SLIDE_INTERVAL = 5000; // 5 segundos

            function showSlide(idx) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === idx);
                });
                dots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === idx);
                });
                currentSlide = idx;
                resetAutoSlide();
            }

            function nextSlide() {
                let idx = currentSlide + 1;
                if (idx >= slides.length) idx = 0;
                showSlide(idx);
            }

            function resetAutoSlide() {
                if (autoSlideTimer) clearInterval(autoSlideTimer);
                autoSlideTimer = setInterval(nextSlide, AUTO_SLIDE_INTERVAL);
            }
            document.getElementById('carouselPrev').addEventListener('click', function() {
                let idx = currentSlide - 1;
                if (idx < 0) idx = slides.length - 1;
                showSlide(idx);
            });
            document.getElementById('carouselNext').addEventListener('click', function() {
                let idx = currentSlide + 1;
                if (idx >= slides.length) idx = 0;
                showSlide(idx);
            });
            dots.forEach((dot, i) => {
                dot.addEventListener('click', function() {
                    showSlide(i);
                });
            });
            showSlide(0);
            resetAutoSlide();

            // Galeria de fotos do serviço no modal
            const galeriaModal = document.getElementById('galeriaServicoModal');
            const galeriaCarouselInner = galeriaModal.querySelector('.carousel-inner');
            const galeriaMiniaturas = document.getElementById('servicoMiniaturas');
            const galeriaTitle = document.getElementById('galeriaServicoModalLabel');
            let galeriaCarousel = galeriaModal.querySelector('#galeriaServicoCarousel');
            let galeriaAutoSlide = null;
            let galeriaCurrent = 0;
            let galeriaTotal = 0;
            const GALERIA_INTERVAL = 5000;

            function galeriaShow(idx) {
                const items = galeriaCarousel.querySelectorAll('.carousel-item');
                const thumbs = galeriaMiniaturas.querySelectorAll('.mini-thumb');
                items.forEach((slide, i) => slide.classList.toggle('active', i === idx));
                thumbs.forEach((thumb, i) => thumb.classList.toggle('selected', i === idx));
                galeriaCurrent = idx;
                galeriaResetAuto();
            }

            function galeriaNext() {
                let idx = galeriaCurrent + 1;
                if (idx >= galeriaTotal) idx = 0;
                galeriaShow(idx);
            }

            function galeriaPrev() {
                let idx = galeriaCurrent - 1;
                if (idx < 0) idx = galeriaTotal - 1;
                galeriaShow(idx);
            }

            function galeriaResetAuto() {
                if (galeriaAutoSlide) clearInterval(galeriaAutoSlide);
                if (galeriaTotal > 1) {
                    galeriaAutoSlide = setInterval(galeriaNext, GALERIA_INTERVAL);
                }
            }
            // Evento para abrir modal e carregar fotos
            document.querySelectorAll('.btn-gallery').forEach(btn => {
                btn.addEventListener('click', function() {
                    const servicoId = this.getAttribute('data-servico-id');
                    const servicoNome = this.closest('.servico-card-horizontal')?.querySelector('.fw-bold')?.textContent || 'Serviço';
                    galeriaTitle.textContent = servicoNome;
                    galeriaCarouselInner.innerHTML = '';
                    galeriaMiniaturas.innerHTML = '';
                    galeriaCurrent = 0;
                    galeriaTotal = 0;
                    if (galeriaAutoSlide) clearInterval(galeriaAutoSlide);
                    // Buscar fotos via AJAX
                    fetch(`/api/servicos/${servicoId}/fotos`)
                        .then(resp => resp.json())
                        .then(data => {
                            if (data.fotos && data.fotos.length > 0) {
                                galeriaTotal = data.fotos.length;
                                data.fotos.forEach((foto, idx) => {
                                    // Slide principal
                                    const item = document.createElement('div');
                                    item.className = 'carousel-item' + (idx === 0 ? ' active' : '');
                                    item.innerHTML = `<img src="${foto.url}" class="d-block w-100" alt="Foto do serviço">`;
                                    galeriaCarouselInner.appendChild(item);
                                    // Miniatura
                                    const mini = document.createElement('div');
                                    mini.className = 'col-auto';
                                    mini.innerHTML = `<img src="${foto.url}" class="mini-thumb${idx === 0 ? ' selected' : ''}" style="width:60px; height:60px; object-fit:cover; cursor:pointer; border-radius:8px;">`;
                                    mini.querySelector('img').addEventListener('click', () => {
                                        galeriaShow(idx);
                                    });
                                    galeriaMiniaturas.appendChild(mini);
                                });
                                galeriaShow(0);
                            } else {
                                galeriaCarouselInner.innerHTML = `<div class='d-flex flex-column align-items-center justify-content-center p-5'><i class='far fa-image fa-3x text-muted mb-3'></i><p class='text-muted fs-5 fw-semibold'>Nenhuma foto disponível para este serviço no momento.</p></div>`;
                            }
                        })
                        .catch(() => {
                            galeriaCarouselInner.innerHTML = `<div class='d-flex flex-column align-items-center justify-content-center p-5'><i class='far fa-image fa-3x text-muted mb-3'></i><p class='text-muted fs-5 fw-semibold'>Não foi possível carregar as fotos deste serviço.</p></div>`;
                        });
                });
            });
            // Controles do carrossel do modal
            galeriaModal.querySelector('.carousel-control-next').addEventListener('click', function() {
                galeriaNext();
            });
            galeriaModal.querySelector('.carousel-control-prev').addEventListener('click', function() {
                galeriaPrev();
            });
            // Reinicia timer ao clicar nas setas
            galeriaModal.querySelector('.carousel-control-next').addEventListener('mousedown', galeriaResetAuto);
            galeriaModal.querySelector('.carousel-control-prev').addEventListener('mousedown', galeriaResetAuto);

            // Função para atualizar a numeração dos participantes
            function atualizarNumeracaoParticipantes() {
                const participantes = document.querySelectorAll('#participantesContainer .participante-block');
                participantes.forEach((part, idx) => {
                    const header = part.querySelector('h6');
                    if (header) {
                        header.textContent = `Participante ${idx + 1}`;
                    }
                });
            }

            // Preview da foto de referência do cliente principal
            const fotoInput = document.getElementById('fotoReferenciaInput');
            const previewDiv = document.getElementById('preview-foto-referencia');
            if (fotoInput && previewDiv) {
                fotoInput.addEventListener('change', function(e) {
                    previewDiv.innerHTML = '';
                    const file = e.target.files[0];
                    if (file && file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(ev) {
                            previewDiv.innerHTML = `<img src="${ev.target.result}" alt="Foto de referência" style="max-width: 120px; max-height: 120px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor:pointer;">`;
                            // Evento para abrir modal ao clicar na miniatura
                            const imgThumb = previewDiv.querySelector('img');
                            if (imgThumb) {
                                imgThumb.addEventListener('click', function() {
                                    const modalImg = document.getElementById('imgModalFotoReferencia');
                                    modalImg.src = ev.target.result;
                                    const modal = new bootstrap.Modal(document.getElementById('modalFotoReferencia'));
                                    modal.show();
                                });
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Validação do campo telefone moçambicano (cliente principal)
            const telInput = document.getElementById('telefoneCliente');
            if (telInput) {
                telInput.addEventListener('input', function(e) {
                    // Remove tudo que não for número
                    this.value = this.value.replace(/\D/g, '');
                    // Limita a 9 dígitos
                    if (this.value.length > 9) {
                        this.value = this.value.slice(0, 9);
                    }
                });
            }

            // Loader profissional para o modal de agendamento
            window.mostrarLoader = function() {
                const overlay = document.getElementById('agendarLoaderOverlay');
                if (overlay) overlay.style.display = 'flex';
                const btn = document.querySelector('#formAgendamento button[type="submit"]');
                if (btn) btn.disabled = true;
            }
            window.esconderLoader = function() {
                const overlay = document.getElementById('agendarLoaderOverlay');
                if (overlay) overlay.style.display = 'none';
                const btn = document.querySelector('#formAgendamento button[type="submit"]');
                if (btn) btn.disabled = false;
            }

            // Função para limpar o modal de agendamento após sucesso
            window.limparModalAgendamento = function() {
                // Resetar o formulário
                const form = document.getElementById('formAgendamento');
                if (form) form.reset();
                // Remover seleções de serviços
                document.querySelectorAll('#servicosContainer .servico-mini-card.selected').forEach(card => {
                    card.classList.remove('selected');
                });
                // Remover participantes
                const participantesContainer = document.getElementById('participantesContainer');
                if (participantesContainer) participantesContainer.innerHTML = '';
                // Limpar preview da foto de referência
                const previewDiv = document.getElementById('preview-foto-referencia');
                if (previewDiv) previewDiv.innerHTML = '';
                // Limpar input de foto
                const fotoInput = document.getElementById('fotoReferenciaInput');
                if (fotoInput) fotoInput.value = '';
                // Esconder resumo
                const resumoSelecao = document.getElementById('resumoSelecao');
                if (resumoSelecao) resumoSelecao.style.display = 'none';
            }

            // Seletores
            const mainImage = document.querySelector('.main-image');
            const thumbs = document.querySelectorAll('.mini-gallery .mini-thumb');
            let currentIdx = 0;
            const images = Array.from(thumbs).map(img => img.src);

            // Função para trocar imagem principal
            function setMainImage(idx) {
                if (!mainImage || !images[idx]) return;
                
                // Adiciona efeito de fade
                mainImage.classList.add('fade-out');
                
                setTimeout(() => {
                    mainImage.src = images[idx];
                    mainImage.classList.remove('fade-out');
                    
                    // Atualiza destaque nas miniaturas
                    thumbs.forEach((thumb, i) => {
                        thumb.classList.toggle('active', i === idx);
                    });
                    currentIdx = idx;
                }, 300);
            }

            // Clique nas miniaturas
            thumbs.forEach((thumb, idx) => {
                thumb.addEventListener('click', function() {
                    setMainImage(idx);
                });
            });

            // Adiciona navegação
            if (images.length > 1) {
                // Cria botões de navegação
                const navPrev = document.createElement('button');
                navPrev.innerHTML = '<i class="fas fa-chevron-left"></i>';
                navPrev.className = 'mini-gallery-nav mini-gallery-prev';
                navPrev.style.cssText = 'position:absolute;left:10px;top:50%;transform:translateY(-50%);background:#fff;border:none;border-radius:50%;width:36px;height:36px;box-shadow:0 2px 8px rgba(0,0,0,0.08);z-index:3;display:flex;align-items:center;justify-content:center;color:#e6a756;font-size:1.2rem;';

                const navNext = document.createElement('button');
                navNext.innerHTML = '<i class="fas fa-chevron-right"></i>';
                navNext.className = 'mini-gallery-nav mini-gallery-next';
                navNext.style.cssText = 'position:absolute;right:10px;top:50%;transform:translateY(-50%);background:#fff;border:none;border-radius:50%;width:36px;height:36px;box-shadow:0 2px 8px rgba(0,0,0,0.08);z-index:3;display:flex;align-items:center;justify-content:center;color:#e6a756;font-size:1.2rem;';

                // Adiciona eventos
                navPrev.addEventListener('click', function() {
                    let idx = currentIdx - 1;
                    if (idx < 0) idx = images.length - 1;
                    setMainImage(idx);
                });
                navNext.addEventListener('click', function() {
                    let idx = currentIdx + 1;
                    if (idx >= images.length) idx = 0;
                    setMainImage(idx);
                });

                // Adiciona ao container da galeria
                const galleryContainer = document.querySelector('.mini-gallery').parentElement;
                galleryContainer.appendChild(navPrev);
                galleryContainer.appendChild(navNext);
            }

            // Inicializa
            setMainImage(0);
        });
    </script>
    @endpush
    @endsection