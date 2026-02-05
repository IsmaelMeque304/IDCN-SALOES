<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Portal de Salões</title>
    <link rel="icon" type="image/x-icon" href="https://ideconmz.com/home/assets/img/idecon_logo.png">

    <!-- Fonts -->    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
    @stack('styles')
    <style>
        /* Só o backdrop do alerta fica com z-index alto */
        #alertaModal { z-index: 2000 !important; }
        .modal-backdrop.alerta-backdrop { z-index: 2000 !important; }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Modal de Alerta Global -->
    <div class="modal fade" id="alertaModal" tabindex="-1" aria-labelledby="alertaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 18px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-pink" id="alertaModalLabel">Atenção</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body text-center" id="alertaModalMensagem">
                    <!-- Mensagem dinâmica -->
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-pink px-4" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
    <div class="min-h-screen">
        <!-- Header -->
        <header>
            <div class="container">
                <a href="{{ route('home') }}" class="logo">
                    <!--<i class="fas fa-spa"></i> -->
                    <img src="http://www.ideconmz.com/home/assets/img/idecon_logo.png" width="25" height="25">
                    <span style="color:white">Portal de Salões</span>
                </a>
                <nav>
                    <a href="{{ route('home') }}">Página Inicial</a>
                    <a href="{{ route('estatisticas.index') }}">Estatísticas</a>
                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link">
                                Sair
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Login</a>
                        <a href="{{ route('auth.cadastro') }}" class="btn btn-primary">Cadastrar</a>
                    @endauth
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <h5 class="mb-3">Portal de Salões</h5>
                        <p>Encontre o salão perfeito para você e agende seus serviços de beleza com facilidade e praticidade.</p>
                        <div class="social-icons mt-3">
                            <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-pinterest"></i></a>
                        </div>
                    </div>
                    <div class="col-md-2 mb-4 mb-md-0">
                        <h5 class="mb-3">Links</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ route('home') }}">Home</a></li>
                            <li class="mb-2"><a href="#">Sobre</a></li>
                            <li class="mb-2"><a href="#">Serviços</a></li>
                            <li class="mb-2"><a href="#">Contato</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 mb-4 mb-md-0">
                        <h5 class="mb-3">Serviços</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="#">Cabelo</a></li>
                            <li class="mb-2"><a href="#">Estética</a></li>
                            <li class="mb-2"><a href="#">Manicure</a></li>
                            <li class="mb-2"><a href="#">Pedicure</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h5 class="mb-3">Contactos</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Endereço: Rua General Machado, Chaimite – Cidade da Beira</li>
                            <li class="mb-2"><i class="fas fa-phone me-2"></i> Telefone/WhatsApp: +258 86 400 0004 e +258 85 200 4000</li>
                            <li class="mb-2"><i class="fas fa-envelope me-2"></i> Email: informacoes@ideconmz.com | ideconmoz@gmail.com</li>
                        </ul>
                    </div>
                </div>
                <hr class="my-4">
                <div class="text-center">
                    <p>&copy; {{ date('Y') }} iDeCon,Lda. Todos os direitos reservados.</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Botão de Alternância de Tema -->
    <div class="theme-toggle" id="theme-toggle">
        <i class="fas fa-moon"></i>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    
    @stack('scripts')
   
    
    <script>
        // Função global para exibir o modal de alerta
        window.mostrarAlerta = function(mensagem, titulo = 'Atenção') {
            document.getElementById('alertaModalMensagem').textContent = mensagem;
            document.getElementById('alertaModalLabel').textContent = titulo;
            const alertaModal = new bootstrap.Modal(document.getElementById('alertaModal'));
            alertaModal.show();
            // Aguarda o backdrop ser inserido e adiciona uma classe especial
            setTimeout(() => {
                document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                    if (document.getElementById('alertaModal').classList.contains('show')) {
                        backdrop.classList.add('alerta-backdrop');
                    }
                });
            }, 10);
        }
    </script>
</body>
</html> 