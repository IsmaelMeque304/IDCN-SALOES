@extends('layouts.cliente')

@section('title', 'Resercon - Encontre seu Salão')

@section('styles')
<link href="{{ asset('css/home.css') }}" rel="stylesheet">
@endsection


@section('content')
<!-- Hero Section -->
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="https://www.ideconmz.com/home/assets/img/idecon_logo.png">
    <title>Salões</title>
   
    {{-- CSS global --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    {{-- CSS específico da página --}}
    @yield('styles')
</head>


<div class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1>Transforme seu Visual com os Melhores Salões</h1>
                <p>Agende seus serviços de beleza com facilidade e praticidade. Encontre o salão perfeito para você.</p>
                <div class="search-form">
                    <form action="#" method="GET" class="row g-3">
                        <div class="col-md-5">
                            <div class="search-input-wrapper">
                                <input type="text" class="form-control" placeholder="Digite o nome do salão, serviço ou bairro">
                                <button type="button" class="btn-location" id="btn-geolocate" title="Encontrar salões próximos de mim">
                                    <i class="fas fa-location-arrow"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select">
                                <option value="">Selecione a cidade</option>
                                <option value="sao-paulo">São Paulo</option>
                                <option value="rio-de-janeiro">Rio de Janeiro</option>
                                <option value="belo-horizonte">Belo Horizonte</option>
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

<div class="container">
    <!-- Categorias de Serviços -->
    <div class="section-title">
        <h2>Nossos Serviços</h2>
        <p>Encontre os melhores serviços de beleza para cuidar de você</p>
    </div>
    <div class="row mb-5">
        <div class="col-md-3 mb-4">
            <div class="service-category">
                <i class="fas fa-cut"></i>
                <h5>Cabelo</h5>
                <p>Cortes, coloração, tratamentos e mais</p>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="service-category">
                <i class="fas fa-spa"></i>
                <h5>Estética</h5>
                <p>Massagens, limpeza de pele, depilação</p>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="service-category">
                <i class="fas fa-hand-sparkles"></i>
                <h5>Manicure</h5>
                <p>Unhas, esmaltes, alongamentos</p>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="service-category">
                <i class="fas fa-pump-soap"></i>
                <h5>Pedicure</h5>
                <p>Pés, unhas, esmaletes, tratamentos</p>
            </div>
        </div>
    </div>

    <!-- Salões em Destaque -->
    <div class="section-title">
        <h2>Nossos Salões</h2>
        <p>Conheça os salões disponíveis em nossa plataforma</p>
    </div>
    <div class="row mb-5">
        @forelse($featuredSalons as $salon)
        <div class="col-md-4 mb-4">
            <div class="salon-card">
                <div class="salon-image-container">
                    <img src="{{ $salon['image_url'] }}" alt="{{ $salon['name'] }}" class="salon-image">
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
                        <span class="price-value">{{ number_format($salon['preco_minimo'], 2, ',', '.') }} MT</span>
                    </div>
                    <a href="{{ route('saloes.detalhes', $salon['id']) }}" class="btn-details">Ver Detalhes</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <p class="mb-0">No momento, não temos salões cadastrados. Em breve teremos novidades!</p>
            </div>
        </div>
        @endforelse
    </div>
    <div class="text-center">
        <a href="{{ route('saloes.index') }}" class="btn btn-view-more">Visualizar Mais Salões</a>
    </div>

    <!-- Como Funciona -->
    <div class="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>Como Funciona</h2>
                <p>Agendar seu horário nunca foi tão fácil</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="step-circle">
                            <i class="fas fa-search"></i>
                        </div>
                        <h5>1. Encontre seu Salão</h5>
                        <p>Busque por salões próximos a você ou por serviços específicos</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="step-circle">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h5>2. Agende seu Horário</h5>
                        <p>Escolha o dia e horário que melhor se adapta à sua rotina</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="step-circle">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h5>3. Confirme seu Agendamento</h5>
                        <p>Receba a confirmação por email e prepare-se para ficar ainda mais bonita</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="cta-section">
        <div class="container">
            <h2>Pronta para Transformar seu Visual?</h2>
            <p>Encontre o salão perfeito e agende seu horário agora mesmo</p>
            <a href="{{ route('saloes.detalhes', $featuredSalons[0]['id'] ?? '#') }}" class="btn btn-light btn-lg btn-cta">Começar Agora</a>
        </div>
    </div>
</div>
@endsection

