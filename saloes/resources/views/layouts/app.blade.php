<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="icon" type="image/x-icon" href="https://ideconmz.com/home/assets/img/idecon_logo.png">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    @vite(['resources/css/app.css'])
    @stack('styles')
    <title>@yield('title') - Portal Salões</title>
    <style>
        .btn-primary{
            background: linear-gradient(50deg, #e6a756,#092143e6) !important;        
        }
        aside .sidebar a{
            color:#e6a756 !important;
        }
    </style>

</head>

<body>

    <div class="container">
        <!-- Sidebar Section -->
        <aside>
            <div class="toggle">
                <div class="logo">
                   <h2>
                        <a href="https://saloes.ideconmz.com">
                            <img src="https://ideconmz.com/home/assets/img/idecon_logo.png" alt="Logo Portal de Salões" style="height:60px;width:80px">
                             Portal de Salões</span>
                        </a>                       
                        </h2>
                </div>
                <div class="close" id="close-btn">
                    <span class="material-icons-sharp">close</span>
                </div>
            </div>

            <div class="sidebar">
                <a href="{{ Auth::user()->isSuperAdmin() ? route('superadmin.dashboard') : route('admin.dashboard') }}"
                   class="{{ request()->routeIs('superadmin.dashboard') || request()->routeIs('admin.dashboard*') || request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="material-icons-sharp">dashboard</span>
                    <h3>Dashboard</h3>
                </a>

                @php
                $user = Auth::user();
                $isSuperAdmin = $user->isSuperAdmin();
                $isAdmin = $user->isAdmin();
                $tipoUsuario = $user->tipo_usuario;
                @endphp

                <script>
                    var userData = {
                        id: "{{ $user->id }}",
                        nome: "{{ $user->nome }}",
                        email: "{{ $user->email }}",
                        tipo_usuario: "{{ $tipoUsuario }}",
                        isSuperAdmin: "{{ $isSuperAdmin ? 'true' : 'false' }}",
                        isAdmin: "{{ $isAdmin ? 'true' : 'false' }}"
                    };
                    console.log('Debug do usuário:', userData);
                </script>

                @if($isSuperAdmin)
                <a href="{{ route('servicos') }}"
                    class="{{ request()->routeIs('servicos') ? 'active' : '' }}">
                    <span class="material-icons-sharp">store</span>
                    <h3>Serviços</h3>
                </a>

                <a href="{{ route('admin.usuarios.index') }}"
                    class="{{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
                    <span class="material-icons-sharp">person</span>
                    <h3>Usuários</h3>
                </a>
                @else
                <a href="{{ route('admin.saloes.index') }}"
                    class="{{ request()->routeIs('admin.saloes.*') ? 'active' : '' }}">
                    <span class="material-icons-sharp">store</span>
                    <h3>Salões</h3>
                </a>

                <a href="{{ route('admin.servicos.index') }}"
                    class="{{ request()->routeIs('admin.servicos.*') ? 'active' : '' }}">
                    <span class="material-icons-sharp">miscellaneous_services</span>
                    <h3>Serviços</h3>
                </a>
                @endif

                <a href="#" id="logout-button">
                    <span class="material-icons-sharp">logout</span>
                    <h3>Sair</h3>
                </a>
            </div>
        </aside>
        <!-- End of Sidebar Section -->

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>
        <!-- End of Main Content -->

        <!-- Right Section -->
        <div class="right-section">
            <div class="nav">
                <button id="menu-btn">
                    <span class="material-icons-sharp">menu</span>
                </button>

                <div class="dark-mode">
                    <span class="material-icons-sharp active">light_mode</span>
                    <span class="material-icons-sharp">dark_mode</span>
                </div>

                <div class="profile">
                    <div class="info">
                        <p>Olá, <b>{{ Auth::user()->nome }}</b></p>
                        {{ Auth::user()->papeis->pluck('nome')->implode(', ') }}
                    </div>
                </div>
            </div>

            <!-- Notificações e Alertas -->
            <div class="reminders">
                <div class="header">
                    <h2>Notificações</h2>
                    <span class="material-icons-sharp">notifications_none</span>
                </div>

                @if(Auth::user()->isSuperAdmin())
                    <!-- Empresas Pendentes -->
                    <div class="notification">
                        <div class="icon">
                            <span class="material-icons-sharp">store</span>
                        </div>
                        <div class="content">
                            <div class="info">
                                <h3>Empresas Pendentes</h3>
                                <small class="text_muted">
                                    {{ $empresasPendentes ?? 0 }} empresas aguardando aprovação
                                </small>
                            </div>
                            <span class="material-icons-sharp">more_vert</span>
                        </div>
                    </div>

                    <!-- Novos Usuários -->
                    <div class="notification">
                        <div class="icon">
                            <span class="material-icons-sharp">person_add</span>
                        </div>
                        <div class="content">
                            <div class="info">
                                <h3>Novos Usuários</h3>
                                <small class="text_muted">
                                    {{ $totalUsuarios ?? 0 }} usuários cadastrados
                                </small>
                            </div>
                            <span class="material-icons-sharp">more_vert</span>
                        </div>
                    </div>

                    <!-- Estatísticas -->
                    <div class="notification">
                        <div class="icon">
                            <span class="material-icons-sharp">analytics</span>
                        </div>
                        <div class="content">
                            <div class="info">
                                <h3>Estatísticas</h3>
                                <small class="text_muted">
                                    {{ $totalSaloes ?? 0 }} salões cadastrados
                                </small>
                            </div>
                            <span class="material-icons-sharp">more_vert</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <!-- Modal de Confirmação de Logout -->
    <dialog id="logoutModal" class="admin-modal">
        <div class="modal-header">
            <h3>
                <span class="material-icons-sharp">warning</span>
                Confirmação de Logout
            </h3>
        </div>
        <div class="modal-body">
            <div class="confirmation-content">
                <div class="icon-status warning">
                    <span class="material-icons-sharp">logout</span>
                </div>
                <div class="confirmation-text">
                    <h4>Tem certeza que deseja sair?</h4>
                    <p>Você será desconectado do sistema e precisará fazer login novamente para acessar suas informações.</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeLogoutModal()">
                <span class="material-icons-sharp">close</span>
                Cancelar
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <span class="material-icons-sharp">logout</span>
                    Sair
                </button>
            </form>
        </div>
    </dialog>

    @vite(['resources/js/app.js'])
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const logoutButton = document.getElementById('logout-button');
            const logoutModal = document.getElementById('logoutModal');

            if (logoutButton) {
                logoutButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    logoutModal.showModal();
                });
            }

            // Remover o evento de clique fora do modal
            logoutModal.removeEventListener('click', (e) => {
                if (e.target === logoutModal) {
                    logoutModal.close();
                }
            });
        });

        function closeLogoutModal() {
            document.getElementById('logoutModal').close();
        }
    </script>

    <script src="{{ asset('js/saloes/detalhes.js') }}"></script>

    <style>
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            border-radius: var(--border-radius-1);
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn-secondary {
            background: var(--color-dark-variant);
            color: var(--color-white);
        }

        .btn-danger {
            background: var(--color-danger);
            color: var(--color-white);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn:active {
            transform: translateY(0);
        }

        .icon-wrapper {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn:hover .icon-wrapper {
            background: rgba(255, 255, 255, 0.3);
        }

        .btn .material-icons-sharp {
            font-size: 1.2rem;
        }

        .admin-modal {
            border: none;
            border-radius: 1rem;
            padding: 0;
            width: 90%;
            max-width: 500px;
            background: var(--color-white);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            margin: 0;
            z-index: 1000;
        }

        .admin-modal::backdrop {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid var(--color-light);
        }

        .modal-header h3 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            color: var(--color-dark);
            font-weight: 600;
            margin: 0;
        }

        .modal-header .material-icons-sharp {
            color: var(--color-danger);
            font-size: 1.75rem;
        }

        .close-modal {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--color-dark-variant);
            padding: 0.5rem;
            border-radius: 50%;
            transition: background-color 0.2s;
        }

        .close-modal:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .modal-body {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .confirmation-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            justify-content: center;
            min-height: 200px;
            /* Ajuda a centralizar o conteúdo verticalmente */
            padding: 2rem 1rem;
        }



        .icon-status {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .icon-status.warning {
            background: #fff3cd;
            color: #856404;
        }

        .icon-status .material-icons-sharp {
            font-size: 2.5rem;
        }

        .confirmation-text {
            margin-bottom: 2rem;
        }

        .confirmation-text h4 {
            font-size: 1.5rem;
            color: var(--color-dark);
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .confirmation-text p {
            color: var(--color-dark-variant);
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .status-timeline {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            width: 100%;
        }

        .timeline-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: var(--color-light);
            border-radius: 0.5rem;
        }

        .timeline-icon {
            background: var(--color-primary);
            color: white;
            padding: 0.5rem;
            border-radius: 50%;
        }

        .timeline-content {
            text-align: left;
        }

        .timeline-title {
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 0.25rem;
        }

        .timeline-description {
            color: var(--color-dark-variant);
            font-size: 0.9rem;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            padding: 1.5rem;
            border-top: 1px solid var(--color-light);
        }

        .btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-secondary {
            background: var(--color-light);
            color: var(--color-dark);
            border: none;
        }

        .btn-secondary:hover {
            background: var(--color-dark-variant);
            color: white;
        }

        .btn-danger {
            background: var(--color-danger);
            color: white;
            border: none;
        }

        .btn-danger:hover {
            background: #dc3545;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .icon-wrapper {
            display: flex;
            align-items: center;
        }

        @media (max-width: 768px) {
            .admin-modal {
                width: 95%;
                max-width: none;
            }

            .modal-header {
                padding: 1rem;
            }

            .modal-body {
                padding: 1.5rem;
            }

            .icon-status {
                width: 60px;
                height: 60px;
            }

            .icon-status .material-icons-sharp {
                font-size: 2rem;
            }

            .confirmation-text h4 {
                font-size: 1.25rem;
            }

            .modal-footer {
                flex-direction: column;
                gap: 0.5rem;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }




        
    </style>
</body>

</html>