@extends('layouts.app')

@section('title', 'Gestão de Salões')

@section('content')
<!-- Adicionar links do Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<!-- Adicionar Leaflet Fullscreen Control -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/2.4.0/Control.FullScreen.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/2.4.0/Control.FullScreen.min.js"></script>

<!-- Adicionar IMask -->
<script src="https://unpkg.com/imask"></script>

<!-- Carrega o Cleave.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.6.0/cleave.min.js"></script>

<!-- Carrega os estilos específicos -->
<link rel="stylesheet" href="{{ asset('css/saloes.css') }}" />

<main class="dashboard">
    <div class="page-header">
        <h1>Gestão de Salões</h1>
        <div class="header-actions">
            <button type="button" class="btn btn-primary" onclick="openModal('salao-modal-add')">
                <span class="material-icons-sharp">add</span>
                Novo Salão
            </button>
        </div>
    </div>


    <dialog id="salao-modal-add" class="salao-admin-modal">
        <div class="salao-modal-content">
            <div class="salao-modal-header">
                <h2>Adicionar Salão</h2>
                <button type="button" class="salao-modal-close" onclick="closeModal('salao-modal-add')">
                    <span class="material-icons-sharp">close</span>
                </button>
            </div>
            <form action="{{ route('admin.saloes.store') }}" method="POST" enctype="multipart/form-data" class="salao-modal-form" id="salao-modal-add-form">
                @csrf
                <div class="salao-modal-body">
                    <!-- Seção de Informações Básicas -->
                    <div class="salao-modal-form-section">
                        <h3>Informações Básicas</h3>
                        <div class="salao-modal-form-grid">
                            <div class="form-group">
                                <label for="salao-modal-add-nome">Nome do Salão</label>
                                <input type="text"
                                    id="salao-modal-add-nome"
                                    name="nome"
                                    placeholder="Ex: Salão Estrela"
                                    class="form-control @error('nome') is-invalid @enderror"
                                    required>
                                @error('nome')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="salao-modal-add-telefone">Telefone</label>
                                <input type="text"
                                    id="salao-modal-add-telefone"
                                    name="telefone"
                                    class="form-control @error('telefone') is-invalid @enderror"
                                    required
                                    placeholder="+258">
                                @error('telefone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="salao-modal-add-email">Email</label>
                                <input type="email"
                                    id="salao-modal-add-email"
                                    name="email"
                                    placeholder="Ex: contato@salao.com"
                                    class="form-control @error('email') is-invalid @enderror"
                                    required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="salao-modal-add-descricao">Descrição do Salão</label>
                            <textarea id="salao-modal-add-descricao"
                                name="descricao"
                                rows="3"
                                placeholder="Descreva os serviços e diferenciais do salão"
                                class="form-control @error('descricao') is-invalid @enderror"
                                required></textarea>
                            @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Seção de Localização -->
                    <div class="salao-modal-form-section">
                        <h3>Localização</h3>
                        <div class="salao-modal-form-grid">
                            <div class="form-group">
                                <label for="salao-modal-add-endereco">Endereço</label>
                                <input type="text"
                                    id="salao-modal-add-endereco"
                                    name="endereco"
                                    placeholder="Ex: Av. Paulista, 1000 - Centro"
                                    class="form-control @error('endereco') is-invalid @enderror"
                                    required>
                                @error('endereco')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="salao-modal-add-bairro">Bairro</label>
                                <input type="text"
                                    id="salao-modal-add-bairro"
                                    name="bairro"
                                    placeholder="Ex: Centro"
                                    class="form-control @error('bairro') is-invalid @enderror"
                                    required>
                                @error('bairro')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="salao-modal-add-cidade">Cidade</label>
                                <input type="text"
                                    id="salao-modal-add-cidade"
                                    name="cidade"
                                    class="form-control @error('cidade') is-invalid @enderror"
                                    required>
                                @error('cidade')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <!-- Seção do Mapa -->
                        <div class="form-group">
                            <label>Localização no Mapa</label>
                            <div class="map-wrapper">
                                <div id="salao-modal-add-map"></div>
                                <div class="map-search">
                                    <div class="search-input-wrapper">
                                        <span class="material-icons-sharp">search</span>
                                        <input type="text"
                                            id="salao-modal-add-location-search"
                                            placeholder="Buscar bairro ou cidade..."
                                            autocomplete="off">
                                        <button type="button" class="btn-clear-search" onclick="clearSearch('salao-modal-add')">
                                            <span class="material-icons-sharp">close</span>
                                        </button>
                                    </div>
                                    <div id="salao-modal-add-search-results" class="search-results"></div>
                                </div>
                                <button type="button" class="btn-location" onclick="getCurrentLocation('add')">
                                    <span class="material-icons-sharp">my_location</span>
                                    Usar Minha Localização
                                </button>
                                <div class="map-info">
                                    <div class="coordinates-display">
                                        <span>Latitude: <strong id="salao-modal-add-lat-display">-</strong></span>
                                        <span>Longitude: <strong id="salao-modal-add-lng-display">-</strong></span>
                                    </div>
                                </div>
                                <input type="hidden" id="salao-modal-add-latitude" name="latitude" required>
                                <input type="hidden" id="salao-modal-add-longitude" name="longitude" required>
                            </div>
                            <small class="text-muted">
                                <span class="material-icons-sharp">info</span>
                                Clique no mapa para marcar a localização do salão
                            </small>
                        </div>
                    </div>

                    <!-- Seção de Horário de Funcionamento -->
                    <div class="salao-modal-form-section">
                        <h3>Horário de Funcionamento</h3>
                        <p class="salao-modal-section-description">Selecione os dias e defina os horários de funcionamento do salão</p>
                        <div class="salao-modal-horario-funcionamento">
                            @php
                            $dias = [
                            'domingo' => 'Domingo',
                            'segunda' => 'Segunda-feira',
                            'terca' => 'Terça-feira',
                            'quarta' => 'Quarta-feira',
                            'quinta' => 'Quinta-feira',
                            'sexta' => 'Sexta-feira',
                            'sabado' => 'Sábado'
                            ];
                            @endphp

                            @foreach($dias as $key => $dia)
                            <div class="salao-modal-dia-horario">
                                <div class="salao-modal-dia-header">
                                    <label class="salao-modal-dia-checkbox">
                                        <input type="checkbox"
                                            class="salao-modal-dia-toggle"
                                            data-dia="{{ $key }}"
                                            onchange="toggleHorario(this, 'salao-modal-add-')">
                                        <span class="salao-modal-dia-nome">
                                            <span class="material-icons-sharp">event</span>
                                            {{ $dia }}
                                        </span>
                                    </label>
                                </div>
                                <div class="salao-modal-horarios" id="salao-modal-add-horarios-{{ $key }}">
                                    <div class="salao-modal-horario-inputs">
                                        <div class="salao-modal-time-input">
                                            <label>Horário de Abertura</label>
                                            <input type="time"
                                                name="horario_funcionamento[{{ $key }}][abre]"
                                                class="form-control"
                                                disabled>
                                        </div>
                                        <div class="salao-modal-time-input">
                                            <label>Horário de Fechamento</label>
                                            <input type="time"
                                                name="horario_funcionamento[{{ $key }}][fecha]"
                                                class="form-control"
                                                disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Seção de Fotos -->
                    <div class="salao-modal-form-section">
                        <h3>Fotos do Salão</h3>
                        <div class="form-group">
                            <label>Fotos do Salão</label>
                            <div class="salao-modal-upload-area" id="salao-modal-add-upload-area">
                                <span class="material-icons-sharp">cloud_upload</span>
                                <p>Arraste e solte fotos aqui ou</p>
                                <button type="button" class="btn btn-upload" onclick="document.getElementById('salao-modal-add-fotos').click()">
                                    Selecionar Fotos
                                </button>
                                <input type="file" id="salao-modal-add-fotos" name="fotos[]" multiple accept="image/*" style="display: none;">
                            </div>
                            <div class="salao-modal-preview-container" id="salao-modal-add-preview-container"></div>
                            <input type="hidden" name="imagem_destaque" id="salao-modal-add-imagem_destaque">
                        </div>
                    </div>

                    <!-- Seção de Comodidades -->
                    <div class="salao-modal-form-section">
                        <h3>Comodidades</h3>
                        <p class="salao-modal-section-description">Selecione as comodidades disponíveis no seu estabelecimento</p>

                        @php
                        // Agrupar comodidades por categoria
                        $agrupadas = \App\Models\Comodidade::all()->groupBy('categoria');
                        @endphp

                        <div class="salao-modal-comodidades-container">
                            @foreach($agrupadas as $categoria => $items)
                            <div class="salao-modal-comodidade-categoria">
                                <h4>
                                    <span class="material-icons-sharp">
                                        @switch($categoria)
                                        @case('Infraestrutura')
                                        business
                                        @break
                                        @case('Pagamento')
                                        payments
                                        @break
                                        @case('Serviços')
                                        room_service
                                        @break
                                        @case('Ambiente')
                                        style
                                        @break
                                        @default
                                        star
                                        @endswitch
                                    </span>
                                    {{ $categoria }}
                                </h4>

                                <div class="salao-modal-comodidades-grid">
                                    @foreach($items as $comodidade)
                                    <label class="salao-modal-comodidade-item">
                                        <input type="checkbox"
                                            name="comodidades[]"
                                            value="{{ $comodidade->slug }}"
                                            {{ in_array($comodidade->slug, old('comodidades', isset($salao) ? $salao->comodidades->pluck('slug')->toArray() : [])) ? 'checked' : '' }}>
                                        <span class="salao-modal-comodidade-content">
                                            <span class="material-icons-sharp">{{ $comodidade->icone }}</span>
                                            <span class="salao-modal-comodidade-nome">{{ $comodidade->nome }}</span>
                                        </span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="salao-modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('salao-modal-add')">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </dialog>

    <div class="recent-orders">
        <table>
            <thead>
                <tr>
                    <th>Nome do Salão</th>
                    <th>Cidade</th>
                    <th>Telefone</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($saloes->take(6) as $salao)
                <tr>
                    <td data-full-text="{{ $salao->nome }}">{{ $salao->nome }}</td>
                    <td data-full-text="{{ $salao->cidade }}">{{ $salao->cidade }}</td>
                    <td>{{ $salao->telefone }}</td>
                    <td data-full-text="{{ $salao->email }}">{{ $salao->email }}</td>
                    <td>
                        <div class="salao-actions">
                            <button type="button" class="btn-edit" onclick="editSalao('{{ $salao->id }}')">
                                <span class="material-icons-sharp">edit</span>
                            </button>
                            <button type="button" class="btn-delete" onclick="deleteSalao('{{ $salao->id }}')">
                                <span class="material-icons-sharp">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2rem;">
                        <span style="color: var(--color-dark-variant);">Nenhum salão cadastrado</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($saloes->hasPages())
        <div class="pagination">
        {{ $saloes->links('pagination::simple-default') }}
        </div>
        @endif

        
    </div>
</main>

<!-- Modal de Visualização/Edição -->
<dialog id="salao-modal-view" class="salao-admin-modal">
    <div class="salao-modal-content">
        <div class="salao-modal-header">
            <h2>Detalhes do Salão</h2>
            <button type="button" class="salao-modal-close" onclick="closeModal('salao-modal-view')">
                <span class="material-icons-sharp">close</span>
            </button>
        </div>
        <form action="" method="POST" enctype="multipart/form-data" class="salao-modal-form" id="salao-modal-edit-form">
            @csrf
            @method('PUT')
            <div class="salao-modal-body">
                <!-- Seção de Informações Básicas -->
                <div class="salao-modal-form-section">
                    <h3>
                        <span class="material-icons-sharp">info</span>
                        Informações Básicas
                    </h3>
                    <div class="salao-modal-form-grid">
                        <div class="form-group">
                            <label for="view-nome">Nome do Salão</label>
                            <input type="text" id="view-nome" name="nome" class="form-control" required disabled>
                        </div>
                        <div class="form-group">
                            <label for="view-telefone">Telefone</label>
                            <input type="tel" id="view-telefone" name="telefone" class="form-control" required disabled>
                        </div>
                        <div class="form-group">
                            <label for="view-email">Email</label>
                            <input type="email" id="view-email" name="email" class="form-control" required disabled>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="view-descricao">Descrição do Salão</label>
                        <textarea id="view-descricao" name="descricao" rows="3" class="form-control" required disabled></textarea>
                    </div>
                </div>

                <!-- Seção de Localização -->
                <div class="salao-modal-form-section">
                    <h3>
                        <span class="material-icons-sharp">location_on</span>
                        Localização
                    </h3>
                    <div class="salao-modal-form-grid">
                        <div class="form-group">
                            <label for="view-endereco">Endereço</label>
                            <input type="text" id="view-endereco" name="logradouro" class="form-control" required disabled>
                        </div>
                        <div class="form-group">
                            <label for="view-cidade">Cidade</label>
                            <input type="text" id="view-cidade" name="cidade" class="form-control" required disabled>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Localização no Mapa</label>
                        <div class="map-wrapper">
                            <div id="view-map"></div>
                            <div class="map-info">
                                <div class="coordinates-display">
                                    <span>Latitude: <strong id="view-lat-display">-</strong></span>
                                    <span>Longitude: <strong id="view-lng-display">-</strong></span>
                                </div>
                            </div>
                            <input type="hidden" id="view-latitude" name="latitude" required>
                            <input type="hidden" id="view-longitude" name="longitude" required>
                        </div>
                    </div>
                </div>

                <!-- Seção de Horário de Funcionamento -->
                <div class="salao-modal-form-section">
                    <h3>
                        <span class="material-icons-sharp">schedule</span>
                        Horário de Funcionamento
                    </h3>
                    <div class="salao-modal-horario-funcionamento" id="view-horario-container">
                        ${generateHorarioInputs()}
                    </div>
                </div>

                <!-- Seção de Fotos -->
                <div class="salao-modal-form-section">
                    <h3>
                        <span class="material-icons-sharp">photo_library</span>
                        Fotos
                    </h3>
                    <div class="form-group view-mode">
                        <label>Fotos do Salão</label>
                        <div class="salao-modal-preview-container" id="view-preview-container">
                            <!-- Será preenchido via JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- Seção de Comodidades -->
                <div class="salao-modal-form-section">
                    <h3>
                        <span class="material-icons-sharp">star</span>
                        Comodidades
                        <div class="comodidades-stats">
                            <span class="comodidades-count">
                                <span class="material-icons-sharp">check_circle</span>
                                <span id="comodidades-selecionadas">0</span> de <span id="comodidades-total">0</span>
                            </span>
                        </div>
                    </h3>
                    <div class="salao-modal-comodidades-container" id="view-comodidades-container">
                        ${ALL_COMODIDADES_DATA.map(categoria => `
                        <div class="salao-modal-comodidade-categoria">
                            <h4>
                                <span class="material-icons-sharp">${categoria.icone}</span>
                                ${categoria.nome}
                            </h4>
                            <div class="salao-modal-comodidades-grid">
                                ${categoria.items.map(item => `
                                <label class="salao-modal-comodidade-item">
                                    <input type="checkbox"
                                        name="comodidades[]"
                                        value="${item.slug}"
                                        disabled>
                                    <span class="salao-modal-comodidade-content">
                                        <span class="material-icons-sharp">${item.icone}</span>
                                        <span class="salao-modal-comodidade-nome">${item.nome}</span>
                                    </span>
                                </label>
                                `).join('')}
                            </div>
                        </div>
                        `).join('')}
                    </div>
                </div>
            </div>

            <div class="salao-modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('salao-modal-view')">Cancelar</button>
                <button type="button" class="btn btn-primary btn-edit" onclick="enableEditing()">
                    <span class="material-icons-sharp">edit</span>
                    Editar
                </button>
                <button type="submit" class="btn btn-success btn-save" style="display: none;">
                    <span class="material-icons-sharp">save</span>
                    Salvar
                </button>
            </div>
        </form>
    </div>
</dialog>

<!-- Modal de Erro -->
<dialog id="salao-modal-error" class="salao-admin-modal">
    <div class="salao-modal-header error-header">
        <h3>
            <span class="material-icons-sharp">error_outline</span>
            Erro
        </h3>
        <button type="button" class="salao-modal-close" onclick="closeModal('salao-modal-error')">
            <span class="material-icons-sharp">close</span>
        </button>
    </div>
    <div class="salao-modal-body">
        <div class="error-content">
            <div class="icon-status danger">
                <span class="material-icons-sharp">warning</span>
            </div>
            <div class="error-message">
                <h4>Ocorreu um erro</h4>
                <p id="salao-modal-error-text">--</p>
            </div>
        </div>
    </div>
    <div class="salao-modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('salao-modal-error')">
            <span class="material-icons-sharp">close</span>
            Fechar
        </button>
    </div>
</dialog>

<!-- Modal de Sucesso -->
<dialog id="salao-modal-success" class="salao-admin-modal">
    <div class="salao-modal-header success-header">
        <h3>
            <span class="material-icons-sharp">check_circle</span>
            Sucesso
        </h3>
        <button type="button" class="salao-modal-close" onclick="closeModal('salao-modal-success')">
            <span class="material-icons-sharp">close</span>
        </button>
    </div>
    <div class="salao-modal-body">
        <div class="success-content">
            <div class="icon-status success">
                <span class="material-icons-sharp">check_circle</span>
            </div>
            <div class="success-message">
                <h4>Operação Concluída</h4>
                <p id="salao-modal-success-text">--</p>
            </div>
        </div>
    </div>
    <div class="salao-modal-footer">
        <button type="button" class="btn btn-success" onclick="closeModal('salao-modal-success')">
            <span class="material-icons-sharp">check</span>
            OK
        </button>
    </div>
</dialog>

@php
$allComodidadesForJs = \App\Models\Comodidade::all()->groupBy('categoria')->map(function ($items, $categoria) {
$categoryIcon = match($categoria) {
'Infraestrutura' => 'business',
'Pagamento' => 'payments',
'Serviços' => 'room_service',
'Ambiente' => 'style',
default => 'star',
};
return [
'nome' => $categoria,
'icone' => $categoryIcon,
'items' => $items->map(function($item) {
return ['slug' => $item->slug, 'nome' => $item->nome, 'icone' => $item->icone];
})->values()
];
})->values();
@endphp

<script>
    // Coordenadas padrão para Beira
    const BEIRA_COORDINATES = {
        lat: -19.8362891,
        lng: 34.8383899
    };

    // Variáveis globais para os mapas
    let addMap = null;
    let addMarker = null;
    let viewMap = null;
    let viewMarker = null;
    let mapInitRetries = 0;
    const MAX_RETRIES = 3;

    // Função para mostrar loading state
    function showMapLoading(containerId) {
        const container = document.getElementById(containerId);
        if (container) {
            container.innerHTML = `
                <div class="map-loading">
                    <div class="spinner"></div>
                    <p>Carregando mapa...</p>
                </div>
            `;
        }
    }

    // Função para inicializar o mapa com retry
    function initializeMap(containerId, coordinates, options = {}) {
        return new Promise((resolve, reject) => {
            try {
                const map = L.map(containerId, {
                    zoomControl: false, // Desabilitar controles padrão de zoom
                    ...options
                }).setView([coordinates.lat, coordinates.lng], 13);

                // Adicionar controles personalizados
                L.control.zoom({
                    position: 'bottomright'
                }).addTo(map);

                L.control.scale({
                    imperial: false,
                    position: 'bottomleft'
                }).addTo(map);

                // Adicionar controle de tela cheia
                L.control.fullscreen({
                    position: 'topright',
                    title: {
                        'false': 'Ver em tela cheia',
                        'true': 'Sair da tela cheia'
                    }
                }).addTo(map);

                // Adicionar camada do OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                resolve(map);
            } catch (error) {
                reject(error);
            }
        });
    }

    // Função para abrir o modal
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.showModal();

            // Se for o modal de adicionar salão, inicializar o mapa
            if (modalId === 'salao-modal-add') {
                const mapContainer = document.getElementById('salao-modal-add-map');
                if (!mapContainer) {
                    console.error('Container do mapa não encontrado');
                    return;
                }

                // Garantir que o container tenha altura
                mapContainer.style.height = '400px';

                // Mostrar loading state
                showMapLoading('salao-modal-add-map');

                // Pequeno delay para garantir que o modal esteja visível
                setTimeout(() => {
                    if (!addMap) {
                        console.log('Inicializando mapa do modal adicionar...');
                        initializeMap('salao-modal-add-map', BEIRA_COORDINATES)
                            .then(map => {
                                addMap = map;

                                // Adicionar marcador
                                addMarker = L.marker([BEIRA_COORDINATES.lat, BEIRA_COORDINATES.lng], {
                                    draggable: true
                                }).addTo(addMap);

                                // Evento de clique no mapa
                                addMap.on('click', function(e) {
                                    addMarker.setLatLng(e.latlng);
                                    updateCoordinates('salao-modal-add', e.latlng.lat, e.latlng.lng);
                                });

                                // Evento de arrastar marcador
                                addMarker.on('dragend', function(e) {
                                    const position = e.target.getLatLng();
                                    updateCoordinates('salao-modal-add', position.lat, position.lng);
                                });

                                // Atualizar coordenadas iniciais
                                updateCoordinates('salao-modal-add', BEIRA_COORDINATES.lat, BEIRA_COORDINATES.lng);

                                console.log('Mapa inicializado com sucesso');
                            })
                            .catch(error => {
                                console.error('Erro ao inicializar o mapa:', error);
                                if (mapInitRetries < MAX_RETRIES) {
                                    mapInitRetries++;
                                    console.log(`Tentativa ${mapInitRetries} de ${MAX_RETRIES}...`);
                                    setTimeout(() => openModal(modalId), 1000);
                                } else {
                                    mapContainer.innerHTML = `
                                        <div class="map-error">
                                            <p>Erro ao carregar o mapa</p>
                                            <button onclick="retryMapInit('${modalId}')" class="btn btn-primary">
                                                <span class="material-icons-sharp">refresh</span>
                                                Tentar Novamente
                                            </button>
                                        </div>
                                    `;
                                }
                            });
                    } else {
                        console.log('Atualizando tamanho do mapa existente...');
                        addMap.invalidateSize();
                    }
                }, 300);
            }
        }
    }

    // Função para tentar inicializar o mapa novamente
    function retryMapInit(modalId) {
        mapInitRetries = 0;
        openModal(modalId);
    }

    // Função para fechar o modal
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.close();
        }
    }

    // Função para atualizar coordenadas e buscar endereço
    function updateCoordinates(prefix, lat, lng) {
        console.log(`Atualizando coordenadas para ${prefix}: ${lat}, ${lng}`);

        // Atualizar campos de coordenadas
        const latInput = document.getElementById(`${prefix}-latitude`);
        const lngInput = document.getElementById(`${prefix}-longitude`);
        const latDisplay = document.getElementById(`${prefix}-lat-display`);
        const lngDisplay = document.getElementById(`${prefix}-lng-display`);

        if (latInput) latInput.value = lat;
        if (lngInput) lngInput.value = lng;
        if (latDisplay) latDisplay.textContent = lat.toFixed(6);
        if (lngDisplay) lngDisplay.textContent = lng.toFixed(6);

        // Buscar informações do endereço
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`)
            .then(response => response.json())
            .then(data => {
                if (data && data.address) {
                    console.log('Dados do endereço:', data.address);

                    // Atualizar campo de endereço
                    const enderecoInput = document.getElementById(`${prefix}-endereco`);
                    if (enderecoInput) {
                        let endereco = '';
                        if (data.address.road) endereco += data.address.road;
                        if (data.address.house_number) endereco += `, ${data.address.house_number}`;
                        enderecoInput.value = endereco.trim();
                    }

                    // Atualizar campo de bairro
                    const bairroInput = document.getElementById(`${prefix}-bairro`);
                    if (bairroInput) {
                        bairroInput.value = data.address.neighbourhood || data.address.suburb || '';
                    }

                    // Atualizar campo de cidade
                    const cidadeInput = document.getElementById(`${prefix}-cidade`);
                    if (cidadeInput) {
                        cidadeInput.value = data.address.city || data.address.town || 'Beira';
                    }
                }
            })
            .catch(error => {
                console.error('Erro ao buscar endereço:', error);
            });
    }

    // Inicializar quando o DOM estiver pronto
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM carregado, configurando eventos...');
    });

    // Função para obter a localização atual do usuário
    function getCurrentLocation(prefix) {
        const button = document.querySelector(`.btn-location[onclick="getCurrentLocation('${prefix}')"]`);
        if (!button) {
            console.error('Botão de localização não encontrado');
            return;
        }

        const icon = button.querySelector('.material-icons-sharp');
        if (!icon) {
            console.error('Ícone não encontrado no botão de localização');
            return;
        }

        // Adicionar classe de loading
        icon.classList.add('spinning');
        button.disabled = true;

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    // Atualizar o mapa e marcador
                    let currentMap, currentMarker;
                    if (prefix === 'salao-modal-add') {
                        currentMap = addMap;
                        currentMarker = addMarker;
                    } else if (prefix === 'view') {
                        currentMap = viewMap;
                        currentMarker = viewMarker;
                    }

                    if (currentMap && currentMarker) {
                        currentMap.setView([lat, lng], 15);
                        currentMarker.setLatLng([lat, lng]);
                        updateCoordinates(prefix, lat, lng);
                    } else {
                        console.error('Mapa ou marcador não inicializado');
                    }

                    // Remover classe de loading
                    icon.classList.remove('spinning');
                    button.disabled = false;
                },
                function(error) {
                    console.error('Erro ao obter localização:', error);
                    alert('Erro ao obter sua localização. Por favor, verifique as permissões do navegador.');
                    icon.classList.remove('spinning');
                    button.disabled = false;
                }, {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        } else {
            alert('Seu navegador não suporta geolocalização.');
            icon.classList.remove('spinning');
            button.disabled = false;
        }
    }

    // Função para mostrar mensagem de sucesso
    function showSuccessModal(message) {
        const successModal = document.createElement('div');
        successModal.className = 'salao-modal-success';
        successModal.innerHTML = `
            <div class="salao-modal-success-content">
                <div class="salao-modal-success-icon">
                    <span class="material-icons-sharp">check_circle</span>
                </div>
                <h3>Sucesso!</h3>
                <p>${message}</p>
                <div class="salao-modal-success-actions">
                    <button type="button" class="btn btn-primary" onclick="location.reload()">OK</button>
                </div>
            </div>
        `;
        document.body.appendChild(successModal);
        setTimeout(() => {
            successModal.remove();
            location.reload();
        }, 3000);
    }

    // Função para mostrar mensagem de erro
    function showErrorModal(message, errors = null) {
        // Remove qualquer modal de erro existente
        const existingModal = document.querySelector('.salao-modal-error');
        if (existingModal) {
            existingModal.remove();
        }

        // Fecha o modal de salão temporariamente
        const salaoModal = document.querySelector('.salao-admin-modal');
        if (salaoModal) {
            salaoModal.style.display = 'none';
        }

        const errorModal = document.createElement('div');
        errorModal.className = 'salao-modal-error';

        let errorContent = `<p>${message}</p>`;

        if (errors) {
            errorContent += '<div class="error-details">';
            if (typeof errors === 'object') {
                Object.entries(errors).forEach(([field, messages]) => {
                    const fieldNames = {
                        'horario_funcionamento': 'Horário de Funcionamento',
                        'nome': 'Nome',
                        'email': 'E-mail',
                        'telefone': 'Telefone',
                        'endereco': 'Endereço',
                        'descricao': 'Descrição',
                        'fotos': 'Fotos'
                    };

                    const fieldName = fieldNames[field] || field;
                    errorContent += `<div class="error-field">
                        <strong>${fieldName}:</strong>
                        <ul>
                            ${Array.isArray(messages) ? messages.map(msg => `<li>${msg}</li>`).join('') : `<li>${messages}</li>`}
                        </ul>
                    </div>`;
                });
            } else {
                errorContent += `<div class="error-message">${errors}</div>`;
            }
            errorContent += '</div>';
        }

        errorModal.innerHTML = `
            <div class="salao-modal-error-content">
                <div class="salao-modal-error-icon">
                    <span class="material-icons-sharp">error</span>
                </div>
                <h3>Erro!</h3>
                ${errorContent}
                <div class="salao-modal-error-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeErrorModal()">Fechar</button>
                </div>
            </div>
        `;
        document.body.appendChild(errorModal);
    }

    // Função para fechar o modal de erro
    function closeErrorModal() {
        const errorModal = document.querySelector('.salao-modal-error');
        if (errorModal) {
            errorModal.remove();
        }

        // Reabre o modal de salão
        const salaoModal = document.querySelector('.salao-admin-modal');
        if (salaoModal) {
            salaoModal.style.display = 'block';
        }
    }

    // Adicionar estilos para os modais de sucesso e erro
    const style = document.createElement('style');
    style.textContent = `
        /* Estilos base para todos os modais */
        .salao-admin-modal {
            z-index: 1000;
        }

        /* Estilos para o modal de erro/sucesso */
        .salao-modal-success,
        .salao-modal-error {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .salao-modal-success-content,
        .salao-modal-error-content {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            position: relative;
            z-index: 10000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Estilos para detalhes de erro */
        .error-details {
            text-align: left;
            margin-top: 1rem;
            padding: 1rem;
            background: var(--color-background);
            border-radius: 8px;
        }

        .error-field {
            margin-bottom: 0.5rem;
        }

        .error-field strong {
            color: var(--color-danger);
            display: block;
            margin-bottom: 0.3rem;
        }

        .error-field ul {
            margin: 0;
            padding-left: 1.5rem;
            color: var(--color-info-dark);
        }

        .error-message {
            color: var(--color-danger);
            margin-top: 0.5rem;
        }
    `;
    document.head.appendChild(style);

    // Interceptar o envio do formulário de adição
    document.getElementById('salao-modal-add-form')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw {
                            message: data.message || 'Erro ao salvar salão',
                            errors: data.errors || null
                        };
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.message) {
                    closeModal('salao-modal-add');
                    showSuccessModal(data.message);
                }
            })
            .catch(error => {
                console.log('Erro capturado:', error);
                showErrorModal(error.message, error.errors);
            });
    });

    // Interceptar o envio do formulário de edição
    document.getElementById('salao-modal-edit-form')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw {
                            message: data.message || 'Erro ao atualizar salão',
                            errors: data.errors || null
                        };
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.message) {
                    closeModal('salao-modal-edit');
                    showSuccessModal(data.message);
                }
            })
            .catch(error => {
                console.log('Erro capturado:', error);
                showErrorModal(error.message, error.errors);
            });
    });

    // Função para controlar os horários de funcionamento
    function toggleHorario(checkbox, prefix = '') {
        const dia = checkbox.dataset.dia;
        const horariosContainer = document.getElementById(`${prefix}horarios-${dia}`);
        if (!horariosContainer) {
            console.error(`Container de horários não encontrado para o dia ${dia}`);
            return;
        }

        const inputs = horariosContainer.querySelectorAll('input[type="time"]');
        inputs.forEach(input => {
            input.disabled = !checkbox.checked;
            if (!checkbox.checked) {
                input.value = '';
            }
        });
    }

    const ALL_COMODIDADES_DATA = JSON.parse('@json($allComodidadesForJs)'); // Dados das comodidades para JS - Parse para evitar linter error
    let currentSalaoId = null;
    let editMap = null;
    let editMarker = null;

    // Variável global para armazenar os arquivos
    let newFiles = [];

    // Configurar fechamento ao clicar fora (para cada modal)
    const modalIds = ['salao-modal-add', 'salao-modal-view', 'salao-modal-edit', 'salao-modal-error', 'salao-modal-success'];
    modalIds.forEach(modalId => {
        const modalElement = document.getElementById(modalId);
        if (modalElement) {
            const modalContent = modalElement.querySelector('.salao-modal-content');
            if (modalContent) {
                modalContent.addEventListener('click', function(event) {
                    event.stopPropagation();
                });
            }
        }
    });

    // Adicionar função de inicialização do mapa
    function initViewMap(lat, lng) {
        if (viewMap) {
            viewMap.remove();
        }

        // Inicializar o mapa
        viewMap = L.map('view-map').setView([lat, lng], 15);

        // Adicionar camada do OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(viewMap);

        // Adicionar marcador
        if (viewMarker) {
            viewMarker.remove();
        }
        viewMarker = L.marker([lat, lng]).addTo(viewMap);

        // Atualizar após o mapa ser carregado
        viewMap.whenReady(() => {
            viewMap.invalidateSize();
        });
    }

    function editSalao(id) {
        // Criar o conteúdo do modal primeiro
        const modalView = document.getElementById('salao-modal-view');
        if (!modalView) {
            console.error('Modal de visualização não encontrado');
            showNotification('Erro ao abrir modal de visualização', 'error');
            return;
        }

        // Mostrar loading state
        const loadingHtml = `
        <div class="loading-state">
            <span class="material-icons-sharp spinning">refresh</span>
            <p>Carregando dados do salão...</p>
        </div>
    `;

        // Mostrar loading e abrir modal
        modalView.innerHTML = loadingHtml;
        openModal('salao-modal-view');

        // Fazer a requisição
        fetch(`/admin/saloes/${id}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erro na requisição: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                // Verificar a estrutura da resposta
                const salao = data.data || data.salao || data;
                if (!salao || typeof salao !== 'object') {
                    throw new Error('Estrutura de dados inválida');
                }

                // Debug dos dados recebidos
                console.log('Dados do salão:', salao);
                console.log('Comodidades do salão:', salao.comodidades);

                // Restaurar o conteúdo do modal com os dados
                modalView.innerHTML = generateModalContent(salao);

                // Aguardar o próximo ciclo do event loop para garantir que o DOM foi atualizado
                setTimeout(() => {
                    try {
                        // Atualizar elementos com segurança
                        const elements = {
                            'view-nome': salao.nome,
                            'view-telefone': salao.telefone,
                            'view-email': salao.email,
                            'view-descricao': salao.descricao,
                            'view-endereco': salao.logradouro || salao.endereco,
                            'view-cidade': salao.cidade,
                            'view-lat-display': salao.latitude,
                            'view-lng-display': salao.longitude
                        };

                        Object.entries(elements).forEach(([id, value]) => {
                            const element = document.getElementById(id);
                            if (element) {
                                if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
                                    element.value = value || '';
                                } else {
                                    element.textContent = value || '-';
                                }
                            }
                        });

                        // Atualizar campos hidden de latitude e longitude
                        const latInput = document.getElementById('view-latitude');
                        const lngInput = document.getElementById('view-longitude');
                        if (latInput && lngInput) {
                            latInput.value = salao.latitude;
                            lngInput.value = salao.longitude;
                        }

                        // Inicializar mapa com verificação
                        if (salao.latitude && salao.longitude) {
                            initViewMap(salao.latitude, salao.longitude);
                        }

                        // Atualizar horários
                        if (salao.horario_funcionamento) {
                            atualizarHorariosFuncionamento(salao.horario_funcionamento);
                        }

                        // Atualizar comodidades
                        if (salao.comodidades && Array.isArray(salao.comodidades)) {
                            atualizarComodidades(salao.comodidades);
                        }


                        // Atualizar comodidades
                        if (salao.comodidades && Array.isArray(salao.comodidades)) {
                            // Marcar as comodidades selecionadas
                            const comodidadesContainer = document.querySelector('#view-comodidades-container');
                            if (comodidadesContainer) {
                                // Primeiro, desmarcar todas as comodidades
                                const checkboxes = comodidadesContainer.querySelectorAll('input[type="checkbox"]');
                                checkboxes.forEach(checkbox => {
                                    checkbox.checked = false;
                                    const item = checkbox.closest('.salao-modal-comodidade-item');
                                    if (item) {
                                        item.classList.remove('selected');
                                        // Remover etiqueta existente se houver
                                        const existingBadge = item.querySelector('.comodidade-badge');
                                        if (existingBadge) {
                                            existingBadge.remove();
                                        }
                                    }
                                });

                                // Contar comodidades selecionadas
                                let comodidadesSelecionadas = 0;
                                let totalComodidades = 0;

                                // Agora, marcar as comodidades selecionadas
                                salao.comodidades.forEach(categoria => {
                                    if (categoria.items && Array.isArray(categoria.items)) {
                                        categoria.items.forEach(item => {
                                            totalComodidades++;
                                            if (item.selected) {
                                                comodidadesSelecionadas++;
                                                const checkbox = comodidadesContainer.querySelector(`input[type="checkbox"][value="${item.slug}"]`);
                                                if (checkbox) {
                                                    checkbox.checked = true;
                                                    const item = checkbox.closest('.salao-modal-comodidade-item');
                                                    if (item) {
                                                        item.classList.add('selected');

                                                        // Adicionar etiqueta visual
                                                        const badgeHtml = `
                                                    <div class="comodidade-badge">
                                                        <span class="material-icons-sharp">check</span>
                                                    </div>
                                                `;
                                                        item.insertAdjacentHTML('beforeend', badgeHtml);
                                                    }
                                                }
                                            }
                                        });
                                    }
                                });

                                // Atualizar o indicador de comodidades
                                const comodidadesHeader = comodidadesContainer.querySelector('h3');
                                if (comodidadesHeader) {
                                    comodidadesHeader.innerHTML = `
                                <span class="material-icons-sharp">star</span>
                                Comodidades
                                <span class="comodidades-indicator">${comodidadesSelecionadas}/${totalComodidades}</span>
                            `;
                                }



                                // Adicionar lista de comodidades selecionadas
                                const selectedComodidades = [];
                                salao.comodidades.forEach(categoria => {
                                    if (categoria.items && Array.isArray(categoria.items)) {
                                        categoria.items.forEach(item => {
                                            if (item.selected) {
                                                selectedComodidades.push({
                                                    nome: item.nome,
                                                    icone: item.icone,
                                                    categoria: categoria.nome
                                                });
                                            }
                                        });
                                    }
                                });

                                const selectedComodidadesHtml = `
                            <div class="selected-comodidades-list">
                                <h4>Comodidades Disponíveis</h4>
                                <div class="selected-comodidades-grid">
                                    ${selectedComodidades.map(comodidade => `
                                        <div class="selected-comodidade-item">
                                            <span class="material-icons-sharp">${comodidade.icone}</span>
                                            <div class="comodidade-info">
                                                <span class="comodidade-nome">${comodidade.nome}</span>
                                                <span class="comodidade-categoria">${comodidade.categoria}</span>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        `;

                                // Inserir após o cabeçalho
                                const header = comodidadesContainer.querySelector('h3');
                                if (header) {
                                    header.insertAdjacentHTML('afterend', selectedComodidadesHtml);
                                }
                            }
                        }

                        // Atualizar fotos
                        if (salao.imagens) {
                            const previewContainer = document.getElementById('view-preview-container');
                            if (previewContainer) {
                                previewContainer.innerHTML = formatImagens(salao.imagens);
                            }
                        }

                        // Armazenar o ID do salão atual
                        currentSalaoId = id;


                    } catch (error) {
                        console.error('Erro ao atualizar elementos:', error);
                        showNotification('Erro ao carregar dados do salão: ' + error.message, 'error');
                    }
                }, 0);
            })
            .catch(error => {
                console.error('Erro:', error);
                modalView.innerHTML = `
            <div class="error-state">
                <span class="material-icons-sharp">error_outline</span>
                <p>Erro ao carregar dados do salão</p>
                <small>${error.message}</small>
            </div>
        `;
                showNotification('Erro ao carregar dados do salão: ' + error.message, 'error');
            });


    }

    // Função para gerar o conteúdo do modal
    function generateModalContent(salao) {
        return `
        <div class="salao-modal-content">
            <div class="salao-modal-header">
                <h2>Detalhes do Salão</h2>
                <button type="button" class="salao-modal-close" onclick="closeModal('salao-modal-view')">
                    <span class="material-icons-sharp">close</span>
                </button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="salao-modal-form" id="salao-modal-edit-form">
                @csrf
                @method('PUT')
                <div class="salao-modal-body">
                    <!-- Seção de Informações Básicas -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">info</span>
                            Informações Básicas
                        </h3>
                        <div class="salao-modal-form-grid">
                            <div class="form-group">
                                <label for="view-nome">Nome do Salão</label>
                                <input type="text" id="view-nome" name="nome" class="form-control" required disabled>
                            </div>
                            <div class="form-group">
                                <label for="view-telefone">Telefone</label>
                                <input type="tel" id="view-telefone" name="telefone" class="form-control" required disabled>
                            </div>
                            <div class="form-group">
                                <label for="view-email">Email</label>
                                <input type="email" id="view-email" name="email" class="form-control" required disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="view-descricao">Descrição do Salão</label>
                            <textarea id="view-descricao" name="descricao" rows="3" class="form-control" required disabled></textarea>
                        </div>
                    </div>

                    <!-- Seção de Localização -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">location_on</span>
                            Localização
                        </h3>
                        <div class="salao-modal-form-grid">
                            <div class="form-group">
                                <label for="view-endereco">Endereço</label>
                                <input type="text" id="view-endereco" name="logradouro" class="form-control" required disabled>
                            </div>
                            <div class="form-group">
                                <label for="view-cidade">Cidade</label>
                                <input type="text" id="view-cidade" name="cidade" class="form-control" required disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Localização no Mapa</label>
                            <div class="map-wrapper">
                                <div id="view-map"></div>
                                <div class="map-info">
                                    <div class="coordinates-display">
                                        <span>Latitude: <strong id="view-lat-display">-</strong></span>
                                        <span>Longitude: <strong id="view-lng-display">-</strong></span>
                                    </div>
                                </div>
                                <input type="hidden" id="view-latitude" name="latitude" required>
                                <input type="hidden" id="view-longitude" name="longitude" required>
                            </div>
                        </div>
                    </div>

                    <!-- Seção de Horário de Funcionamento -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">schedule</span>
                            Horário de Funcionamento
                        </h3>
                        <div class="salao-modal-horario-funcionamento" id="view-horario-container">
                            ${generateHorarioInputs()}
                        </div>
                    </div>

                    <!-- Seção de Fotos -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">photo_library</span>
                            Fotos
                        </h3>
                        <div class="form-group view-mode">
                            <label>Fotos do Salão</label>
                            <div class="salao-modal-preview-container" id="view-preview-container">
                                <!-- Será preenchido via JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Seção de Comodidades -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">star</span>
                            Comodidades
                            <div class="comodidades-stats">
                                <span class="comodidades-count">
                                    <span class="material-icons-sharp">check_circle</span>
                                    <span id="comodidades-selecionadas">0</span> de <span id="comodidades-total">0</span>
                                </span>
                            </div>
                        </h3>
                        <div class="salao-modal-comodidades-container" id="view-comodidades-container">
                            ${ALL_COMODIDADES_DATA.map(categoria => `
                                <div class="salao-modal-comodidade-categoria">
                                    <h4>
                                        <span class="material-icons-sharp">${categoria.icone}</span>
                                        ${categoria.nome}
                                    </h4>
                                    <div class="salao-modal-comodidades-grid">
                                        ${categoria.items.map(item => `
                                            <label class="salao-modal-comodidade-item">
                                                <input type="checkbox"
                                                    name="comodidades[]"
                                                    value="${item.slug}"
                                                    disabled>
                                                <span class="salao-modal-comodidade-content">
                                                    <span class="material-icons-sharp">${item.icone}</span>
                                                    <span class="salao-modal-comodidade-nome">${item.nome}</span>
                                                </span>
                                            </label>
                                        `).join('')}
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>

                <div class="salao-modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('salao-modal-view')">Cancelar</button>
                    <button type="button" class="btn btn-primary btn-edit" onclick="enableEditing()">
                        <span class="material-icons-sharp">edit</span>
                        Editar
                    </button>
                    <button type="submit" class="btn btn-success btn-save" style="display: none;">
                        <span class="material-icons-sharp">save</span>
                        Salvar
                    </button>
                </div>
            </form>
        </div>
    `;
    }

    // Função auxiliar para gerar os inputs de horário
    function generateHorarioInputs() {
        const dias = {
            'domingo': 'Domingo',
            'segunda': 'Segunda-feira',
            'terca': 'Terça-feira',
            'quarta': 'Quarta-feira',
            'quinta': 'Quinta-feira',
            'sexta': 'Sexta-feira',
            'sabado': 'Sábado'
        };

        return Object.entries(dias).map(([key, label]) => `
        <div class="salao-modal-dia-horario">
            <div class="salao-modal-dia-header">
                <label class="salao-modal-dia-checkbox">
                    <input type="checkbox"
                        class="salao-modal-dia-toggle"
                        data-dia="${key}"
                        onchange="toggleHorario(this, 'view')"
                        disabled>
                    <span class="salao-modal-dia-nome">
                        <span class="material-icons-sharp">event</span>
                        ${label}
                    </span>
                </label>
            </div>
            <div class="salao-modal-horarios" id="view-horarios-${key}">
                <div class="salao-modal-horario-inputs">
                    <div class="salao-modal-time-input">
                        <label>Horário de Abertura</label>
                        <input type="time"
                            name="horario_funcionamento[${key}][abre]"
                            class="form-control"
                            disabled>
                    </div>
                    <div class="salao-modal-time-input">
                        <label>Horário de Fechamento</label>
                        <input type="time"
                            name="horario_funcionamento[${key}][fecha]"
                            class="form-control"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
    }

    // Função auxiliar para gerar os inputs de comodidades
    function generateComodidadesInputs() {
        return ALL_COMODIDADES_DATA.map(categoria => `
        <div class="salao-modal-comodidade-categoria">
            <h4>
                <span class="material-icons-sharp">${categoria.icone}</span>
                ${categoria.nome}
            </h4>
            <div class="salao-modal-comodidades-grid">
                ${categoria.items.map(item => `
                    <label class="salao-modal-comodidade-item">
                        <input type="checkbox"
                            name="comodidades[]"
                            value="${item.slug}"
                            disabled>
                        <span class="salao-modal-comodidade-content">
                            <span class="material-icons-sharp">${item.icone}</span>
                            <span class="salao-modal-comodidade-nome">${item.nome}</span>
                        </span>
                    </label>
                `).join('')}
            </div>
        </div>
    `).join('');
    }

    // Função auxiliar para atualizar elementos com segurança
    function updateElement(elementId, value) {
        const element = document.getElementById(elementId);
        if (element) {
            element.textContent = value || '-';
        } else {
            console.warn(`Elemento não encontrado: ${elementId}`);
        }
    }

    // Adicionar estilos para estados de loading e erro
    const styleElement = document.createElement('style');
    styleElement.textContent = `
    .loading-state, .error-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        text-align: center;
    }

    .loading-state {
        color: var(--color-primary);
    }

    .error-state {
        color: var(--color-danger);
    }

    .loading-state .material-icons-sharp,
    .error-state .material-icons-sharp {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .loading-state p,
    .error-state p {
        color: var(--color-dark);
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    .error-state small {
        color: var(--color-danger);
        font-size: 0.9rem;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .spinning {
        animation: spin 1s linear infinite;
    }
`;
    document.head.appendChild(styleElement);

    // Função para marcar destaque (adaptada)
    function marcarDestaque(button, destaqueInputId, isNew = false) {
        const targetDestaqueInput = document.getElementById(destaqueInputId);
        const currentPreviewItem = button.closest('.salao-modal-preview-item');
        const allPreviewItems = currentPreviewItem.parentElement.querySelectorAll('.salao-modal-preview-item');

        // Desmarcar todos os outros botões e badges
        allPreviewItems.forEach(item => {
            item.classList.remove('destaque');
            item.querySelector('.btn-destaque')?.classList.remove('active');
            item.querySelector('.btn-destaque .material-icons-sharp').textContent = 'star_outline';
            const badge = item.querySelector('.salao-modal-destaque-badge');
            if (badge) badge.remove();
        });

        // Marcar o item clicado
        currentPreviewItem.classList.add('destaque');
        button.classList.add('active');
        button.querySelector('.material-icons-sharp').textContent = 'star';

        // Adicionar badge visual
        const badgeHtml = `
        <div class="salao-modal-destaque-badge">
            <span class="material-icons-sharp">star</span>
            Foto Principal
        </div>
    `;
        currentPreviewItem.insertAdjacentHTML('beforeend', badgeHtml);

        // Atualizar o input hidden
        if (isNew) {
            const tempIndex = currentPreviewItem.dataset.newIndex;
            targetDestaqueInput.value = `new_${tempIndex}`;
        } else {
            targetDestaqueInput.value = currentPreviewItem.dataset.imageId;
        }

        // Debug
        console.log('Imagem de destaque atualizada:', targetDestaqueInput.value);
    }

    // Função para mostrar notificações
    function showNotification(message, type = 'info') {
        if (type === 'error') {
            // Atualiza o texto do erro
            const errorText = document.getElementById('salao-modal-error-text');
            if (errorText) {
                errorText.textContent = message;
            }
            // Abre o modal de erro
            openModal('salao-modal-error');
        } else if (type === 'success') {
            // Atualiza o texto do sucesso
            const successText = document.getElementById('salao-modal-success-text');
            if (successText) {
                successText.textContent = message;
            }
            // Abre o modal de sucesso
            openModal('salao-modal-success');
        }
    }

    // Funções de formatação para o modal de visualização
    function formatHorarioFuncionamento(horarios) {
        if (!horarios || Object.keys(horarios).length === 0) {
            return '<p class="text-muted">Nenhum horário cadastrado</p>';
        }

        const diasSemana = {
            'domingo': 'Domingo',
            'segunda': 'Segunda-feira',
            'terca': 'Terça-feira',
            'quarta': 'Quarta-feira',
            'quinta': 'Quinta-feira',
            'sexta': 'Sexta-feira',
            'sabado': 'Sábado'
        };

        return Object.entries(horarios)
            .map(([dia, horario]) => {
                if (!horario || !horario.abre || !horario.fecha) return '';

                return `
                <div class="salao-modal-horario-item">
                    <span class="dia">
                        <span class="material-icons-sharp">event</span>
                        ${diasSemana[dia]}
                    </span>
                    <span class="horario">
                        <span class="material-icons-sharp">schedule</span>
                        ${formatTime(horario.abre)} - ${formatTime(horario.fecha)}
                    </span>
                </div>
            `;
            })
            .filter(item => item !== '')
            .join('') || '<p class="text-muted">Nenhum horário cadastrado</p>';
    }

    function formatTime(time) {
        if (!time) return '--:--';
        return time.substring(0, 5); // Retorna apenas HH:mm
    }

    function formatComodidades(comodidades) {
        if (!comodidades || comodidades.length === 0) {
            return '<p class="text-muted">Nenhuma comodidade cadastrada</p>';
        }

        // Se comodidades for um array de strings (slugs)
        if (typeof comodidades[0] === 'string') {
            return comodidades.map(slug => {
                const comodidade = findComodidadeBySlug(slug);
                if (!comodidade) return '';

                return `
                <div class="salao-modal-comodidade-badge">
                    <span class="material-icons-sharp">${comodidade.icone}</span>
                    ${comodidade.nome}
                </div>
            `;
            }).join('');
        }

        // Se comodidades já for um array de objetos
        return comodidades.map(comodidade => `
        <div class="salao-modal-comodidade-badge">
            <span class="material-icons-sharp">${comodidade.icone}</span>
            ${comodidade.nome}
        </div>
    `).join('');
    }

    function findComodidadeBySlug(slug) {
        // Procurar a comodidade nos dados globais
        for (const categoria of ALL_COMODIDADES_DATA) {
            const found = categoria.items.find(item => item.slug === slug);
            if (found) return found;
        }
        return null;
    }

    function formatImagens(imagens) {
        if (!imagens || imagens.length === 0) {
            return '<p class="text-muted">Nenhuma imagem cadastrada</p>';
        }

        return imagens.map((imagem, index) => {
                // Verificar a estrutura do objeto imagem
                let imageUrl;
                let isDestaque = false;

                if (typeof imagem === 'string') {
                    imageUrl = imagem;
                } else if (typeof imagem === 'object') {
                    // Usar imagem_url que é o campo específico retornado pela API
                    imageUrl = imagem.imagem_url || '';
                    // O campo destaque é um número (0 ou 1)
                    isDestaque = imagem.destaque === 1;
                }

                // Se não conseguir determinar a URL, pular esta imagem
                if (!imageUrl) {
                    console.warn('Imagem sem URL válida:', imagem);
                    return '';
                }

                return `
            <div class="salao-modal-preview-item ${isDestaque ? 'destaque' : ''}" data-image-id="${imagem.id || index}">
                <img src="${imageUrl}" alt="Foto do salão" onerror="this.onerror=null; this.src='/images/no-image.png';">
                ${isDestaque ? `
                    <div class="salao-modal-destaque-badge">
                        <span class="material-icons-sharp">star</span>
                        Foto Principal
                    </div>
                ` : ''}
            </div>
        `;
            })
            .filter(html => html !== '') // Remover imagens inválidas
            .join('');
    }

    // Adicionar função para debug de objetos complexos
    function debugObject(obj, label = 'Debug') {
        console.log(`${label}:`, JSON.stringify(obj, null, 2));
    }

    function enableEditing() {
        const form = document.getElementById('salao-modal-edit-form');
        const inputs = form.querySelectorAll('input, textarea, select');
        const editButton = form.querySelector('.btn-edit');
        const saveButton = form.querySelector('.btn-save');
        const mapControls = document.querySelectorAll('.view-mode');
        const formSections = form.querySelectorAll('.salao-modal-form-section');

        // Adicionar classe de edição ao formulário
        form.classList.add('editing-mode');

        // Habilitar todos os campos com animação
        inputs.forEach((input, index) => {
            // Adicionar atraso para criar efeito de cascata
            setTimeout(() => {
                input.disabled = false;
                input.classList.add('field-activated');

                // Adicionar efeito de destaque
                const fieldWrapper = input.closest('.form-group');
                if (fieldWrapper) {
                    fieldWrapper.classList.add('field-highlight');

                    // Remover destaque após animação
                    setTimeout(() => {
                        fieldWrapper.classList.remove('field-highlight');
                    }, 1000);
                }
            }, index * 50); // 50ms de atraso entre cada campo
        });

        // Adicionar efeito de destaque às seções
        formSections.forEach((section, index) => {
            setTimeout(() => {
                section.classList.add('section-activated');
            }, index * 100); // 100ms de atraso entre cada seção
        });

        // Mostrar botão de salvar e esconder botão de editar com animação
        editButton.style.display = 'none';
        saveButton.style.display = 'inline-flex';
        saveButton.classList.add('btn-appear');

        // Habilitar controles do mapa
        mapControls.forEach(control => {
            control.classList.remove('view-mode');
        });

        // Atualizar a action do formulário
        const salaoId = currentSalaoId; // Assumindo que você tem essa variável global
        form.action = `/admin/saloes/${salaoId}`;

        // Reinicializar o mapa em modo de edição
        const lat = document.getElementById('view-latitude').value;
        const lng = document.getElementById('view-longitude').value;
        if (lat && lng) {
            initViewMap(lat, lng, true); // true para modo de edição
        }

        // Adicionar mensagem de edição
        const editMessage = document.createElement('div');
        editMessage.className = 'edit-mode-message';
        editMessage.innerHTML = `
        <span class="material-icons-sharp">edit</span>
        <span>Modo de Edição Ativado</span>
    `;
        form.insertBefore(editMessage, form.firstChild);

        // Remover mensagem após alguns segundos
        setTimeout(() => {
            editMessage.classList.add('fade-out');
            setTimeout(() => {
                editMessage.remove();
            }, 500);
        }, 3000);
    }

    // Adicionar estilos para o modo de edição
    const editModeStyles = document.createElement('style');
    editModeStyles.textContent = `
    .salao-modal-form.editing-mode {
        position: relative;
    }

    .salao-modal-form.editing-mode::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(var(--color-primary-rgb), 0.05) 0%, rgba(var(--color-primary-rgb), 0.1) 100%);
        border-radius: 8px;
        z-index: -1;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { opacity: 0.5; }
        50% { opacity: 0.8; }
        100% { opacity: 0.5; }
    }

    .field-activated {
        animation: fieldActivate 0.5s ease-out;
    }

    @keyframes fieldActivate {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }

    .field-highlight {
        animation: fieldHighlight 1s ease-out;
    }

    @keyframes fieldHighlight {
        0% { background-color: transparent; }
        50% { background-color: rgba(var(--color-primary-rgb), 0.1); }
        100% { background-color: transparent; }
    }

    .section-activated {
        animation: sectionActivate 0.5s ease-out;
    }

    @keyframes sectionActivate {
        0% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
        100% { transform: translateY(0); }
    }

    .btn-appear {
        animation: btnAppear 0.5s ease-out;
    }

    @keyframes btnAppear {
        0% { opacity: 0; transform: translateY(10px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .edit-mode-message {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: var(--color-primary);
        color: white;
        padding: 10px 20px;
        border-radius: 30px;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(var(--color-primary-rgb), 0.3);
        z-index: 1000;
        animation: messageAppear 0.5s ease-out;
    }

    .edit-mode-message.fade-out {
        animation: messageFadeOut 0.5s ease-out forwards;
    }

    @keyframes messageAppear {
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes messageFadeOut {
        0% { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(-20px); }
    }

    .salao-modal-form-section {
        transition: all 0.3s ease;
    }

    .salao-modal-form-section:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .form-group {
        transition: all 0.3s ease;
    }

    .form-group:hover {
        transform: translateX(5px);
    }

    input:focus, textarea:focus, select:focus {
        box-shadow: 0 0 0 3px rgba(var(--color-primary-rgb), 0.2);
        border-color: var(--color-primary);
    }
`;
    document.head.appendChild(editModeStyles);

    // Atualizar a função initViewMap para suportar modo de edição
    function initViewMap(lat, lng, editable = false) {
        if (viewMap) {
            viewMap.remove();
        }

        viewMap = L.map('view-map').setView([lat, lng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(viewMap);

        if (viewMarker) {
            viewMarker.remove();
        }

        viewMarker = L.marker([lat, lng], {
            draggable: editable
        }).addTo(viewMap);

        if (editable) {
            // Adicionar eventos para modo de edição
            viewMap.on('click', function(e) {
                const {
                    lat,
                    lng
                } = e.latlng;
                viewMarker.setLatLng(e.latlng);
                updateCoordinates('view', lat, lng);
            });

            viewMarker.on('dragend', function(e) {
                const {
                    lat,
                    lng
                } = e.target.getLatLng();
                updateCoordinates('view', lat, lng);
            });
        }

        viewMap.whenReady(() => {
            viewMap.invalidateSize();
        });
    }

    // Função para atualizar coordenadas
    function updateCoordinates(prefix, lat, lng) {
        console.log(`Atualizando coordenadas para ${prefix}: ${lat}, ${lng}`);
        const latInput = document.getElementById(`${prefix}-latitude`);
        const lngInput = document.getElementById(`${prefix}-longitude`);
        const latDisplay = document.getElementById(`${prefix}-lat-display`);
        const lngDisplay = document.getElementById(`${prefix}-lng-display`);

        if (latInput) latInput.value = lat;
        if (lngInput) lngInput.value = lng;
        if (latDisplay) latDisplay.textContent = lat.toFixed(6);
        if (lngDisplay) lngDisplay.textContent = lng.toFixed(6);
    }

    // Função para atualizar os horários de funcionamento
    function atualizarHorariosFuncionamento(horarios) {
        // Primeiro, desmarcar todos os checkboxes e desabilitar os inputs
        const dias = ['domingo', 'segunda', 'terca', 'quarta', 'quinta', 'sexta', 'sabado'];
        dias.forEach(dia => {
            const checkbox = document.querySelector(`input[data-dia="${dia}"]`);
            const abreInput = document.querySelector(`input[name="horario_funcionamento[${dia}][abre]"]`);
            const fechaInput = document.querySelector(`input[name="horario_funcionamento[${dia}][fecha]"]`);

            if (checkbox) {
                checkbox.checked = false;
            }
            if (abreInput) {
                abreInput.value = '';
                abreInput.disabled = true;
            }
            if (fechaInput) {
                fechaInput.value = '';
                fechaInput.disabled = true;
            }
        });

        // Agora, atualizar com os horários recebidos
        horarios.forEach(horario => {
            const dia = horario.dia;
            if (!dia) return;

            const checkbox = document.querySelector(`input[data-dia="${dia}"]`);
            const abreInput = document.querySelector(`input[name="horario_funcionamento[${dia}][abre]"]`);
            const fechaInput = document.querySelector(`input[name="horario_funcionamento[${dia}][fecha]"]`);

            if (checkbox && abreInput && fechaInput) {
                checkbox.checked = true;
                abreInput.disabled = false;
                fechaInput.disabled = false;
                abreInput.value = horario.abertura ? horario.abertura.substring(0, 5) : '';
                fechaInput.value = horario.fechamento ? horario.fechamento.substring(0, 5) : '';
            }
        });
    }

    // Função para atualizar as comodidades
    function atualizarComodidades(comodidades) {
        console.log('Atualizando comodidades com:', comodidades);

        // Primeiro, desmarcar todas as comodidades
        const checkboxes = document.querySelectorAll('#view-comodidades-container input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
            const item = checkbox.closest('.salao-modal-comodidade-item');
            if (item) {
                item.classList.remove('selected');
                const existingBadge = item.querySelector('.comodidade-badge');
                if (existingBadge) {
                    existingBadge.remove();
                }
            }
        });

        // Contar comodidades selecionadas e total
        let comodidadesSelecionadas = 0;
        let totalComodidades = 0;

        // Percorrer cada categoria
        comodidades.forEach(categoria => {
            if (categoria.items && Array.isArray(categoria.items)) {
                categoria.items.forEach(item => {
                    totalComodidades++;
                    if (item.selected) {
                        comodidadesSelecionadas++;
                        const checkbox = document.querySelector(`input[name="comodidades[]"][value="${item.slug}"]`);
                        if (checkbox) {
                            checkbox.checked = true;
                            const itemElement = checkbox.closest('.salao-modal-comodidade-item');
                            if (itemElement) {
                                itemElement.classList.add('selected');
                                const badgeHtml = `
                                <div class="comodidade-badge">
                                    <span class="material-icons-sharp">check</span>
                                </div>
                            `;
                                itemElement.insertAdjacentHTML('beforeend', badgeHtml);
                            }
                        }
                    }
                });
            }
        });

        // Atualizar o indicador de comodidades
        const comodidadesSelecionadasEl = document.getElementById('comodidades-selecionadas');
        const comodidadesTotalEl = document.getElementById('comodidades-total');

        if (comodidadesSelecionadasEl && comodidadesTotalEl) {
            comodidadesSelecionadasEl.textContent = comodidadesSelecionadas;
            comodidadesTotalEl.textContent = totalComodidades;
        }

        // Atualizar lista de comodidades selecionadas
        const comodidadesContainer = document.querySelector('#view-comodidades-container');
        if (comodidadesContainer) {
            const selectedComodidades = [];
            comodidades.forEach(categoria => {
                if (categoria.items && Array.isArray(categoria.items)) {
                    categoria.items.forEach(item => {
                        if (item.selected) {
                            selectedComodidades.push({
                                nome: item.nome,
                                icone: item.icone,
                                categoria: categoria.nome
                            });
                        }
                    });
                }
            });

            const selectedComodidadesHtml = `
            <div class="selected-comodidades-list">
                <h4>Comodidades Disponíveis</h4>
                <div class="selected-comodidades-grid">
                    ${selectedComodidades.map(comodidade => `
                        <div class="selected-comodidade-item">
                            <span class="material-icons-sharp">${comodidade.icone}</span>
                            <div class="comodidade-info">
                                <span class="comodidade-nome">${comodidade.nome}</span>
                                <span class="comodidade-categoria">${comodidade.categoria}</span>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;

            const header = comodidadesContainer.querySelector('h3');
            if (header) {
                header.insertAdjacentHTML('afterend', selectedComodidadesHtml);
            }
        }
    }

    // Adicionar estilos para as etiquetas
    const comodidadeStyles = document.createElement('style');
    comodidadeStyles.textContent = `
    .salao-modal-comodidade-item {
        position: relative;
        overflow: hidden;
    }

    .comodidade-badge {
        position: absolute;
        top: 50%;
        right: 8px;
        transform: translateY(-50%);
        background-color: var(--color-success);
        color: white;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        z-index: 1;
        transition: all 0.3s ease;
    }

    .comodidade-badge:hover {
        transform: translateY(-50%) scale(1.1);
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    .comodidade-badge .material-icons-sharp {
        font-size: 0.6rem;
        line-height: 1;
    }

    .salao-modal-comodidade-item.selected {
        background-color: var(--color-success-light);
        border-color: var(--color-success);
    }

    .salao-modal-comodidade-item.selected .salao-modal-comodidade-content {
        color: var(--color-success);
    }

    .salao-modal-comodidade-item.selected .material-icons-sharp {
        color: var(--color-success);
    }
`;
    document.head.appendChild(comodidadeStyles);

    // Função para inicializar o mapa no modal de adicionar
    function initAddMap() {
        if (addMap) {
            addMap.remove();
        }

        // Inicializar o mapa com a localização da Beira
        addMap = L.map('salao-modal-add-map').setView([-19.8333, 34.8500], 13);

        // Adicionar camada do OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(addMap);

        // Adicionar marcador inicial
        if (addMarker) {
            addMarker.remove();
        }
        addMarker = L.marker([-19.8333, 34.8500], {
            draggable: true
        }).addTo(addMap);

        // Atualizar coordenadas quando o marcador for arrastado
        addMarker.on('dragend', function(e) {
            const {
                lat,
                lng
            } = e.target.getLatLng();
            updateAddModalFields(lat, lng);
        });

        // Atualizar coordenadas quando clicar no mapa
        addMap.on('click', function(e) {
            const {
                lat,
                lng
            } = e.latlng;
            addMarker.setLatLng(e.latlng);
            updateAddModalFields(lat, lng);
        });

        // Atualizar após o mapa ser carregado
        addMap.whenReady(() => {
            addMap.invalidateSize();
        });
    }

    // Função para atualizar as coordenadas nos campos
    function updateCoordinates(prefix, lat, lng) {
        const latInput = document.getElementById(`${prefix}-latitude`);
        const lngInput = document.getElementById(`${prefix}-longitude`);
        const latDisplay = document.getElementById(`${prefix}-lat-display`);
        const lngDisplay = document.getElementById(`${prefix}-lng-display`);

        if (latInput) latInput.value = lat;
        if (lngInput) lngInput.value = lng;
        if (latDisplay) latDisplay.textContent = lat.toFixed(6);
        if (lngDisplay) lngDisplay.textContent = lng.toFixed(6);
    }

    // Função para obter a localização atual do usuário
    function getCurrentLocation(prefix) {
        const button = document.querySelector(`.btn-location[onclick="getCurrentLocation('${prefix}')"]`);
        const icon = button.querySelector('.material-icons-sharp');

        // Adicionar classe de loading
        icon.classList.add('spinning');
        button.disabled = true;

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    // Atualizar o mapa e marcador
                    if (prefix === 'add') {
                        if (addMap) {
                            addMap.setView([lat, lng], 15);
                            if (addMarker) {
                                addMarker.setLatLng([lat, lng]);
                            }
                        }
                    } else if (prefix === 'view') {
                        if (viewMap) {
                            viewMap.setView([lat, lng], 15);
                            if (viewMarker) {
                                viewMarker.setLatLng([lat, lng]);
                            }
                        }
                    }

                    // Atualizar as coordenadas nos campos
                    updateCoordinates(prefix, lat, lng);

                    // Remover classe de loading
                    icon.classList.remove('spinning');
                    button.disabled = false;
                },
                function(error) {
                    console.error('Erro ao obter localização:', error);
                    showNotification('Erro ao obter sua localização. Por favor, tente novamente.', 'error');

                    // Remover classe de loading
                    icon.classList.remove('spinning');
                    button.disabled = false;
                }, {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        } else {
            showNotification('Seu navegador não suporta geolocalização.', 'error');
            icon.classList.remove('spinning');
            button.disabled = false;
        }
    }

    // Função para atualizar os campos do modal de adicionar
    function updateAddModalFields(lat, lng) {
        // Atualizar campos de latitude e longitude
        document.getElementById('salao-modal-add-latitude').value = lat;
        document.getElementById('salao-modal-add-longitude').value = lng;
        document.getElementById('salao-modal-add-lat-display').textContent = lat.toFixed(6);
        document.getElementById('salao-modal-add-lng-display').textContent = lng.toFixed(6);

        // Buscar endereço e cidade
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`)
            .then(response => response.json())
            .then(data => {
                if (data && data.address) {
                    console.log('Dados do endereço:', data.address); // Debug

                    // Construir endereço completo
                    let endereco = '';
                    if (data.address.road) endereco += data.address.road;
                    if (data.address.house_number) endereco += `, ${data.address.house_number}`;

                    // Atualizar campos
                    document.getElementById('salao-modal-add-endereco').value = endereco.trim();

                    // Atualizar campo bairro - priorizar neighbourhood, depois suburb
                    const bairro = data.address.neighbourhood || data.address.suburb || '';
                    document.getElementById('salao-modal-add-bairro').value = bairro;

                    // Atualizar campo cidade
                    const cidade = data.address.city || data.address.municipality || data.address.town || data.address.village || '';
                    document.getElementById('salao-modal-add-cidade').value = cidade;
                }
            })
            .catch(error => {
                console.error('Erro ao buscar endereço:', error);
            });
    }

    // Função para atualizar as coordenadas nos campos
    function updateCoordinates(prefix, lat, lng) {
        if (prefix === 'add') {
            updateAddModalFields(lat, lng);
        } else {
            // Atualizar campos de latitude e longitude
            const latInput = document.getElementById(`${prefix}-latitude`);
            const lngInput = document.getElementById(`${prefix}-longitude`);
            const latDisplay = document.getElementById(`${prefix}-lat-display`);
            const lngDisplay = document.getElementById(`${prefix}-lng-display`);

            if (latInput) latInput.value = lat;
            if (lngInput) lngInput.value = lng;
            if (latDisplay) latDisplay.textContent = lat.toFixed(6);
            if (lngDisplay) lngDisplay.textContent = lng.toFixed(6);
        }
    }

    // Função para buscar localização
    function searchLocation(prefix) {
        const searchInput = document.getElementById(`${prefix}-location-search`);
        const searchResults = document.getElementById(`${prefix}-search-results`);

        if (!searchInput || !searchResults) {
            console.error('Elementos não encontrados:', {
                searchInput,
                searchResults
            });
            return;
        }

        const query = searchInput.value.trim();
        if (query.length < 3) {
            searchResults.innerHTML = '';
            return;
        }

        // Mostrar loading
        searchResults.innerHTML = '<div class="search-loading">Buscando...</div>';
        searchResults.style.display = 'block';

        // Buscar usando Nominatim
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=mz&limit=5&addressdetails=1`)
            .then(response => response.json())
            .then(data => {
                console.log('Resultados da busca:', data); // Debug
                searchResults.innerHTML = '';

                if (data && data.length > 0) {
                    data.forEach(result => {
                        const div = document.createElement('div');
                        div.className = 'search-result-item';

                        // Construir nome do local
                        let displayName = result.display_name;
                        if (result.address) {
                            displayName = [
                                result.address.road,
                                result.address.house_number,
                                result.address.suburb,
                                result.address.neighbourhood,
                                result.address.city,
                                result.address.municipality
                            ].filter(Boolean).join(', ');
                        }

                        div.innerHTML = `
                            <div class="d-flex">
                                <span class="material-icons-sharp">location_on</span>
                                <div>
                                    <div class="fw-bold">${displayName.split(',')[0]}</div>
                                    <small>${displayName}</small>
                                </div>
                            </div>
                        `;

                        // Adicionar evento de clique usando mousedown em vez de click
                        div.addEventListener('mousedown', function(e) {
                            e.preventDefault(); // Prevenir comportamento padrão
                            const lat = parseFloat(result.lat);
                            const lng = parseFloat(result.lon);

                            // Atualizar mapa e marcador
                            if (prefix === 'salao-modal-add') {
                                if (addMap) {
                                    addMap.setView([lat, lng], 15);
                                    if (addMarker) {
                                        addMarker.setLatLng([lat, lng]);
                                    }
                                }
                            } else if (prefix === 'view') {
                                if (viewMap) {
                                    viewMap.setView([lat, lng], 15);
                                    if (viewMarker) {
                                        viewMarker.setLatLng([lat, lng]);
                                    }
                                }
                            }

                            // Atualizar coordenadas e endereço
                            updateAddModalFields(lat, lng);

                            // Limpar busca
                            searchInput.value = '';
                            searchResults.innerHTML = '';
                            searchResults.style.display = 'none';
                        });

                        searchResults.appendChild(div);
                    });
                } else {
                    searchResults.innerHTML = '<div class="search-no-results">Nenhum resultado encontrado</div>';
                }
            })
            .catch(error => {
                console.error('Erro na busca:', error);
                searchResults.innerHTML = '<div class="search-error">Erro ao buscar localização</div>';
            });
    }

    // Função para limpar a busca
    function clearSearch(prefix) {
        const searchInput = document.getElementById(`${prefix}-location-search`);
        const searchResults = document.getElementById(`${prefix}-search-results`);

        if (searchInput) searchInput.value = '';
        if (searchResults) {
            searchResults.innerHTML = '';
            searchResults.style.display = 'none';
        }
    }

    // Adicionar evento de busca ao input
    document.addEventListener('DOMContentLoaded', function() {
        const searchInputs = document.querySelectorAll('[id$="-location-search"]');
        searchInputs.forEach(input => {
            // Adicionar evento de input para busca automática
            input.addEventListener('input', function() {
                // Usar o ID completo como prefixo
                const prefix = 'salao-modal-add';
                // Adicionar um pequeno delay para evitar muitas requisições
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(() => {
                    searchLocation(prefix);
                }, 300);
            });

            // Mostrar resultados quando o input recebe foco
            input.addEventListener('focus', function() {
                const prefix = 'salao-modal-add';
                const searchResults = document.getElementById(`${prefix}-search-results`);
                if (searchResults && this.value.trim().length >= 3) {
                    searchResults.style.display = 'block';
                }
            });

            // Esconder resultados quando o input perde foco
            input.addEventListener('blur', function() {
                const prefix = 'salao-modal-add';
                const searchResults = document.getElementById(`${prefix}-search-results`);
                if (searchResults) {
                    setTimeout(() => {
                        searchResults.style.display = 'none';
                    }, 200);
                }
            });
        });
    });

    // Inicializa o Cleave para o campo de telefone no modal
    document.addEventListener('DOMContentLoaded', function() {
        const telefoneInput = document.getElementById('salao-modal-add-telefone');
        if (telefoneInput) {
            new Cleave(telefoneInput, {
                numericOnly: true,
                prefix: '+258',
                blocks: [4, 2, 3, 4],
                delimiter: ' ',
                onValueChanged: function(e) {
                    const number = e.target.value.replace(/[^0-9]/g, '');
                    if (number.length > 12) { // 258 + 9 dígitos
                        e.target.value = e.target.value.slice(0, -1);
                    }
                }
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const telefone = document.getElementById('salao-modal-add-telefone');

        // Formata o número enquanto digita
        telefone.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (!value.startsWith('258')) {
                    value = '258' + value;
                }
                if (value.length > 12) {
                    value = value.slice(0, 12);
                }
                e.target.value = '+' + value.slice(0, 3) + ' ' + value.slice(3, 5) + ' ' + value.slice(5, 8) + ' ' + value.slice(8);
            }
        });

        // Validação quando o campo perde o foco
        telefone.addEventListener('blur', function() {
            const value = this.value.replace(/\D/g, '');
            if (value.length < 12) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        // Validação quando cola texto
        telefone.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = e.clipboardData.getData('text');
            const numbers = pastedData.replace(/\D/g, '');
            if (numbers.length > 0) {
                let value = numbers;
                if (!value.startsWith('258')) {
                    value = '258' + value;
                }
                if (value.length > 12) {
                    value = value.slice(0, 12);
                }
                this.value = '+' + value.slice(0, 3) + ' ' + value.slice(3, 5) + ' ' + value.slice(5, 8) + ' ' + value.slice(8);
            }
        });
    });

    function handleSalonResponse(response) {
        if (response.ok) {
            return response.json().then(data => {
                window.mostrarAlerta(data.message, 'Sucesso');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            });
        } else {
            return response.json().then(data => {
                window.mostrarAlerta(data.message, 'Erro');
            });
        }
    }

    // Inicialização dos elementos de upload de fotos
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('salao-modal-add-fotos');
        const previewContainer = document.getElementById('salao-modal-add-preview-container');
        const uploadArea = document.getElementById('salao-modal-add-upload-area');

        if (fileInput) {
            fileInput.addEventListener('change', function(event) {
                handleFileSelect(event, previewContainer, uploadArea);
            });
        }

        // Drag and drop
        if (uploadArea) {
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                fileInput.files = e.dataTransfer.files;
                handleFileSelect({
                    target: fileInput
                }, previewContainer, uploadArea);
            });
        }
    });

    // Função para manipular a seleção de arquivos
    function handleFileSelect(event, previewContainer, uploadArea) {
        console.log('handleFileSelect chamado');
        const files = event.target.files;
        console.log('Arquivos selecionados:', files);

        // Limpar previews apenas se não estiver editando
        if (!window.currentSalaoId) {
            previewContainer.innerHTML = '';
        }

        Array.from(files).forEach((file, index) => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                console.log('Arquivo carregado:', file.name);
                const previewItem = document.createElement('div');
                previewItem.className = 'salao-modal-preview-item';
                previewItem.dataset.index = `new_${index}`;

                previewItem.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <div class="salao-modal-preview-actions">
                        <button type="button" class="btn-destaque" onclick="marcarDestaque(this)" title="Marcar como destaque">
                            <span class="material-icons-sharp">star_outline</span>
                        </button>
                        <button type="button" class="btn-remover-foto" onclick="removerFoto(this)" title="Remover foto">
                            <span class="material-icons-sharp">close</span>
                        </button>
                    </div>
                `;

                previewContainer.appendChild(previewItem);
                
                // Adiciona a foto ao array de fotos selecionadas
                if (!window.fotosSelecionadas) {
                    window.fotosSelecionadas = [];
                }
                window.fotosSelecionadas.push({
                    file: file,
                    index: `new_${index}`
                });
            };
            reader.readAsDataURL(file);
        });

        // Adiciona a classe has-files se houver arquivos
        if (files.length > 0) {
            uploadArea.classList.add('has-files');
        }
    }

    // Função para marcar foto como destaque
    function marcarDestaque(button) {
        const allButtons = document.querySelectorAll('.btn-destaque');
        const allPreviewItems = document.querySelectorAll('.salao-modal-preview-item');
        
        // Remove destaque de todas as fotos
        allButtons.forEach(btn => {
            btn.classList.remove('active');
            btn.querySelector('.material-icons-sharp').textContent = 'star_outline';
        });
        allPreviewItems.forEach(item => {
            item.classList.remove('destaque');
            const badge = item.querySelector('.salao-modal-destaque-badge');
            if (badge) badge.remove();
        });

        // Adiciona destaque à foto selecionada
        const previewItem = button.closest('.salao-modal-preview-item');
        button.classList.add('active');
        button.querySelector('.material-icons-sharp').textContent = 'star';
        previewItem.classList.add('destaque');

        // Adiciona badge de destaque
        const badge = document.createElement('div');
        badge.className = 'salao-modal-destaque-badge';
        badge.innerHTML = `
            <span class="material-icons-sharp">star</span>
            Foto Principal
        `;
        previewItem.appendChild(badge);

        // Atualiza o input hidden
        document.getElementById('salao-modal-add-imagem_destaque').value = previewItem.dataset.index;
    }

    // Função para remover foto
    function removerFoto(button) {
        const previewItem = button.closest('.salao-modal-preview-item');
        const index = previewItem.dataset.index;
        const previewContainer = previewItem.parentElement;
        const uploadArea = document.getElementById('salao-modal-add-upload-area');

        // Se era a foto destaque, limpar o campo
        const destaqueInput = document.getElementById('salao-modal-add-imagem_destaque');
        if (destaqueInput && destaqueInput.value === index) {
            destaqueInput.value = '';
        }

        // Remove a foto do array de fotos selecionadas
        if (window.fotosSelecionadas) {
            const fotoIndex = window.fotosSelecionadas.findIndex(foto => foto.index === index);
            if (fotoIndex !== -1) {
                window.fotosSelecionadas.splice(fotoIndex, 1);
            }
        }

        // Remove o elemento do DOM
        previewItem.remove();

        // Se não houver mais fotos, remove a classe has-files
        if (previewContainer.children.length === 0) {
            uploadArea.classList.remove('has-files');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Inicialização do mapa
        let map = null;
        let marker = null;
        const defaultLocation = [-19.8172001, 34.8953896]; // Coordenadas padrão para Beira

        function initMap(modalId) {
            const mapContainer = document.getElementById(`salao-modal-${modalId}-map`);
            if (!mapContainer) return;

            // Inicializa o mapa
            map = L.map(mapContainer).setView(defaultLocation, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Adiciona o marcador inicial
            marker = L.marker(defaultLocation, {
                draggable: true
            }).addTo(map);

            // Atualiza as coordenadas quando o marcador é movido
            marker.on('dragend', function(e) {
                updateCoordinates(modalId, e.target.getLatLng());
            });

            // Permite clicar no mapa para mover o marcador
            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                updateCoordinates(modalId, e.latlng);
            });

            return map;
        }

        // Função para atualizar coordenadas
        function updateCoordinates(modalId, latlng) {
            document.getElementById(`salao-modal-${modalId}-latitude`).value = latlng.lat;
            document.getElementById(`salao-modal-${modalId}-longitude`).value = latlng.lng;
            document.getElementById(`salao-modal-${modalId}-lat-display`).textContent = latlng.lat.toFixed(6);
            document.getElementById(`salao-modal-${modalId}-lng-display`).textContent = latlng.lng.toFixed(6);
        }

        // Função para buscar localização
        async function searchLocation(query, modalId) {
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`);
                const data = await response.json();
                console.log('Resultados da busca:', data);

                const resultsContainer = document.getElementById(`salao-modal-${modalId}-search-results`);
                resultsContainer.innerHTML = '';

                if (data && data.length > 0) {
                    data.forEach(result => {
                        const resultItem = document.createElement('div');
                        resultItem.className = 'search-result-item';
                        resultItem.textContent = result.display_name;
                        resultItem.addEventListener('click', () => {
                            // Atualiza o mapa
                            const lat = parseFloat(result.lat);
                            const lon = parseFloat(result.lon);
                            map.setView([lat, lon], 15);
                            marker.setLatLng([lat, lon]);
                            updateCoordinates(modalId, {
                                lat,
                                lng: lon
                            });

                            // Preenche os campos do formulário
                            if (result.address) {
                                document.getElementById(`salao-modal-${modalId}-bairro`).value =
                                    result.address.neighbourhood || result.address.suburb || '';
                                document.getElementById(`salao-modal-${modalId}-cidade`).value =
                                    result.address.city || result.address.town || '';
                                document.getElementById(`salao-modal-${modalId}-endereco`).value =
                                    result.display_name.split(',')[0];
                            }

                            // Limpa os resultados
                            resultsContainer.innerHTML = '';
                        });
                        resultsContainer.appendChild(resultItem);
                    });
                }
            } catch (error) {
                console.error('Erro na busca:', error);
            }
        }

        // Inicializa o mapa quando o modal é aberto
        const salaoModalAdd = document.getElementById('salao-modal-add');
        if (salaoModalAdd) {
            salaoModalAdd.addEventListener('show', function() {
                setTimeout(() => {
                    if (!map) {
                        map = initMap('add');
                    }
                    map.invalidateSize();
                }, 100);
            });
        }

        // Configura o campo de busca
        const searchInput = document.getElementById('salao-modal-add-location-search');
        if (searchInput) {
            let timeoutId;
            searchInput.addEventListener('input', function() {
                clearTimeout(timeoutId);
                const query = this.value.trim();
                if (query.length > 2) {
                    timeoutId = setTimeout(() => searchLocation(query, 'add'), 500);
                }
            });
        }

        // Função para usar localização atual
        window.getCurrentLocation = function(modalId) {
            if (!navigator.geolocation) {
                alert('Geolocalização não é suportada pelo seu navegador');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    map.setView([lat, lng], 15);
                    marker.setLatLng([lat, lng]);
                    updateCoordinates(modalId, {
                        lat,
                        lng
                    });

                    // Busca o endereço usando as coordenadas
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.address) {
                                document.getElementById(`salao-modal-${modalId}-bairro`).value =
                                    data.address.neighbourhood || data.address.suburb || '';
                                document.getElementById(`salao-modal-${modalId}-cidade`).value =
                                    data.address.city || data.address.town || '';
                                document.getElementById(`salao-modal-${modalId}-endereco`).value =
                                    data.display_name.split(',')[0];
                            }
                        })
                        .catch(error => console.error('Erro ao buscar endereço:', error));
                },
                function(error) {
                    console.error('Erro ao obter localização:', error);
                    alert('Erro ao obter sua localização. Por favor, verifique as permissões do navegador.');
                }
            );
        };

        // Função para limpar a busca
        window.clearSearch = function(modalId) {
            document.getElementById(`salao-modal-${modalId}-location-search`).value = '';
            document.getElementById(`salao-modal-${modalId}-search-results`).innerHTML = '';
        };
    });
</script>

@endsection

{{-- Estilos Específicos para os Modais de Salão desta Página --}}
<style>
    /* Base para os modais com prefixo */
    dialog.salao-admin-modal {
        border: none;
        border-radius: 8px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        padding: 0;
        width: 90%;
        max-width: 800px;
        max-height: 90vh;
        overflow: auto;
        background-color: var(--color-white);
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        margin: 0;
        display: none;
    }

    dialog.salao-admin-modal[open] {
        display: flex;
        flex-direction: column;
    }

    dialog.salao-admin-modal::backdrop {
        background-color: rgba(0, 0, 0, 0.6);
    }

    .salao-modal-content {
        display: flex;
        flex-direction: column;
        height: 100%;
        /* Garante que o conteúdo tente usar a altura do dialog */
        max-height: inherit;
        /* Herda max-height do dialog */
        position: relative;
        /* Para o header fixo funcionar corretamente */
        overflow: auto;
        /* impede scroll externo */
    }

    .salao-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--color-light);
        background-color: var(--color-background);
        /* Cor de fundo suave */
        color: var(--color-dark);
        position: sticky;
        top: 0;
        left: 0;
        right: 0;
        z-index: 10;
        width: 100%;
    }

    .salao-modal-header h2 {
        margin: 0;
        font-size: 1.4rem;
        font-weight: 600;
    }

    .salao-modal-close {
        background: none;
        border: none;
        color: var(--color-dark-variant);
        font-size: 1.8rem;
        /* Tamanho do ícone */
        cursor: pointer;
        padding: 0.25rem;
        line-height: 1;
    }

    .salao-modal-close:hover {
        color: var(--color-primary);
    }

    .salao-modal-body {
        padding: 1.5rem;
        padding-top: 20px;
        /* Espaço para o header fixo */
        overflow-y: auto;
        /* Habilita scroll vertical apenas no corpo */
        flex-grow: 1;
        /* Faz o corpo crescer para preencher o espaço */
        background-color: var(--color-white);
    }

    /* Estilização das seções do formulário */
    .salao-modal-form-section {
        margin-bottom: 2rem;
        padding: 1.5rem;
        border: 1px solid var(--color-light);
        border-radius: 8px;
        background-color: var(--color-background);
        /* Fundo levemente diferente */
    }

    .salao-modal-form-section h3 {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--color-primary);
        margin-bottom: 1rem;
        border-bottom: 2px solid var(--color-primary);
        padding-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .salao-modal-form-section h3 .material-icons-sharp {
        margin-right: 0.5rem;
    }

    .salao-modal-section-description {
        font-size: 0.9rem;
        color: var(--color-info-dark);
        margin-bottom: 1rem;
    }

    /* Grid para campos de formulário */
    .salao-modal-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .salao-modal-form-grid .form-group {
        margin-bottom: 0;
        /* Remover margem inferior padrão do .form-group dentro do grid */
    }

    /* Estilos para grupos de formulário e inputs */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--color-dark-variant);
    }

    .form-control {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1px solid var(--color-light);
        border-radius: 4px;
        font-size: 1rem;
        background-color: var(--color-white);
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--color-primary);
        box-shadow: 0 0 0 2px rgba(var(--color-primary-rgb), 0.2);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }

    .invalid-feedback {
        color: var(--color-danger);
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }

    .is-invalid {
        border-color: var(--color-danger);
    }

    /* Mapa */
    .map-wrapper {
        position: relative;
        border: 1px solid var(--color-light);
        border-radius: 4px;
        padding: 1rem;
        background-color: #fdfdfd;
    }

    #salao-modal-add-map,
    #salao-modal-edit-map {
        height: 300px;
        width: 100%;
        border-radius: 4px;
        margin-bottom: 1rem;
        z-index: 1;
        /* Garante que o mapa fique abaixo da busca */
    }

    .map-search {
        position: absolute;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        width: 80%;
        max-width: 400px;
        z-index: 1;
        /* Sobrepõe o mapa */
        background: var(--color-white);
        border-radius: 4px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
    }

    .search-input-wrapper {
        display: flex;
        align-items: center;
        padding: 0.8rem 1.2rem;
        border: 2px solid var(--color-light);
        background-color: var(--color-white);
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        position: relative;
        margin-bottom: 1rem;
    }

    .search-input-wrapper:focus-within {
        border-color: var(--color-primary);
        box-shadow: 0 4px 12px rgba(var(--color-primary-rgb), 0.15);
    }

    .search-input-wrapper .material-icons-sharp {
        color: var(--color-primary);
        margin-right: 0.8rem;
        font-size: 1.4rem;
        opacity: 0.8;
        transition: opacity 0.3s ease;
    }

    .search-input-wrapper:focus-within .material-icons-sharp {
        opacity: 1;
    }

    #salao-modal-add-location-search,
    #salao-modal-edit-location-search {
        flex-grow: 1;
        border: none;
        outline: none;
        font-size: 1.1rem;
        padding: 0.5rem 0;
        background-color: transparent;
        color: var(--color-dark);
        font-weight: 500;
    }

    #salao-modal-add-location-search::placeholder,
    #salao-modal-edit-location-search::placeholder {
        color: var(--color-info-dark);
        opacity: 0.7;
        font-weight: normal;
    }

    #salao-modal-add-location-search:focus,
    #salao-modal-edit-location-search:focus {
        outline: none;
    }

    .btn-clear-search {
        background: none;
        border: none;
        color: var(--color-dark-variant);
        cursor: pointer;
        padding: 0.5rem;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        border-radius: 50%;
        margin-left: 0.5rem;
    }

    .btn-clear-search:hover {
        color: var(--color-danger);
        background-color: rgba(var(--color-danger-rgb), 0.1);
    }

    .btn-search {
        background: none;
        border: none;
        color: var(--color-primary);
        cursor: pointer;
        padding: 0.5rem;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        border-radius: 50%;
        margin-left: 0.5rem;
    }

    .btn-search:hover {
        background-color: rgba(var(--color-primary-rgb), 0.1);
    }

    .search-results {
        max-height: 250px;
        overflow-y: auto;
        background: var(--color-white);
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-top: 0.5rem;
        border: 1px solid var(--color-light);
        position: relative;
        width: 100%;
        z-index: 1000;
    }

    .search-result-item {
        padding: 1rem 1.2rem;
        cursor: pointer;
        border-bottom: 1px solid var(--color-light);
        transition: all 0.3s ease;
    }

    .search-result-item:last-child {
        border-bottom: none;
    }

    .search-result-item:hover {
        background-color: var(--color-light);
    }

    .search-results .d-flex {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .search-results .material-icons-sharp {
        color: var(--color-primary);
        font-size: 1.2rem;
    }

    .search-results .fw-bold {
        color: var(--color-dark);
        font-size: 1.1rem;
        margin-bottom: 0.2rem;
    }

    .search-results small {
        color: var(--color-info-dark);
        font-size: 0.9rem;
        display: block;
        line-height: 1.4;
    }

    .search-loading {
        padding: 1rem;
        text-align: center;
        color: var(--color-info-dark);
    }

    .search-no-results {
        padding: 1rem;
        text-align: center;
        color: var(--color-info-dark);
    }

    .search-error {
        padding: 1rem;
        text-align: center;
        color: var(--color-danger);
    }

    .search-results .d-flex {
        gap: 0.8rem;
    }

    .search-results .material-icons-sharp {
        color: var(--color-primary);
        font-size: 1.2rem;
    }

    .search-results .fw-bold {
        color: var(--color-dark);
        font-size: 1.1rem;
        margin-bottom: 0.2rem;
    }

    .search-results small {
        color: var(--color-info-dark);
        font-size: 0.9rem;
        display: block;
        line-height: 1.4;
    }

    /* Estilização da scrollbar dos resultados */
    .search-results::-webkit-scrollbar {
        width: 8px;
    }

    .search-results::-webkit-scrollbar-track {
        background: var(--color-light);
        border-radius: 4px;
    }

    .search-results::-webkit-scrollbar-thumb {
        background: var(--color-dark-variant);
        border-radius: 4px;
    }

    .search-results::-webkit-scrollbar-thumb:hover {
        background: var(--color-dark);
    }

    .btn-location {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
        padding: 0.6rem 1rem;
        background-color: var(--color-info-light);
        color: var(--color-info-dark);
        border: 1px solid var(--color-light);
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.9rem;
    }

    .btn-location:hover {
        background-color: var(--color-light);
    }

    .btn-location .material-icons-sharp.spinning {
        animation: spin 1s linear infinite;
    }

    .map-info {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px dashed var(--color-light);
        font-size: 0.9rem;
        color: var(--color-dark-variant);
    }

    .coordinates-display span {
        margin-right: 1rem;
    }

    .coordinates-display strong {
        font-weight: 600;
        color: var(--color-dark);
    }

    .text-muted {
        font-size: 0.85rem;
        color: var(--color-info-dark);
        display: flex;
        align-items: center;
        gap: 0.3rem;
        margin-top: 0.5rem;
    }

    .text-muted .material-icons-sharp {
        font-size: 1rem;
    }

    /* Horário de Funcionamento */
    .salao-modal-horario-funcionamento {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .salao-modal-dia-horario {
        border: 1px solid var(--color-light);
        border-radius: 6px;
        overflow: hidden;
        background-color: var(--color-white);
    }

    .salao-modal-dia-header {
        background-color: var(--color-light);
        padding: 0.8rem 1rem;
    }

    .salao-modal-dia-checkbox {
        display: flex;
        align-items: center;
        cursor: pointer;
        width: 100%;
        margin: 0;
    }

    .salao-modal-dia-toggle {
        margin-right: 0.8rem;
        height: 1.2em;
        width: 1.2em;
    }

    .salao-modal-dia-nome {
        font-weight: 500;
        color: var(--color-dark);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .salao-modal-horarios {
        padding: 1rem;
    }

    .salao-modal-horario-inputs {
        display: flex;
        gap: 1rem;
    }

    .salao-modal-time-input {
        flex: 1;
    }

    .salao-modal-time-input label {
        font-size: 0.85rem;
        color: var(--color-info-dark);
        margin-bottom: 0.3rem;
        display: block;
    }

    .salao-modal-time-input input[type="time"] {
        padding: 0.6rem 0.8rem;
    }

    /* Upload de Fotos */
    .salao-modal-upload-area {
        border: 2px dashed var(--color-dark);
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        background: var(--color-white);
        transition: all 0.3s ease;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 200px;
    }

    .salao-modal-upload-area.has-files {
        border: 2px solid #4a90e2;
        background: rgba(74, 144, 226, 0.05);
    }

    .salao-modal-upload-area:hover {
        border-color: var(--color-primary);
        background: rgba(108, 155, 207, 0.05);
    }

    .salao-modal-upload-area.dragover {
        border-color: var(--color-primary);
        background: rgba(108, 155, 207, 0.1);
    }

    .salao-modal-upload-area .material-icons-sharp {
        font-size: 3rem;
        color: var(--color-primary);
        margin-bottom: 1rem;
    }

    .salao-modal-upload-area p {
        margin-bottom: 1rem;
        color: var(--color-dark);
    }

    .salao-modal-upload-area .btn-upload {
        background: var(--color-primary);
        color: var(--color-white);
        border: none;
        padding: 0.8rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .salao-modal-upload-area .btn-upload:hover {
        background: #4a90e2;
        color: var(--color-white);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(74, 144, 226, 0.3);
    }

    .preview-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .preview-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .preview-item .actions {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        display: flex;
        gap: 0.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .preview-item:hover .actions {
        opacity: 1;
    }

    .preview-item .btn-destaque,
    .preview-item .btn-remover-foto {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .preview-item .btn-destaque:hover,
    .preview-item .btn-destaque.active {
        background: var(--color-primary);
        color: var(--color-white);
    }

    .preview-item .btn-remover-foto:hover {
        background: var(--color-danger);
        color: var(--color-white);
    }

    .preview-item.destaque {
        border: 2px solid var(--color-primary);
    }

    .preview-item.destaque::after {
        content: 'Principal';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: var(--color-primary);
        color: var(--color-white);
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
        text-align: center;
    }

    .salao-modal-preview-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .salao-modal-preview-item {
        position: relative;
        border: 1px solid var(--color-light);
        border-radius: 4px;
        overflow: hidden;
        height: 150px;
        /* Altura fixa para consistência */
    }

    .salao-modal-preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .salao-modal-preview-actions {
        position: absolute;
        top: 5px;
        right: 5px;
        display: flex;
        gap: 5px;
        background-color: rgba(0, 0, 0, 0.5);
        padding: 5px;
        border-radius: 4px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .salao-modal-preview-item:hover .salao-modal-preview-actions {
        opacity: 1;
    }

    .salao-modal-preview-actions button {
        background: var(--color-white);
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--color-dark-variant);
        padding: 0;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .salao-modal-preview-actions button:hover {
        background-color: var(--color-light);
    }

    .salao-modal-preview-actions .btn-destaque:hover,
    .salao-modal-preview-actions .btn-destaque.active {
        background-color: var(--color-primary);
        color: var(--color-white);
    }

    .salao-modal-preview-actions .btn-remover-foto:hover {
        background-color: var(--color-danger);
        color: var(--color-white);
    }

    .salao-modal-preview-actions .material-icons-sharp {
        font-size: 1.2rem;
    }

    .salao-modal-preview-item.destaque {
        border: 3px solid var(--color-primary);
    }

    .salao-modal-destaque-badge {
        position: absolute;
        bottom: 8px;
        left: 8px;
        background-color: var(--color-primary);
        color: var(--color-white);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
        z-index: 5;
    }

    .salao-modal-destaque-badge .material-icons-sharp {
        font-size: 1rem;
        color: var(--color-white);
    }

    /* Comodidades */
    .salao-modal-comodidades-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .salao-modal-comodidade-categoria {
        border: 1px solid var(--color-light);
        border-radius: 6px;
        background-color: var(--color-white);
        padding: 1rem 1.5rem;
    }

    .salao-modal-comodidade-categoria h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--color-dark);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--color-primary-variant);
    }

    .salao-modal-comodidades-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
    }

    .salao-modal-comodidade-item {
        display: flex;
        align-items: center;
        cursor: pointer;
        background-color: var(--color-background);
        padding: 0.8rem 1rem;
        border-radius: 4px;
        border: 1px solid transparent;
        transition: border-color 0.2s ease, background-color 0.2s ease;
        margin: 0;
        /* Reset default label margin */
    }

    .salao-modal-comodidade-item:hover {
        background-color: var(--color-light);
    }

    .salao-modal-comodidade-item input[type="checkbox"] {
        margin-right: 0.8rem;
        height: 1.1em;
        width: 1.1em;
        accent-color: var(--color-primary);
    }

    .salao-modal-comodidade-item input[type="checkbox"]:checked+.salao-modal-comodidade-content {
        font-weight: 500;
    }

    .salao-modal-comodidade-item input[type="checkbox"]:checked~.salao-modal-comodidade-content .material-icons-sharp {
        color: var(--color-primary);
    }

    .salao-modal-comodidade-content {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--color-dark-variant);
    }

    .salao-modal-comodidade-content .material-icons-sharp {
        font-size: 1.3rem;
        color: var(--color-info-dark);
    }

    .salao-modal-comodidade-nome {
        font-size: 0.95rem;
    }

    /* Footer do Modal */
    .salao-modal-footer {
        padding: 1.5rem;
        border-top: 1px solid #e1e5ea;
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        background: white;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .salao-modal-footer .btn {
        padding: 0.8rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
    }

    .salao-modal-footer .btn-primary {
        background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
        color: white;
        box-shadow: 0 2px 4px rgba(76, 175, 80, 0.2);
        text-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
    }

    .salao-modal-footer .btn-primary:hover {
        background: linear-gradient(135deg, #45a049 0%, #4CAF50 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
    }

    .salao-modal-footer .btn-primary:active {
        transform: translateY(0);
        box-shadow: 0 2px 4px rgba(76, 175, 80, 0.2);
    }

    .salao-modal-footer .btn-primary:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.3);
    }

    .salao-modal-footer .btn-secondary {
        background: var(--color-danger);
        color: var(--color-white);
        border: none;
        padding: 0.8rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .salao-modal-footer .btn-secondary:hover {
        background: #e60056;
        color: var(--color-white);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(230, 0, 86, 0.3);
    }

    .salao-modal-footer .material-icons-sharp {
        font-size: 1.2rem;
        transition: transform 0.3s ease;
    }

    .salao-modal-footer .btn:hover .material-icons-sharp {
        transform: scale(1.1);
    }

    @media screen and (max-width: 768px) {
        .salao-modal-footer {
            flex-direction: column;
        }

        .salao-modal-footer .btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Estilos específicos para Modais de Erro e Sucesso */
    .salao-modal-header.error-header {
        background-color: var(--color-danger-light);
        color: var(--color-danger);
    }

    .salao-modal-header.success-header {
        background-color: var(--color-success-light);
        color: var(--color-success);
    }

    .error-content,
    .success-content {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        padding: 1rem 0;
    }

    .icon-status {
        font-size: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-status.danger {
        color: var(--color-danger);
    }

    .icon-status.success {
        color: var(--color-success);
    }

    .error-message h4,
    .success-message h4 {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .error-message h4 {
        color: var(--color-danger);
    }

    .success-message h4 {
        color: var(--color-success);
    }

    .error-message p,
    .success-message p {
        margin: 0;
        color: var(--color-dark-variant);
    }

    /* Estilos específicos para Modal de Visualização */
    .salao-modal-info-section {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--color-light);
    }

    .salao-modal-info-section:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }

    .salao-modal-info-section h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--color-primary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .salao-modal-info-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        margin-bottom: 0.8rem;
        color: var(--color-dark-variant);
    }

    .salao-modal-info-item .material-icons-sharp {
        color: var(--color-info-dark);
        font-size: 1.4rem;
    }

    .salao-modal-info-item span:last-child {
        color: var(--color-dark);
    }

    .salao-modal-horario-view-container {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .salao-modal-horario-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.5rem 0;
        font-size: 0.95rem;
    }

    .salao-modal-horario-item .dia {
        font-weight: 500;
        min-width: 100px;
        /* Alinhamento */
    }

    .salao-modal-horario-item .horario {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        color: var(--color-info-dark);
    }

    .salao-modal-horario-item .horario .material-icons-sharp {
        font-size: 1.1rem;
    }

    .salao-modal-comodidades-view-container {
        display: flex;
        flex-wrap: wrap;
        gap: 0.8rem;
    }

    .salao-modal-comodidade-badge {
        background-color: var(--color-light);
        color: var(--color-dark-variant);
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .salao-modal-comodidade-badge .material-icons-sharp {
        color: var(--color-primary);
        font-size: 1.1rem;
    }

    /* Animação de Spin */
    @keyframes spin {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    /* Estilos para o modal de sucesso com detalhes */
    .salao-modal-success-details .salao-modal-info-section {
        margin-bottom: 1.5rem;
        padding: 1.5rem;
        border: 1px solid var(--color-light);
        border-radius: 8px;
        background-color: var(--color-background);
    }

    .salao-modal-success-details .salao-modal-info-section h3 {
        color: var(--color-primary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .salao-modal-success-details .salao-modal-info-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        margin-bottom: 0.8rem;
        padding: 0.5rem;
        background-color: var(--color-white);
        border-radius: 4px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .salao-modal-success-details .salao-modal-info-item .material-icons-sharp {
        color: var(--color-primary);
    }

    .salao-modal-success-details .salao-modal-info-item span:last-child {
        color: var(--color-dark);
        font-weight: 500;
    }

    /* Estilos para o modal de sucesso com detalhes */
    .salao-modal-success-details .salao-modal-header {
        background: linear-gradient(135deg, var(--color-success) 0%, #1B9C85 100%);
        color: white;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .salao-modal-success-details .success-icon {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .salao-modal-success-details .success-icon .material-icons-sharp {
        font-size: 32px;
        color: white;
    }

    .salao-modal-success-details .salao-modal-header h3 {
        margin: 0;
        font-size: 1.4rem;
        font-weight: 600;
        flex: 1;
    }

    .salao-modal-success-details .success-message {
        text-align: center;
        margin-bottom: 2rem;
        color: var(--color-success);
        font-size: 1.1rem;
    }

    .salao-modal-success-details .salao-modal-info-section {
        background: var(--color-white);
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .salao-modal-success-details .salao-modal-info-section h3 {
        color: var(--color-success);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.2rem;
    }

    .salao-modal-success-details .salao-modal-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .salao-modal-success-details .salao-modal-info-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        background: var(--color-background);
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .salao-modal-success-details .salao-modal-info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .salao-modal-success-details .salao-modal-info-item .material-icons-sharp {
        color: var(--color-success);
        font-size: 24px;
        padding: 8px;
        background: rgba(27, 156, 133, 0.1);
        border-radius: 8px;
    }

    .salao-modal-success-details .info-content {
        flex: 1;
    }

    .salao-modal-success-details .info-content label {
        display: block;
        font-size: 0.9rem;
        color: var(--color-info-dark);
        margin-bottom: 0.3rem;
    }

    .salao-modal-success-details .info-content span {
        display: block;
        font-size: 1rem;
        color: var(--color-dark);
        font-weight: 500;
    }

    .salao-modal-success-details .salao-modal-footer {
        padding: 1.5rem;
        border-top: 1px solid var(--color-light);
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
    }

    .salao-modal-success-details .btn {
        padding: 0.8rem 1.5rem;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .salao-modal-success-details .btn:hover {
        transform: translateY(-2px);
    }

    .salao-modal-success-details .btn-primary {
        background: var(--color-success);
        color: white;
    }

    .salao-modal-success-details .btn-primary:hover {
        background: #1B9C85;
    }

    .salao-modal-success-details .btn-secondary {
        background: var(--color-light);
        color: var(--color-dark);
    }

    .salao-modal-success-details .btn-secondary:hover {
        background: var(--color-info-dark);
        color: white;
    }

    /* Estilos específicos para o modal de visualização */
    .salao-modal-view .salao-modal-info-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        background: var(--color-background);
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .salao-modal-view .salao-modal-info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .salao-modal-view .salao-modal-info-item .material-icons-sharp {
        color: var(--color-primary);
        font-size: 24px;
        padding: 8px;
        background: rgba(108, 155, 207, 0.1);
        border-radius: 8px;
    }

    .salao-modal-view .info-content {
        flex: 1;
    }

    .salao-modal-view .info-content label {
        display: block;
        font-size: 0.9rem;
        color: var(--color-info-dark);
        margin-bottom: 0.3rem;
    }

    .salao-modal-view .info-content span {
        display: block;
        font-size: 1rem;
        color: var(--color-dark);
        font-weight: 500;
    }

    .salao-modal-view .full-width {
        grid-column: 1 / -1;
    }

    .salao-modal-view .map-wrapper {
        margin-top: 1rem;
        border: 1px solid var(--color-light);
        border-radius: 8px;
        overflow: hidden;
    }

    .salao-modal-view #view-map {
        height: 300px;
        width: 100%;
    }

    .salao-modal-view .map-info {
        padding: 1rem;
        background: var(--color-background);
        border-top: 1px solid var(--color-light);
    }

    .salao-modal-view .coordinates-display {
        display: flex;
        gap: 1rem;
        font-size: 0.9rem;
        color: var(--color-info-dark);
    }

    .salao-modal-view .coordinates-display strong {
        color: var(--color-dark);
        font-weight: 600;
    }

    .salao-modal-view .salao-modal-horario-view-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .salao-modal-view .salao-modal-horario-item {
        background: var(--color-background);
        padding: 1rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .salao-modal-view .salao-modal-horario-item .dia {
        font-weight: 500;
        min-width: 100px;
    }

    .salao-modal-view .salao-modal-horario-item .horario {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--color-info-dark);
    }

    .salao-modal-view .salao-modal-preview-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 1rem;
    }

    .salao-modal-view .salao-modal-preview-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        aspect-ratio: 1;
    }

    .salao-modal-view .salao-modal-preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .salao-modal-view .salao-modal-preview-item.destaque::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border: 3px solid var(--color-primary);
        border-radius: 8px;
    }

    .salao-modal-view .salao-modal-comodidades-view-container {
        display: flex;
        flex-wrap: wrap;
        gap: 0.8rem;
    }

    .salao-modal-view .salao-modal-comodidade-badge {
        background: var(--color-background);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        color: var(--color-dark);
    }

    .salao-modal-view .salao-modal-comodidade-badge .material-icons-sharp {
        color: var(--color-primary);
        font-size: 1.1rem;
    }

    /* Estilo para o indicador de comodidades */
    .comodidades-indicator {
        background-color: var(--color-primary);
        color: white;
        padding: 0.2rem 0.5rem;
        border-radius: 12px;
        font-size: 0.8rem;
        margin-left: 0.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 500;
    }

    /* Estilo para comodidades selecionadas */
    .salao-modal-comodidade-item.selected {
        background-color: var(--color-primary-light);
        border-color: var(--color-primary);
    }

    .salao-modal-comodidade-item.selected .salao-modal-comodidade-content {
        color: var(--color-primary);
    }

    .salao-modal-comodidade-item.selected .material-icons-sharp {
        color: var(--color-primary);
    }

    /* Estilos para a lista de comodidades selecionadas */
    .selected-comodidades-list {
        margin-top: 1rem;
        padding: 1rem;
        background-color: var(--color-background);
        border-radius: 8px;
        border: 1px solid var(--color-light);
    }

    .selected-comodidades-list h4 {
        font-size: 1.1rem;
        color: var(--color-primary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .selected-comodidades-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }

    .selected-comodidade-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.8rem;
        background-color: var(--color-white);
        border-radius: 6px;
        border: 1px solid var(--color-light);
        transition: all 0.3s ease;
    }

    .selected-comodidade-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .selected-comodidade-item .material-icons-sharp {
        color: var(--color-primary);
        font-size: 1.4rem;
        padding: 0.5rem;
        background-color: var(--color-primary-light);
        border-radius: 8px;
    }

    .comodidade-info {
        display: flex;
        flex-direction: column;
    }

    .comodidade-nome {
        font-weight: 500;
        color: var(--color-dark);
    }

    .comodidade-categoria {
        font-size: 0.8rem;
        color: var(--color-info-dark);
    }

    /* Estilos para o indicador de comodidades */
    .comodidades-stats {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-left: auto;
        background: var(--color-background);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
    }

    .comodidades-count {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--color-dark);
    }

    .comodidades-count .material-icons-sharp {
        color: var(--color-success);
        font-size: 1.2rem;
    }

    .comodidades-percentage {
        background: var(--color-primary);
        color: white;
        padding: 0.2rem 0.6rem;
        border-radius: 12px;
        font-weight: 500;
        font-size: 0.8rem;
    }

    .comodidades-percentage.high {
        background: var(--color-success);
    }

    .comodidades-percentage.medium {
        background: var(--color-warning);
    }

    .comodidades-percentage.low {
        background: var(--color-danger);
    }

    .salao-modal-form-section h3 {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Estilos para a área de upload */
    .salao-modal-upload-area {
        border: 2px dashed var(--border-color);
        padding: 2rem;
        text-align: center;
        border-radius: 8px;
        cursor: pointer;
        transition: var(--transition);
        background-color: var(--light-gray);
        margin-bottom: 1rem;
    }

    .salao-modal-upload-area:hover,
    .salao-modal-upload-area.dragover {
        border-color: var(--primary-color);
        background-color: var(--card-bg);
    }

    .salao-modal-upload-area.has-files {
        border-style: solid;
        border-color: var(--accent-color);
    }

    .salao-modal-upload-area .material-icons-sharp {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .salao-modal-upload-area p {
        margin-bottom: 1rem;
        color: var(--text-color);
    }

    /* Estilos para o container de preview */
    .salao-modal-preview-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    /* Estilos para os itens de preview */
    .preview-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
        aspect-ratio: 1;
        background-color: var(--card-bg);
    }

    .preview-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px var(--shadow-color);
    }

    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .preview-item .actions {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        display: flex;
        gap: 0.5rem;
    }

    .preview-item button {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
    }

    .preview-item button:hover {
        background: var(--white);
        transform: scale(1.1);
    }

    .preview-item button .material-icons-sharp {
        font-size: 18px;
        color: var(--text-color);
    }

    .preview-item .btn-destaque:hover .material-icons-sharp {
        color: var(--accent-color);
    }

    .preview-item .btn-remover-foto:hover .material-icons-sharp {
        color: var(--secondary-color);
    }

    /* Estilos para foto destacada */
    .preview-item.destaque {
        border: 2px solid var(--accent-color);
    }

    .preview-item.destaque::before {
        content: "Destaque";
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255, 215, 0, 0.9);
        color: var(--text-color);
        padding: 0.25rem;
        text-align: center;
        font-size: 0.8rem;
    }

    .preview-item .btn-destaque.active .material-icons-sharp {
        color: var(--accent-color);
    }

    /* Modo Escuro */
    [data-theme="dark"] .salao-modal-upload-area {
        border-color: var(--border-color);
        background-color: var(--card-bg);
    }

    [data-theme="dark"] .salao-modal-upload-area:hover,
    [data-theme="dark"] .salao-modal-upload-area.dragover {
        border-color: var(--primary-color);
        background-color: var(--dark-gray);
    }

    [data-theme="dark"] .preview-item {
        background-color: var(--card-bg);
    }

    [data-theme="dark"] .preview-item button {
        background: rgba(45, 45, 45, 0.9);
    }

    [data-theme="dark"] .preview-item button:hover {
        background: var(--card-bg);
    }

    /* Map Loading State */
    .map-loading {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .map-loading .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid var(--color-primary);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 1rem;
    }

    .map-loading p {
        color: #666;
        font-size: 0.9rem;
        margin: 0;
    }

    /* Map Error State */
    .map-error {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        background: #fff5f5;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
    }

    .map-error p {
        color: #e53e3e;
        font-size: 1rem;
        margin-bottom: 1rem;
    }

    .map-error button {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        background: var(--color-primary);
        color: white;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .map-error button:hover {
        background: var(--color-primary-dark);
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Map Controls */
    .leaflet-control-zoom {
        border: none !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
    }

    .leaflet-control-zoom a {
        background: white !important;
        color: #333 !important;
        border: none !important;
        width: 36px !important;
        height: 36px !important;
        line-height: 36px !important;
        font-size: 18px !important;
    }

    .leaflet-control-zoom a:first-child {
        border-radius: 8px 8px 0 0 !important;
    }

    .leaflet-control-zoom a:last-child {
        border-radius: 0 0 8px 8px !important;
    }

    .leaflet-control-scale {
        background: white !important;
        padding: 4px 8px !important;
        border-radius: 4px !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
    }

    .leaflet-control-fullscreen {
        border: none !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
    }

    .leaflet-control-fullscreen a {
        background: white !important;
        color: #333 !important;
        border: none !important;
        width: 36px !important;
        height: 36px !important;
        line-height: 36px !important;
        font-size: 18px !important;
        border-radius: 8px !important;
    }

    /* Preview de Imagens */
    .preview-item {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .preview-item button {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        opacity: 0;
    }

    .preview-item:hover button {
        opacity: 1;
    }

    .preview-item button:hover {
        transform: scale(1.1);
        background: white;
    }

    .preview-item .material-icons-sharp {
        font-size: 18px;
        color: #333;
    }

    .preview-item .btn-destaque:hover .material-icons-sharp {
        color: #ffd700;
    }

    .preview-item .btn-remover-foto:hover .material-icons-sharp {
        color: #dc3545;
    }

    /* Foto Destacada */
    .preview-item.destaque {
        border: 2px solid #ffd700;
    }

    .preview-item.destaque::before {
        content: "Destaque";
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255, 215, 0, 0.9);
        color: #333;
        padding: 0.25rem;
        text-align: center;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .preview-item .btn-destaque.active .material-icons-sharp {
        color: #ffd700;
    }

    /* Estado de Carregamento do Mapa */
    .map-loading {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 300px;
        background: #f8f9fa;
        border-radius: 8px;
        padding: 2rem;
    }

    .map-loading .spinner {
        width: 40px;
        height: 40px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid var(--color-primary);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 1rem;
    }

    .map-loading p {
        color: #666;
        font-size: 0.9rem;
        margin: 0;
    }

    /* Estado de Erro do Mapa */
    .map-error {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 300px;
        background: #fff5f5;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
    }

    .map-error p {
        color: #dc3545;
        font-size: 0.95rem;
        margin-bottom: 1rem;
    }

    .map-error button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        border-radius: 6px;
        background: var(--color-primary);
        color: white;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .map-error button:hover {
        background: var(--color-primary-dark, #5a84b3);
        transform: translateY(-1px);
    }

    /* Animação de Rotação */
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Controles do Mapa */
    .leaflet-control-zoom,
    .leaflet-control-fullscreen {
        border: none !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
        border-radius: 8px !important;
        overflow: hidden;
    }

    .leaflet-control-zoom a,
    .leaflet-control-fullscreen a {
        background: white !important;
        color: #333 !important;
        border: none !important;
        width: 36px !important;
        height: 36px !important;
        line-height: 36px !important;
        font-size: 18px !important;
        transition: all 0.2s ease !important;
    }

    .leaflet-control-zoom a:hover,
    .leaflet-control-fullscreen a:hover {
        background: #f8f9fa !important;
        color: var(--color-primary) !important;
    }

    .leaflet-control-scale {
        background: white !important;
        padding: 4px 8px !important;
        border-radius: 6px !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
        font-size: 0.9rem !important;
    }

    /* Modo Escuro */
    [data-theme="dark"] {
        --preview-bg: #2d2d2d;
        --preview-border: #404040;
        --preview-text: #e0e0e0;
    }

    [data-theme="dark"] .preview-item {
        background-color: var(--preview-bg);
        border-color: var(--preview-border);
    }

    [data-theme="dark"] .preview-item button {
        background: rgba(45, 45, 45, 0.9);
    }

    [data-theme="dark"] .preview-item button:hover {
        background: var(--preview-bg);
    }

    [data-theme="dark"] .preview-item .material-icons-sharp {
        color: var(--preview-text);
    }

    [data-theme="dark"] .map-loading,
    [data-theme="dark"] .map-error {
        background: var(--preview-bg);
    }

    [data-theme="dark"] .map-loading p {
        color: var(--preview-text);
    }

    [data-theme="dark"] .leaflet-control-zoom a,
    [data-theme="dark"] .leaflet-control-fullscreen a,
    [data-theme="dark"] .leaflet-control-scale {
        background: var(--preview-bg) !important;
        color: var(--preview-text) !important;
    }

    /* Estilos para a tabela de salões */
    .recent-orders {
        background: var(--color-white);
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        margin-top: 1.5rem;
        overflow-x: auto;
    }

    .recent-orders table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1rem;
        font-size: 0.95rem;
        table-layout: fixed;
    }

    /* Definindo larguras específicas para cada coluna */
    .recent-orders table th,
    .recent-orders table td {
        padding: 1rem;
        text-align: left;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Larguras específicas para cada coluna */
    .recent-orders table th:nth-child(1),
    .recent-orders table td:nth-child(1) {
        width: 25%; /* Nome do Salão */
    }

    .recent-orders table th:nth-child(2),
    .recent-orders table td:nth-child(2) {
        width: 20%; /* Cidade */
    }

    .recent-orders table th:nth-child(3),
    .recent-orders table td:nth-child(3) {
        width: 20%; /* Telefone */
        font-family: monospace; /* Para melhor alinhamento dos números */
        letter-spacing: 0.5px; /* Melhor espaçamento para números */
    }

    .recent-orders table th:nth-child(4),
    .recent-orders table td:nth-child(4) {
        width: 25%; /* Email */
    }

    .recent-orders table th:nth-child(5),
    .recent-orders table td:nth-child(5) {
        width: 10%; /* Ações */
        text-align: center;
    }

    .recent-orders table thead tr {
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
    }

    .recent-orders table th {
        color: var(--color-dark);
        font-weight: 600;
        padding-bottom: 0.8rem;
    }

    .recent-orders table td {
        border-bottom: 1px solid #e9ecef;
        color: var(--color-dark-variant);
        vertical-align: middle;
    }

    .recent-orders table tr:hover {
        background: #f8f9fa;
        transition: all 0.2s ease;
    }

    .recent-orders table td:first-child {
        font-weight: 500;
        color: var(--color-dark);
    }

    /* Tooltip para textos longos */
    .recent-orders table td {
        position: relative;
    }

    .recent-orders table td:hover::after {
        content: attr(data-full-text);
        position: absolute;
        left: 0;
        top: 100%;
        background: var(--color-dark);
        color: white;
        padding: 0.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
        z-index: 1000;
        white-space: normal;
        max-width: 300px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        display: none;
    }

    .recent-orders table td[data-full-text]:hover::after {
        display: block;
    }

    /* Estilos para os botões de ação */
    .salao-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        white-space: nowrap;
    }

    .btn-edit,
    .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-edit {
        background: rgba(108, 155, 207, 0.1);
        color: var(--color-primary);
    }

    .btn-delete {
        background: rgba(255, 0, 96, 0.1);
        color: var(--color-danger);
    }

    .btn-edit:hover {
        background: var(--color-primary);
        color: white;
        transform: translateY(-2px);
    }

    .btn-delete:hover {
        background: var(--color-danger);
        color: white;
        transform: translateY(-2px);
    }

    .btn-edit .material-icons-sharp,
    .btn-delete .material-icons-sharp {
        font-size: 1.1rem;
    }

    /* Responsividade */
    @media screen and (max-width: 768px) {
        .recent-orders {
            padding: 1rem;
        }

        .recent-orders table {
            font-size: 0.9rem;
            min-width: 700px; /* Aumentado para garantir melhor visualização em telas pequenas */
        }

        .recent-orders table th,
        .recent-orders table td {
            padding: 0.75rem;
        }
    }

    /* Dark Mode */
    .dark-mode-variables .recent-orders {
        background: var(--color-white);
    }

    .dark-mode-variables .recent-orders table thead tr {
        background: var(--color-dark);
        border-bottom-color: var(--color-dark-variant);
    }

    .dark-mode-variables .recent-orders table td {
        border-bottom-color: var(--color-dark-variant);
    }

    .dark-mode-variables .recent-orders table tr:hover {
        background: var(--color-dark);
    }

    /* Estilos do Header e Botões de Ação */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding: 1rem 0;
    }

    .page-header h1 {
        color: var(--color-dark);
        font-size: 1.8rem;
        font-weight: 600;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
        align-items: center;
        margin-left: auto;
    }

    .header-actions .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.7rem 1.4rem;
        background: linear-gradient(to right, var(--color-primary), #4a90e2);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(108, 155, 207, 0.2);
    }

    .header-actions .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(108, 155, 207, 0.3);
        background: linear-gradient(to right, #4a90e2, var(--color-primary));
    }

    .header-actions .btn-primary:active {
        transform: translateY(0);
    }

    .header-actions .btn-primary .material-icons-sharp {
        font-size: 1.2rem;
    }

    /* Dark Mode */
    .dark-mode-variables .header-actions .btn-primary {
        background: linear-gradient(to right, var(--color-primary), #2d5a8e);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .dark-mode-variables .header-actions .btn-primary:hover {
        background: linear-gradient(to right, #2d5a8e, var(--color-primary));
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    /* Responsividade */
    @media screen and (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .header-actions {
            width: 100%;
            margin-left: 0;
        }

        .header-actions .btn-primary {
            width: 100%;
            justify-content: center;
        }
    }

    .pagination, .pagination nav, .pagination ul {
        all: unset;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 0.6rem; /* reduzido */
        margin: 1rem 0 0.5rem 0; /* reduzido */
    }

    .pagination li, .pagination li span, .pagination li a {
        all: unset;
        display: inline-block;
        min-width: 70px; /* reduzido */
        text-align: center;
        padding: 0.4rem 1rem; /* reduzido */
        border-radius: 30px;
        background: #f5f7fa;
        color: #2d3a4a;
        font-weight: 500;
        font-size: 0.95rem; /* reduzido */
        text-decoration: none;
        box-shadow: 0 1px 4px rgba(108,155,207,0.05); /* mais leve */
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        border: none;
        margin: 0 0.1rem; /* reduzido */
        cursor: pointer;
    }

    .pagination li.disabled span {
        background: #f5f7fa;
        color: #bdbdbd;
        cursor: not-allowed;
        box-shadow: none;
    }

    .pagination li a:hover {
        background: #4a90e2;
        color: #fff;
        box-shadow: 0 2px 8px rgba(74,144,226,0.10);
    }
</style>
