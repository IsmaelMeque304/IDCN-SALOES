@extends('layouts.app')

@section('title', isset($salao) ? 'Editar Salão' : 'Novo Salão')

@section('content')
<main class="dashboard">
    <!-- Modal de Alerta -->
    <dialog id="salao-modal-error" class="salao-admin-modal">
        <div class="salao-modal-content">
            <div class="salao-modal-header">
                <h2>Erro</h2>
                <button type="button" class="salao-modal-close" onclick="closeModal('salao-modal-error')">
                    <span class="material-icons-sharp">close</span>
                </button>
            </div>
            <div class="salao-modal-body">
                <div class="salao-modal-form-section">
                    <div class="salao-modal-form-grid">
                        <div class="form-group">
                            <p id="salao-modal-error-text" class="text-center"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="salao-modal-footer">
                <button type="button" class="btn btn-pink" onclick="closeModal('salao-modal-error')">OK</button>
            </div>
        </div>
    </dialog>

    <div class="page-header">
        <h1>{{ isset($salao) ? 'Editar Salão' : 'Novo Salão' }}</h1>
        <a href="{{ route('admin.saloes.index') }}" class="btn btn-secondary">
            <span class="material-icons-sharp">arrow_back</span>
            Voltar
        </a>
    </div>

    <div class="modal-content">
        <form id="formSalao" class="formulario-salao" enctype="multipart/form-data">
            @csrf
            @if(isset($salao))
            @method('PUT')
            @endif

            <!-- Seção de Informações Básicas -->
            <div class="form-section">
                <h3>Informações Básicas</h3>
                <div class="form-group">
                    <label for="nome">Nome do Salão</label>
                    <input type="text"
                        id="nome"
                        name="nome"
                        value="{{ old('nome', $salao->nome ?? '') }}"
                        placeholder="Ex: Salão Estrela"
                        class="form-control @error('nome') is-invalid @enderror"
                        required>
                    @error('nome')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição do Salão</label>
                    <textarea id="descricao"
                        name="descricao"
                        rows="3"
                        placeholder="Descreva os serviços e diferenciais do salão"
                        class="form-control @error('descricao') is-invalid @enderror"
                        required>{{ old('descricao', $salao->descricao ?? '') }}</textarea>
                    @error('descricao')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="endereco">Endereço</label>
                    <input type="text"
                        id="endereco"
                        name="endereco"
                        value="{{ old('endereco', $salao->endereco ?? '') }}"
                        placeholder="Ex: Av. Paulista, 1000 - Centro"
                        class="form-control @error('endereco') is-invalid @enderror"
                        required>
                    @error('endereco')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bairro">Bairro</label>
                    <input type="text"
                        id="bairro"
                        name="bairro"
                        value="{{ old('bairro', $salao->bairro ?? '') }}"
                        placeholder="Ex: Centro"
                        class="form-control @error('bairro') is-invalid @enderror"
                        required>
                    @error('bairro')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Seção do Mapa -->
                <div class="form-group">
                    <label>Localização no Mapa</label>
                    <div class="map-wrapper">
                        <div id="map"></div>
                        <div class="map-search">
                            <div class="search-input-wrapper">
                                <span class="material-icons-sharp">search</span>
                                <input type="text"
                                    id="location-search"
                                    placeholder="Buscar bairro ou cidade..."
                                    autocomplete="off">
                                <button type="button" class="btn-clear-search" onclick="clearSearch()">
                                    <span class="material-icons-sharp">close</span>
                                </button>
                            </div>
                            <div id="search-results" class="search-results"></div>
                        </div>
                        <button type="button" class="btn-location" onclick="getCurrentLocation()">
                            <span class="material-icons-sharp">my_location</span>
                            Usar Minha Localização
                        </button>
                        <div class="map-info">
                            <div class="coordinates-display">
                                <span>Latitude: <strong id="lat-display">{{ old('latitude', $salao->latitude ?? '-') }}</strong></span>
                                <span>Longitude: <strong id="lng-display">{{ old('longitude', $salao->longitude ?? '-') }}</strong></span>
                            </div>
                        </div>
                        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', $salao->latitude ?? '') }}" required>
                        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $salao->longitude ?? '') }}" required>
                    </div>
                    <small class="text-muted">
                        <span class="material-icons-sharp">info</span>
                        Clique no mapa para marcar a localização do salão
                    </small>
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="tel"
                        id="telefone"
                        name="telefone"
                        value="{{ old('telefone', $salao->telefone ?? '') }}"
                        placeholder="Ex: +258 82 123 4567"
                        pattern="^(\+258|258)?[8][2-7][0-9]{7}$"
                        title="Digite um número moçambicano válido (ex: +258 82 123 4567)"
                        class="form-control @error('telefone') is-invalid @enderror"
                        required>
                    @error('telefone')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <span class="material-icons-sharp">info</span>
                        Formato: +258 ou 258 seguido de 9 dígitos (ex: +258 82 123 4567)
                    </small>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $salao->email ?? '') }}"
                        placeholder="Ex: contato@salao.com"
                        class="form-control @error('email') is-invalid @enderror"
                        required>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Seção de Fotos -->
                <div class="form-group">
                    <label>Fotos do Salão</label>
                    <div class="upload-area" id="upload-area">
                        <span class="material-icons-sharp">cloud_upload</span>
                        <p>Arraste e solte fotos aqui ou</p>
                        <button type="button" class="btn-upload" onclick="document.getElementById('fotos').click()">
                            Selecionar Fotos
                        </button>
                        <input type="file" id="fotos" name="fotos[]" multiple accept="image/*" style="display: none;">
                    </div>
                    <div class="preview-container" id="preview-container">
                        @if(isset($salao) && $salao->imagens)
                        @foreach($salao->imagens as $index => $foto)
                        <div class="preview-item {{ $foto->destaque ? 'destaque' : '' }}">
                            <img src="{{ asset($foto->imagem_url) }}" alt="Foto do salão">
                            <div class="actions">
                                <button type="button"
                                    class="btn-destaque {{ $foto->destaque ? 'active' : '' }}"
                                    data-index="{{ $foto->id }}"
                                    onclick="marcarDestaque(this)">
                                    <span class="material-icons-sharp">star</span>
                                </button>
                                <button type="button"
                                    class="btn-remover-foto"
                                    data-index="{{ $foto->id }}"
                                    onclick="removerFoto(this)">
                                    <span class="material-icons-sharp">close</span>
                                </button>
                            </div>
                            @if($foto->destaque)
                            <div class="destaque-badge">
                                <span class="material-icons-sharp">star</span>
                                Foto Principal
                            </div>
                            @endif
                        </div>
                        @endforeach
                        @endif
                    </div>
                    <input type="hidden" name="imagem_destaque" id="imagem_destaque" value="{{ old('imagem_destaque', $salao->imagem_destaque ?? '') }}">
                    <input type="hidden" name="fotos_removidas" id="fotos_removidas" value="">
                </div>
            </div>

            <!-- Seção de Comodidades -->
            <div class="comodidades-container">
                @foreach($comodidadesAgrupadas as $categoria => $items)
                <div class="comodidade-categoria">
                    <h4>
                        <span class="material-icons-sharp">
                            @switch($categoria)
                            @case('Infraestrutura') business @break
                            @case('Pagamento') payments @break
                            @case('Serviços') room_service @break
                            @case('Ambiente') style @break
                            @default star
                            @endswitch
                        </span>
                        {{ $categoria }}
                    </h4>

                    <div class="comodidades-grid">
                        @foreach($items as $comodidade)
                        <label class="checkbox-label {{ in_array($comodidade->slug, $salao->comodidades->pluck('slug')->toArray()) ? 'has-comodidade' : 'no-comodidade' }}">
                            <input type="checkbox"
                                name="comodidades[]"
                                value="{{ $comodidade->slug }}"
                                {{ in_array($comodidade->slug, $salao->comodidades->pluck('slug')->toArray()) ? 'checked' : '' }}
                                disabled>
                            <div class="checkbox-content">
                                <span class="material-icons-sharp">{{ $comodidade->icone }}</span>
                                <span class="comodidade-nome">{{ $comodidade->nome }}</span>
                                @if(in_array($comodidade->slug, $salao->comodidades->pluck('slug')->toArray()))
                                    <span class="comodidade-badge">
                                        <span class="material-icons-sharp">check_circle</span>
                                        
                                    </span>
                                @else
                                    <span class="comodidade-badge unavailable">
                                        <span class="material-icons-sharp">remove_circle</span>
                                        
                                    </span>
                                @endif
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

            <div class="form-actions">
                <button type="button" class="btn-secondary" id="cancel-button">
                    <span class="material-icons-sharp">close</span>
                    Cancelar
                </button>
                <button type="submit" class="btn-primary">
                    <span class="material-icons-sharp">check</span>
                    {{ isset($salao) ? 'Atualizar' : 'Salvar' }}
                </button>
            </div>
        </form>
    </div>
</main>
@endsection

@push('styles')
<!-- Preconnect para o CDN do Leaflet -->
<link rel="preconnect" href="https://unpkg.com">
<link rel="preconnect" href="https://tile.openstreetmap.org">
<link rel="dns-prefetch" href="https://tile.openstreetmap.org">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .modal-content {
        background: var(--color-white);
        padding: 1.8rem;
        border-radius: var(--card-border-radius);
        box-shadow: var(--box-shadow);
    }

    .formulario-salao {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-section {
        padding: 1rem;
        border: 1px solid var(--color-light);
        border-radius: var(--border-radius-1);
    }

    .form-section h3 {
        margin-bottom: 1rem;
        color: var(--color-dark);
        font-size: 1.1rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--color-dark-variant);
        font-weight: 500;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid var(--color-light);
        border-radius: var(--border-radius-1);
        background: var(--color-white);
        color: var(--color-dark);
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--color-primary);
        box-shadow: 0 0 0 2px rgba(108, 155, 207, 0.1);
    }

    .form-control.is-invalid {
        border-color: var(--color-danger);
    }

    .invalid-feedback {
        color: var(--color-danger);
        font-size: 0.8rem;
        margin-top: 0.25rem;
    }

    .comodidades-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        padding: 1rem;
        border: 1px solid var(--color-light);
        border-radius: var(--border-radius-1);
        transition: all 0.3s ease;
        background: var(--color-white);
    }

    .checkbox-label.has-comodidade {
        border-color: var(--color-success);
        background: rgba(var(--color-success-rgb), 0.05);
    }

    .checkbox-label.no-comodidade {
        opacity: 0.7;
        background: #f5f5f5;
    }

    .checkbox-content {
        display: flex;
        align-items: center;
        gap: 1rem;
        width: 100%;
    }

    .comodidade-nome {
        flex: 1;
        font-weight: 500;
    }

    .comodidade-badge {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        background: var(--color-success);
        color: white;
    }

    .comodidade-badge.unavailable {
        background: var(--color-dark-variant);
    }

    .comodidade-badge .material-icons-sharp {
        font-size: 1rem;
    }

    .checkbox-label.has-comodidade:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .checkbox-label.no-comodidade:hover {
        border-color: var(--color-dark-variant);
    }

    .upload-area {
        border: 2px dashed var(--color-light);
        border-radius: var(--border-radius-1);
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-area.dragover {
        border-color: var(--color-primary);
        background-color: rgba(108, 155, 207, 0.05);
    }

    .upload-prompt {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .upload-prompt .material-icons-sharp {
        font-size: 2rem;
        color: var(--color-dark-variant);
    }

    .preview-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .preview-item {
        position: relative;
        border-radius: var(--border-radius-1);
        overflow: hidden;
        aspect-ratio: 1;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .preview-item.destaque {
        border: 2px solid var(--color-warning);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.2);
    }

    .destaque-badge {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 0.5rem;
        background: rgba(255, 193, 7, 0.9);
        color: #000;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
        backdrop-filter: blur(4px);
    }

    .destaque-badge .material-icons-sharp {
        font-size: 1rem;
        color: #000;
    }

    .preview-item:hover {
        transform: translateY(-2px);
    }

    .preview-item.destaque:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(255, 193, 7, 0.3);
    }

    .btn-destaque.active {
        background: var(--color-warning);
        color: #000;
    }

    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .btn-remover-foto {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--color-danger);
        font-size: 1rem;
        transition: all 0.3s ease;
        opacity: 0;
    }

    .preview-item:hover .btn-remover-foto {
        opacity: 1;
    }

    .btn-remover-foto:hover {
        background: var(--color-danger);
        color: white;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: var(--border-radius-1);
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .btn-primary {
        background: var(--color-primary);
        color: var(--color-white);
    }

    .btn-secondary {
        background: var(--color-dark-variant);
        color: var(--color-white);
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    .btn .material-icons-sharp {
        font-size: 1.2rem;
    }

    @media screen and (max-width: 768px) {
        .comodidades-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            width: 100%;
        }

        .checkbox-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .comodidade-badge {
            align-self: flex-start;
        }

        .destaque-badge {
            font-size: 0.7rem;
            padding: 0.35rem;
        }
    }

    /* Estilos do Mapa */
    .map-wrapper {
        position: relative;
        margin-bottom: 1rem;
    }

    #map {
        height: 300px;
        width: 100%;
        border-radius: 8px;
        z-index: 1;
    }

    .btn-location {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 400;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: white;
        border: none;
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        font-size: 0.9rem;
        color: var(--color-dark);
        transition: all 0.3s ease;
    }

    .map-search {
        position: absolute;
        bottom: 50px;
        left: 10px;
        z-index: 400;
        width: 220px;
    }

    .search-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        background: white;
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .search-input-wrapper .material-icons-sharp {
        position: absolute;
        left: 10px;
        color: #666;
        font-size: 1.2rem;
    }

    #location-search {
        width: 100%;
        padding: 0.6rem 2.5rem;
        border: none;
        border-radius: 4px;
        font-size: 0.9rem;
        outline: none;
    }

    .search-results {
        position: absolute;
        bottom: 100%;
        left: 0;
        right: 0;
        margin-bottom: 5px;
        background: white;
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        max-height: 200px;
        overflow-y: auto;
        display: none;
    }

    .map-info {
        margin-top: 0.5rem;
        padding: 0.5rem;
        background: #f8f9fa;
        border-radius: 4px;
    }

    .coordinates-display {
        display: flex;
        gap: 1rem;
        font-size: 0.9rem;
    }

    /* Estilos do Modal */
    .salao-admin-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 2000;
        display: none;
    }

    .salao-admin-modal[open] {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .salao-modal-content {
        background: white;
        border-radius: 18px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .salao-modal-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e1e5ea;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .salao-modal-header h2 {
        margin: 0;
        font-size: 1.5rem;
        color: #ff69b4;
    }

    .salao-modal-close {
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
    }

    .salao-modal-body {
        padding: 1.5rem;
    }

    .salao-modal-footer {
        padding: 1.5rem;
        border-top: 1px solid #e1e5ea;
        display: flex;
        justify-content: center;
    }

    .btn-pink {
        background-color: #ff69b4;
        color: white;
        border: none;
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-pink:hover {
        background-color: #ff1493;
    }
</style>
@endpush

@push('scripts')
<!-- Carrega o Leaflet de forma assíncrona -->
<script async defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- Carrega o Cleave.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.6.0/cleave.min.js"></script>
<script>
    let map = null;
    let marker = null;
    let fotosRemovidas = [];
    let destaqueIndex = document.querySelector('.btn-destaque.active')?.dataset.index ?? -1;

    // Inicializa o Cleave para o campo de telefone
    document.addEventListener('DOMContentLoaded', function() {
        const telefoneInput = document.getElementById('telefone');
        if (telefoneInput) {
            new Cleave(telefoneInput, {
                prefix: '+258',
                delimiter: ' ',
                blocks: [4, 2, 3, 4],
                numericOnly: true,
                onValueChanged: function(e) {
                    // Remove o prefixo para contar os dígitos
                    const number = e.target.value.replace(/[^0-9]/g, '');
                    if (number.length > 12) { // 258 + 9 dígitos
                        e.target.value = e.target.value.slice(0, 12);
                    }
                }
            });
        }
    });

    function initMap() {
        if (map) return;

        try {
            const lat = document.getElementById('latitude').value || '-19.8333';
            const lng = document.getElementById('longitude').value || '34.85';
            const initialLat = parseFloat(lat);
            const initialLng = parseFloat(lng);

            map = L.map('map').setView([initialLat, initialLng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }).addTo(map);

            // Adiciona marcador inicial se existir coordenadas
            if (initialLat && initialLng) {
                marker = L.marker([initialLat, initialLng]).addTo(map);
            }

            map.on('click', function(e) {
                updateMapLocation(e.latlng.lat, e.latlng.lng);
            });

            console.log('Mapa inicializado com sucesso');
        } catch (error) {
            console.error('Erro ao inicializar o mapa:', error);
        }
    }

    function updateMapLocation(lat, lng) {
        const latlng = {
            lat,
            lng
        };

        document.getElementById('latitude').value = lat.toFixed(8);
        document.getElementById('longitude').value = lng.toFixed(8);
        document.getElementById('lat-display').textContent = lat.toFixed(8);
        document.getElementById('lng-display').textContent = lng.toFixed(8);

        if (marker) {
            marker.setLatLng(latlng);
        } else {
            marker = L.marker(latlng).addTo(map);
        }

        map.setView(latlng, 16);
    }

    function getCurrentLocation() {
        const locationBtn = document.querySelector('.btn-location');

        if (!navigator.geolocation) {
            alert('Geolocalização não é suportada pelo seu navegador');
            return;
        }

        locationBtn.classList.add('loading');
        locationBtn.innerHTML = '<span class="material-icons-sharp">refresh</span> Localizando...';

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                updateMapLocation(lat, lng);
                locationBtn.classList.remove('loading');
                locationBtn.innerHTML = '<span class="material-icons-sharp">my_location</span> Usar Minha Localização';
            },
            function(error) {
                let message = 'Erro ao obter localização';
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        message = 'Permissão para geolocalização negada';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        message = 'Localização indisponível';
                        break;
                    case error.TIMEOUT:
                        message = 'Tempo esgotado ao obter localização';
                        break;
                }
                alert(message);
                locationBtn.classList.remove('loading');
                locationBtn.innerHTML = '<span class="material-icons-sharp">my_location</span> Usar Minha Localização';
            }
        );
    }

    function marcarDestaque(button) {
        const index = parseInt(button.dataset.index);
        const previewItem = button.closest('.preview-item');
        const oldDestaque = document.querySelector('.preview-item.destaque');

        if (oldDestaque) {
            oldDestaque.classList.remove('destaque');
            oldDestaque.querySelector('.btn-destaque').classList.remove('active');
        }

        if (destaqueIndex !== index) {
            previewItem.classList.add('destaque');
            button.classList.add('active');
            destaqueIndex = index;
        } else {
            destaqueIndex = -1;
        }

        document.getElementById('imagem_destaque').value = destaqueIndex;
    }

    function removerFoto(button) {
        const index = parseInt(button.dataset.index);
        const previewItem = button.closest('.preview-item');

        if (previewItem.classList.contains('destaque')) {
            destaqueIndex = -1;
            document.getElementById('imagem_destaque').value = '';
        }

        fotosRemovidas.push(index);
        document.getElementById('fotos_removidas').value = JSON.stringify(fotosRemovidas);
        previewItem.remove();
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Inicializa o mapa
        setTimeout(initMap, 100);

        const uploadArea = document.getElementById('upload-area');
        const inputFotos = document.getElementById('fotos');
        const previewContainer = document.getElementById('preview-container');

        // Drag and drop
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            handleFiles(e.dataTransfer.files);
        });

        // File input change
        inputFotos.addEventListener('change', (e) => {
            handleFiles(e.target.files);
        });

        // Handle files
        function handleFiles(files) {
            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewItem = document.createElement('div');
                        previewItem.className = 'preview-item';

                        const img = document.createElement('img');
                        img.src = e.target.result;

                        const removeBtn = document.createElement('button');
                        removeBtn.className = 'btn-remover-foto';
                        removeBtn.innerHTML = '<span class="material-icons-sharp">close</span>';
                        removeBtn.onclick = function() {
                            previewItem.remove();
                        };

                        previewItem.appendChild(img);
                        previewItem.appendChild(removeBtn);
                        previewContainer.appendChild(previewItem);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Remove existing photos
        document.querySelectorAll('.btn-remover-foto').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.preview-item').remove();
            });
        });

        // Cancel button handler
        document.getElementById('cancel-button').addEventListener('click', function() {
            window.location.href = "{{ route('admin.saloes.index') }}";
        });
    });

    // Função para abrir o modal
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.showModal();
        } else {
            console.error(`Modal com ID '${modalId}' não encontrado.`);
        }
    }

    // Função para fechar o modal
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.close();
        } else {
            console.error(`Modal com ID '${modalId}' não encontrado.`);
        }
    }

    function showNotification(message, type = 'info') {
        if (type === 'error') {
            const errorText = document.getElementById('salao-modal-error-text');
            if (errorText) {
                errorText.textContent = message;
            }
            openModal('salao-modal-error');
        }
    }

    function handleSalonResponse(response) {
        return response.json().then(data => {
            if (response.ok) {
                showNotification(data.message, 'success');
                setTimeout(() => {
                    window.location.href = "{{ route('admin.saloes.index') }}";
                }, 1500);
            } else {
                showNotification(data.message, 'error');
            }
        }).catch(error => {
            showNotification('Erro ao processar a resposta do servidor', 'error');
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formSalao');
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const formData = new FormData(form);
            const url = "{{ route('admin.saloes.store') }}";
            const method = 'POST';
            
            fetch(url, {
                method: method,
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(handleSalonResponse)
            .catch(error => {
                showNotification('Erro ao processar a requisição: ' + error.message, 'error');
            });
        });
    });
</script>
@endpush