@extends('layouts.cliente')

@section('title', 'Resercon - Todos os Salões')

@section('styles')
<link href="{{ asset('css/home.css') }}" rel="stylesheet">
<link href="{{ asset('css/saloes.css') }}" rel="stylesheet">
<link rel="icon" type="image/x-icon" href="https://www.ideconmz.ccom/home/assets/img/idecon_logo.png">

@endsection

@section('content')
<!-- Hero Section com Busca -->
<div class="hero-section hero-section-sm">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1>Encontre o Salão Perfeito</h1>
                <p>Explore nossa seleção de salões e encontre o que melhor atende suas necessidades</p>
                <div class="search-form">
                    <form action="#" method="GET" class="row g-3">
                        <div class="col-md-5">
                            <div class="search-input-wrapper">
                                <input type="text" class="form-control" placeholder="Digite o nome do salão, serviço ou bairro" value="{{ request('q') }}">
                                <button type="button" class="btn-location" id="btn-geolocate" title="Encontrar salões próximos de mim">
                                    <i class="fas fa-location-arrow"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="cidade">
                                <option value="">Selecione a cidade</option>
                                <option value="sao-paulo" {{ request('cidade') == 'sao-paulo' ? 'selected' : '' }}>São Paulo</option>
                                <option value="rio-de-janeiro" {{ request('cidade') == 'rio-de-janeiro' ? 'selected' : '' }}>Rio de Janeiro</option>
                                <option value="belo-horizonte" {{ request('cidade') == 'belo-horizonte' ? 'selected' : '' }}>Belo Horizonte</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="row">
        <!-- Sidebar com Filtros -->
        <div class="col-lg-3">
            <div class="filters-sidebar">
                <div class="filters-header d-flex justify-content-between align-items-center d-lg-none">
                    <h5 class="mb-0">Filtros</h5>
                    <button class="btn-close-filters">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form id="filters-form" action="{{ route('saloes.index') }}" method="GET">
                    <!-- Mantém os parâmetros de busca existentes -->
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="cidade" value="{{ request('cidade') }}">
                    
                    <div class="filter-section">
                        <h6>Faixa de Preço</h6>
                        <div class="price-range">
                            <input type="range" class="form-range" min="0" max="1000" step="50" name="preco_range" id="preco-range">
                            <div class="price-inputs mt-3">
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Min</span>
                                    <input type="number" class="form-control" name="preco_min" id="preco-min" placeholder="0" value="{{ request('preco_min') }}">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text">Max</span>
                                    <input type="number" class="form-control" name="preco_max" id="preco-max" placeholder="1000" value="{{ request('preco_max') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="filter-section">
                        <h6>Serviços</h6>
                        <div class="service-filters">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicos[]" value="cabelo" id="service1" {{ in_array('cabelo', request('servicos', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="service1">Cabelo</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicos[]" value="manicure" id="service2" {{ in_array('manicure', request('servicos', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="service2">Manicure</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicos[]" value="pedicure" id="service3" {{ in_array('pedicure', request('servicos', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="service3">Pedicure</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicos[]" value="estetica" id="service4" {{ in_array('estetica', request('servicos', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="service4">Estética</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Aplicar Filtros</button>
                </form>
            </div>
        </div>

        <!-- Grid de Salões -->
        <div class="col-lg-9">
            <!-- Botão Mobile para Mostrar Filtros -->
            <div class="d-lg-none mb-3">
                <button class="btn btn-outline-primary w-100" id="show-filters">
                    <i class="fas fa-filter me-2"></i>Filtros
                </button>
            </div>

            <!-- Ordenação -->
            <div class="sort-section mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="results-count">
                        <p class="mb-0">{{ count($saloes) ?? 0 }} salões encontrados</p>
                    </div>
                    <div class="sort-options">
                        <select class="form-select form-select-sm">
                            <option value="relevancia">Mais Relevantes</option>
                            <option value="avaliacao">Melhor Avaliados</option>
                            <option value="preco_menor">Menor Preço</option>
                            <option value="preco_maior">Maior Preço</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Grid de Salões -->
            <div class="row" id="saloes-grid">
                @forelse($saloes ?? [] as $salon)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="salon-card">
                        <div class="salon-image-container">
                            <img src="{{ $salon['image_url'] ?? asset('images/default-salon.jpg') }}" alt="{{ $salon['name'] }}" class="salon-image">
                            @if($salon['rating'] ?? false)
                            <div class="rating-badge">
                                <i class="fas fa-star"></i>
                                <span>{{ number_format($salon['rating'], 1) }}</span>
                            </div>
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $salon['name'] }}</h5>
                            <div class="salon-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $salon['cidade'] }}</span>
                            </div>
                            <div class="salon-services">
                                @if(!empty($salon['servicos']))
                                    @foreach($salon['servicos'] as $servico)
                                        <span class="service-tag">{{ $servico['nome'] }} - {{ number_format($servico['preco'], 2, ',', '.') }} MT</span>
                                    @endforeach
                                @else
                                    <span class="service-tag">Serviços em breve</span>
                                @endif
                            </div>
                            <div class="salon-price">
                                <span class="price-label">A partir de</span>
                                <span class="price-value">{{ number_format($salon['preco_minimo'] ?? 0, 2, ',', '.') }} MT</span>
                            </div>
                            <a href="{{ route('saloes.detalhes', $salon['id']) }}" class="btn-details">Ver Detalhes</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        Nenhum salão encontrado com os filtros selecionados.
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Paginação -->
            <div class="pagination-section mt-4">
                <nav aria-label="Navegação de páginas">
                    <ul class="pagination justify-content-center">
                        @if ($saloes->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $saloes->previousPageUrl() }}#saloes-grid" aria-label="Anterior">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        @endif

                        @php
                            $currentPage = $saloes->currentPage();
                            $lastPage = $saloes->lastPage();
                            $startPage = max($currentPage - 2, 1);
                            $endPage = min($currentPage + 2, $lastPage);
                        @endphp

                        @if ($startPage > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $saloes->url(1) }}#saloes-grid">1</a>
                            </li>
                            @if ($startPage > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for ($i = $startPage; $i <= $endPage; $i++)
                            @if ($i == $currentPage)
                                <li class="page-item active">
                                    <span class="page-link">{{ $i }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $saloes->url($i) }}#saloes-grid">{{ $i }}</a>
                                </li>
                            @endif
                        @endfor

                        @if ($endPage < $lastPage)
                            @if ($endPage < $lastPage - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $saloes->url($lastPage) }}#saloes-grid">{{ $lastPage }}</a>
                            </li>
                        @endif

                        @if ($saloes->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $saloes->nextPageUrl() }}#saloes-grid" aria-label="Próximo">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Botão de Localização
    const btnGeolocate = document.getElementById('btn-geolocate');
    btnGeolocate?.addEventListener('click', function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                // Aqui você pode enviar as coordenadas para o backend
                console.log(position.coords.latitude, position.coords.longitude);
            });
        }
    });

    // Range de Preço
    const precoRange = document.getElementById('preco-range');
    const precoMin = document.getElementById('preco-min');
    const precoMax = document.getElementById('preco-max');

    // Sincronizar inputs de preço com o range
    function updateRangeInputs() {
        const min = parseInt(precoMin.value) || 0;
        const max = parseInt(precoMax.value) || 1000;
        
        if (min > max) {
            precoMax.value = min;
        }
        
        precoRange.min = min;
        precoRange.max = max;
        precoRange.value = max;
    }

    precoMin.addEventListener('change', updateRangeInputs);
    precoMax.addEventListener('change', updateRangeInputs);

    // Sincronizar range com inputs
    precoRange.addEventListener('input', function() {
        precoMax.value = this.value;
    });

    // Formulário de Filtros
    const filtersForm = document.getElementById('filters-form');
    const serviceCheckboxes = document.querySelectorAll('input[name="servicos[]"]');

    // Aplicar filtros ao mudar qualquer checkbox
    serviceCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            filtersForm.submit();
        });
    });

    // Aplicar filtros ao mudar preço
    precoMin.addEventListener('change', function() {
        filtersForm.submit();
    });

    precoMax.addEventListener('change', function() {
        filtersForm.submit();
    });

    // Toggle Filtros Mobile
    const btnShowFilters = document.getElementById('show-filters');
    const filtersSidebar = document.querySelector('.filters-sidebar');
    const btnCloseFilters = document.querySelector('.btn-close-filters');

    btnShowFilters?.addEventListener('click', function() {
        filtersSidebar.classList.add('show');
    });

    btnCloseFilters?.addEventListener('click', function() {
        filtersSidebar.classList.remove('show');
    });

    // Verifica se há um hash na URL e rola até a seção
    if (window.location.hash === '#saloes-grid') {
        const saloesSection = document.getElementById('saloes-grid');
        if (saloesSection) {
            saloesSection.scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }
    }
});
</script>
@endsection

@push('styles')
<style>
    .pagination-section {
        margin-top: 2rem;
        margin-bottom: 2rem;
    }

    .pagination {
        gap: 0.5rem;
    }

    .page-link {
        border: none;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        color: #6c757d;
        background: #f8f9fa;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        min-width: 40px;
        text-align: center;
    }

    .page-link:hover {
        color: #e6a756;
        background: #fff;
        box-shadow: 0 4px 8px rgba(255, 105, 180, 0.1);
    }

    .page-item.active .page-link {        
        background: #e6a756 !important;
        color: #fff;
        border: none;
        box-shadow: 0 4px 8px rgba(255, 105, 180, 0.2);
    }

    .page-item.disabled .page-link {
        color: #dee2e6;
        background: #f8f9fa;
        box-shadow: none;
    }

    .page-item.disabled .page-link:not([aria-hidden="true"]) {
        color: #6c757d;
    }

    /* Estilo para modo escuro */
    [data-theme="dark"] .page-link {
        background: #23232b;
        color: #adb5bd;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    [data-theme="dark"] .page-link:hover {
        color: #ff69b4;
        background: #2d2d37;
    }

    [data-theme="dark"] .page-item.active .page-link {
        background: #ff69b4;
        color: #fff;
        box-shadow: 0 4px 8px rgba(255, 105, 180, 0.3);
    }

    [data-theme="dark"] .page-item.disabled .page-link {
        background: #1a1a1f;
        color: #495057;
    }

    /* Adicione um padding-top para compensar o scroll */
    #saloes-grid {
        scroll-margin-top: 20px;
    }

    .filters-sidebar {
        background: #fff;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        position: sticky;
        top: 20px;
    }

    .filter-section {
        margin-bottom: 1.5rem;
    }

    .filter-section h6 {
        color: #495057;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .price-range {
        padding: 0.5rem;
    }

    .form-range {
        width: 100%;
        height: 6px;
        background: #e9ecef;
        border-radius: 3px;
        outline: none;
    }

    .form-range::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        background: #ff69b4;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(255, 105, 180, 0.2);
    }

    .form-range::-moz-range-thumb {
        width: 18px;
        height: 18px;
        background: #ff69b4;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(255, 105, 180, 0.2);
        border: none;
    }

    .price-inputs .input-group {
        margin-bottom: 0.5rem;
    }

    .price-inputs .input-group-text {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #6c757d;
        font-weight: 500;
    }

    .price-inputs .form-control {
        border: 1px solid #dee2e6;
        padding: 0.5rem 1rem;
    }

    .service-filters .form-check {
        margin-bottom: 0.75rem;
    }

    .service-filters .form-check-input {
        width: 1.2em;
        height: 1.2em;
        margin-top: 0.2em;
        border: 2px solid #dee2e6;
    }

    .service-filters .form-check-input:checked {
        background-color: #ff69b4;
        border-color: #ff69b4;
    }

    .service-filters .form-check-label {
        margin-left: 0.5rem;
        color: #495057;
    }

    /* Estilo para modo escuro */
    [data-theme="dark"] .filters-sidebar {
        background: #23232b;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.2);
    }

    [data-theme="dark"] .filter-section h6 {
        color: #adb5bd;
    }

    [data-theme="dark"] .form-range {
        background: #343a40;
    }

    [data-theme="dark"] .price-inputs .input-group-text {
        background: #343a40;
        border-color: #495057;
        color: #adb5bd;
    }

    [data-theme="dark"] .price-inputs .form-control {
        background: #23232b;
        border-color: #495057;
        color: #f8f9fa;
    }

    [data-theme="dark"] .service-filters .form-check-input {
        border-color: #495057;
        background-color: #343a40;
    }

    [data-theme="dark"] .service-filters .form-check-label {
        color: #adb5bd;
    }

    [data-theme="dark"] .service-filters .form-check-input:checked {
        background-color: #ff69b4;
        border-color: #ff69b4;
    }

    /* Responsividade */
    @media (max-width: 991.98px) {
        .filters-sidebar {
            position: fixed;
            top: 0;
            right: -100%;
            width: 100%;
            height: 100vh;
            z-index: 1050;
            transition: right 0.3s ease;
            overflow-y: auto;
        }

        .filters-sidebar.show {
            right: 0;
        }
    }
</style>
@endpush

@endsection 