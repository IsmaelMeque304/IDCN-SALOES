@extends('layouts.app')

@section('title', 'Dashboard - Administrador')

@section('content')
<main class="dashboard">
    <h1>Dashboard</h1>

    <!-- Analyses -->
    <div class="analyse">
        <div class="sales">
            <div class="status">
                <div class="info">
                    <h3>Total de Salões</h3>
                    <h1>{{ $totalSaloes ?? 0 }}</h1>
                </div>
                <div class="progresss">
                    <svg>
                        <circle cx="38" cy="38" r="36"></circle>
                    </svg>
                    <div class="percentage">
                        <p>+{{ $totalSaloes ?? 0 }}%</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="visits">
            <div class="status">
                <div class="info">
                    <h3>Total de Serviços</h3>
                    <h1>{{ $totalServicos ?? 0 }}</h1>
                </div>
                <div class="progresss">
                    <svg>
                        <circle cx="38" cy="38" r="36"></circle>
                    </svg>
                    <div class="percentage">
                        <p>+{{ $totalServicos ?? 0 }}%</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="searches">
            <div class="status">
                <div class="info">
                    <h3>Total de Reservas</h3>
                    <h1>{{ $totalReservas ?? 0 }}</h1>
                </div>
                <div class="progresss">
                    <svg>
                        <circle cx="38" cy="38" r="36"></circle>
                    </svg>
                    <div class="percentage">
                        <p>+{{ $totalReservas ?? 0 }}%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End of Analyses -->

    <!-- Dialog de Status da Empresa -->
    <dialog id="statusEmpresaDialog" class="status-dialog">
        <div class="dialog-content">
            <div class="dialog-header">
                <h2>Status da Empresa</h2>
                @if($empresa_status === 'ativa')
                <button type="button" class="close-dialog">
                    <span class="material-icons-sharp">close</span>
                </button>
                @endif
            </div>
            <div class="dialog-body">
                @if($empresa_status === 'pendente')
                <div class="status-message warning">
                    <span class="material-icons-sharp">pending</span>
                    <h3>Sua empresa está pendente de aprovação</h3>
                    <p>Estamos analisando seu cadastro. Você receberá uma notificação quando sua empresa for aprovada.</p>
                    <p class="warning-note">Este aviso permanecerá visível até que sua empresa seja aprovada.</p>
                </div>
                @elseif($empresa_status === 'rejeitada')
                <div class="status-message error">
                    <span class="material-icons-sharp">cancel</span>
                    <h3>Sua empresa foi rejeitada</h3>
                    <p>Infelizmente seu cadastro não foi aprovado. Entre em contato com o suporte para mais informações.</p>
                    @if($empresa->motivo_rejeicao)
                    <div class="rejection-reason">
                        <strong>Motivo:</strong>
                        <p>{{ $empresa->motivo_rejeicao }}</p>
                    </div>
                    @endif
                    <p class="warning-note">Este aviso permanecerá visível até que sua empresa seja aprovada.</p>
                </div>
                @endif
            </div>
            <div class="dialog-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <span class="material-icons-sharp">logout</span>
                        Sair
                    </button>
                </form>
            </div>
        </div>
    </dialog>

    <!-- Recent Orders -->
    <div class="recent-orders">
        <h2>Últimas Reservas</h2>
        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Salão</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ultimasReservas->take(4) as $reserva)
                <tr>
                    <td>{{ $reserva->cliente ? $reserva->cliente->nome : 'Cliente não encontrado' }}</td>
                    <td>{{ $reserva->salao ? $reserva->salao->nome : 'Salão não encontrado' }}</td>
                    <td>{{ \Carbon\Carbon::parse($reserva->data_reserva)->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="status-badge {{ $reserva->status }}">
                            @switch($reserva->status)
                                @case('pendente')
                                    Pendente
                                    @break
                                @case('confirmada')
                                    Confirmada
                                    @break
                                @case('cancelada')
                                    Cancelada
                                    @break
                                @default
                                    {{ $reserva->status }}
                            @endswitch
                        </span>
                    </td>
                    <td>
                        <button type="button" class="btn-icon view-reservation" data-reservation-id="{{ $reserva->id }}" title="Ver detalhes">
                            <span class="material-icons-sharp">visibility</span>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">
                        <span class="material-icons-sharp">inbox</span>
                        <p>Nenhuma reserva encontrada</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <a href="{{ route('admin.reservas.index') }}" class="show-all">Mostrar Todas</a>
    </div>

    <!-- Modal de Detalhes da Reserva -->
    <dialog id="reservationDetailsModal" class="reservation-modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="header-content">
                    <span class="material-icons-sharp">event</span>
                    <h3>Detalhes da Reserva</h3>
                </div>
                <button type="button" class="close-modal" onclick="closeReservationModal()">
                    <span class="material-icons-sharp">close</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="reservation-info">
                    <div class="info-group">
                        <label>Cliente</label>
                        <p id="reservationCliente">--</p>
                    </div>
                    <div class="info-group">
                        <label>Salão</label>
                        <p id="reservationSalao">--</p>
                    </div>
                    <div class="info-group">
                        <label>Data e Hora</label>
                        <p id="reservationData">--</p>
                    </div>
                    <div class="info-group">
                        <label>Status</label>
                        <p id="reservationStatus">--</p>
                    </div>
                    <div class="info-group">
                        <label>Serviços</label>
                        <div id="reservationServicos" class="servicos-list">
                            <!-- Serviços serão inseridos aqui via JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeReservationModal()">
                    <span class="material-icons-sharp">close</span>
                    Fechar
                </button>
            </div>
        </div>
    </dialog>

    <!-- Notifications -->
    <!-- <div class="recent-orders">
        <h2>Notificações Recentes</h2>
        <div class="notifications">
            @forelse($notificacoesRecentes ?? [] as $notificacao)
            <div class="notification">
                <div class="icon">
                    <span class="material-icons-sharp">{{ $notificacao->icone }}</span>
                </div>
                <div class="content">
                    <h3>{{ $notificacao->titulo }}</h3>
                    <p>{{ $notificacao->mensagem }}</p>
                    <small>{{ $notificacao->created_at->diffForHumans() }}</small>
                </div>
            </div>
            @empty
            <div class="text-center">
                <span class="material-icons-sharp">notifications_none</span>
                <p>Nenhuma notificação recente</p>
            </div>
            @endforelse
        </div>
    </div> -->
    <!-- End of Notifications -->
</main>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Configuração do gráfico
    const ctx = document.getElementById('reservationsChart');
    if (ctx) {
        const labels = JSON.parse(ctx.dataset.labels);
        const counts = JSON.parse(ctx.dataset.counts);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Reservas',
                    data: counts,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // Configuração do dialog de status
    document.addEventListener('DOMContentLoaded', function() {
        const statusDialog = document.getElementById('statusEmpresaDialog');
        if (!statusDialog) return;

        const closeButtons = document.querySelectorAll('.close-dialog, .btn-close-dialog');
        const empresaStatus = '{{ $empresa_status }}';

        // Abrir dialog se empresa estiver pendente ou rejeitada
        if (empresaStatus === 'pendente' || empresaStatus === 'rejeitada') {
            console.log('Status da empresa:', empresaStatus);
            statusDialog.showModal();

            // Desabilitar fechamento do modal se empresa não estiver ativa
            if (empresaStatus !== 'ativa') {
                statusDialog.addEventListener('click', (e) => {
                    if (e.target === statusDialog) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                });
            }
        }

        // Fechar dialog ao clicar nos botões apenas se empresa estiver ativa
        if (empresaStatus === 'ativa') {
            closeButtons.forEach(button => {
                button.addEventListener('click', () => {
                    statusDialog.close();
                });
            });

            // Fechar dialog ao clicar fora apenas se empresa estiver ativa
            statusDialog.addEventListener('click', (e) => {
                if (e.target === statusDialog) {
                    statusDialog.close();
                }
            });
        }
    });

    function openReservationModal(reservationId) {
        const modal = document.getElementById('reservationDetailsModal');
        modal.showModal();

        // Mostrar loading
        document.getElementById('reservationCliente').textContent = 'Carregando...';
        document.getElementById('reservationSalao').textContent = 'Carregando...';
        document.getElementById('reservationData').textContent = 'Carregando...';
        document.getElementById('reservationStatus').textContent = 'Carregando...';
        document.getElementById('reservationServicos').innerHTML = '<p>Carregando serviços...</p>';

        // Buscar detalhes da reserva
        fetch(`/admin/reservas/${reservationId}/detalhes`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erro ao carregar detalhes da reserva');
                }
                return response.json();
            })
            .then(data => {
                document.getElementById('reservationCliente').textContent = data.cliente_nome;
                document.getElementById('reservationSalao').textContent = data.salao_nome;
                document.getElementById('reservationData').textContent = data.data_formatada;
                document.getElementById('reservationStatus').textContent = data.status;
                
                // Renderizar serviços
                const servicosHtml = data.servicos.map(servico => `
                    <div class="servico-item">
                        <span class="nome">${servico.nome}</span>
                        <span class="preco">R$ ${servico.preco}</span>
                    </div>
                `).join('');
                
                document.getElementById('reservationServicos').innerHTML = servicosHtml || '<p>Nenhum serviço encontrado</p>';
            })
            .catch(error => {
                console.error('Erro:', error);
                showError('Erro ao carregar detalhes da reserva. Por favor, tente novamente.');
                modal.close();
            });
    }

    function closeReservationModal() {
        document.getElementById('reservationDetailsModal').close();
    }

    // Adicionar event listeners para os botões de visualização
    document.addEventListener('DOMContentLoaded', function() {
        const viewButtons = document.querySelectorAll('.view-reservation');
        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const reservationId = this.getAttribute('data-reservation-id');
                openReservationModal(reservationId);
            });
        });
    });
</script>
@endpush

@push('styles')
<style>
    .dashboard {
        padding: 2rem;
    }

    .analyse {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.6rem;
        margin-bottom: 2rem;
    }

    .analyse>div {
        background: var(--color-white);
        padding: 1.8rem;
        border-radius: var(--card-border-radius);
        margin-top: 1rem;
        box-shadow: var(--box-shadow);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .analyse>div:hover {
        box-shadow: none;
    }

    .analyse .status {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .analyse .status .info h3 {
        margin-bottom: 0.5rem;
        color: var(--color-dark-variant);
    }

    .analyse .status .info h1 {
        font-size: 2rem;
        color: var(--color-dark);
    }

    .analyse .progresss {
        position: relative;
        width: 92px;
        height: 92px;
        border-radius: 50%;
    }

    .analyse .progresss svg {
        width: 7rem;
        height: 7rem;
    }

    .analyse .progresss svg circle {
        fill: none;
        stroke-width: 10;
        stroke-linecap: round;
        transform: translate(5px, 5px);
    }

    .analyse .progresss .percentage {
        position: absolute;
        top: -3px;
        left: -1px;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        width: 100%;
    }

    .recent-orders {
        margin-top: 2rem;
        background: var(--color-white);
        padding: 1.8rem;
        border-radius: var(--card-border-radius);
        box-shadow: var(--box-shadow);
    }

    .recent-orders h2 {
        margin-bottom: 1rem;
        color: var(--color-dark);
    }

    .recent-orders table {
        width: 100%;
        border-collapse: collapse;
    }

    .recent-orders table th {
        text-align: center;
        padding: 1rem;
        color: var(--color-dark-variant);
        border-bottom: 1px solid var(--color-light);
    }

    .recent-orders table td {
        padding: 1rem;
        border-bottom: 1px solid var(--color-light);
    }

    .recent-orders table tr:last-child td {
        border-bottom: none;
    }

    .notifications {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .notification {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        background: var(--color-light);
        border-radius: var(--border-radius-1);
    }

    .notification .icon {
        background: var(--color-primary);
        padding: 0.5rem;
        border-radius: 50%;
        color: var(--color-white);
    }

    .notification .content h3 {
        margin-bottom: 0.5rem;
        color: var(--color-dark);
    }

    .notification .content p {
        color: var(--color-dark-variant);
        margin-bottom: 0.5rem;
    }

    .notification .content small {
        color: var(--color-info);
    }

    .admin-modal {
        padding: 0;
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        max-width: 600px;
        width: 90%;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        margin: 0;
    }

    .admin-modal::backdrop {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .status-dialog {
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

    .status-dialog::backdrop {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .dialog-content {
        padding: 2rem;
    }

    .dialog-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--color-light);
    }

    .dialog-header h2 {
        font-size: 1.75rem;
        color: var(--color-dark);
        font-weight: 600;
    }

    .close-dialog {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--color-dark-variant);
        padding: 0.5rem;
        border-radius: 50%;
        transition: background-color 0.2s;
    }

    .close-dialog:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .status-message {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 2rem;
        border-radius: 0.75rem;
        margin: 1rem 0;
    }

    .status-message.warning {
        background: #fff3cd;
        color: #856404;
        border: 2px solid #ffeeba;
    }

    .status-message.error {
        background: #f8d7da;
        color: #721c24;
        border: 2px solid #f5c6cb;
    }

    .status-message .material-icons-sharp {
        font-size: 4rem;
        margin-bottom: 1.5rem;
    }

    .status-message h3 {
        font-size: 1.5rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .status-message p {
        font-size: 1.1rem;
        line-height: 1.5;
        margin-bottom: 1rem;
    }

    .rejection-reason {
        margin-top: 1.5rem;
        padding: 1rem;
        background: rgba(0, 0, 0, 0.05);
        border-radius: 0.5rem;
        text-align: left;
        width: 100%;
    }

    .rejection-reason strong {
        display: block;
        margin-bottom: 0.5rem;
        color: #721c24;
    }

    .rejection-reason p {
        margin: 0;
        color: #721c24;
    }

    .dialog-footer {
        margin-top: 2rem;
        text-align: center;
        padding-top: 1rem;
        border-top: 1px solid var(--color-light);
    }

    .dialog-footer .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
    }

    .dialog-footer .btn-danger {
        background: var(--color-danger);
        color: white;
    }

    .dialog-footer .btn-danger:hover {
        background: #dc3545;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 768px) {
        .status-dialog {
            width: 95%;
            max-width: none;
        }

        .dialog-content {
            padding: 1.5rem;
        }

        .status-message {
            padding: 1.5rem;
        }

        .status-message .material-icons-sharp {
            font-size: 3rem;
        }

        .status-message h3 {
            font-size: 1.25rem;
        }

        .status-message p {
            font-size: 1rem;
        }
    }

    .warning-note {
        margin-top: 1rem;
        padding: 0.5rem;
        background: rgba(255, 193, 7, 0.1);
        border-left: 3px solid #ffc107;
        color: #856404;
        font-size: 0.9rem;
        border-radius: 0.25rem;
    }

    .recent-orders {
        background: var(--color-white);
        border-radius: var(--card-border-radius);
        padding: var(--card-padding);
        box-shadow: var(--box-shadow);
        transition: all 300ms ease;
    }

    .recent-orders:hover {
        box-shadow: none;
    }

    .recent-orders table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .recent-orders table th {
        text-align: left;
        padding: 1rem;
        font-weight: 600;
        color: var(--color-dark-variant);
        border-bottom: 1px solid var(--color-light);
    }

    .recent-orders table td {
        padding: 1rem;
        border-bottom: 1px solid var(--color-light);
    }

    .recent-orders table tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 2rem;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .status-badge.pendente {
        background: #fff3cd;
        color: #856404;
    }

    .status-badge.confirmada {
        background: #d4edda;
        color: #155724;
    }

    .status-badge.cancelada {
        background: #f8d7da;
        color: #721c24;
    }

    .text-center {
        text-align: center;
        padding: 2rem !important;
    }

    .text-center .material-icons-sharp {
        font-size: 2rem;
        color: var(--color-dark-variant);
        margin-bottom: 0.5rem;
    }

    .text-center p {
        color: var(--color-dark-variant);
        font-size: 0.9rem;
    }

    .show-all {
        display: block;
        text-align: center;
        margin-top: 1rem;
        color: var(--color-primary);
        font-weight: 500;
        text-decoration: none;
    }

    .show-all:hover {
        text-decoration: underline;
    }

    /* Modal de Reserva */
    .reservation-modal {
        padding: 0;
        border: none;
        border-radius: 1rem;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        max-width: 600px;
        width: 95%;
        background: #fefefe;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1000;
        overflow: hidden;
    }

    .reservation-modal::backdrop {
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(4px);
    }

    .reservation-modal .modal-header {
        background: var(--color-primary);
        color: var(--color-white);
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .reservation-modal .header-content {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .reservation-modal .header-content h3 {
        margin: 0;
        font-size: 1.25rem;
    }

    .reservation-modal .close-modal {
        background: none;
        border: none;
        color: inherit;
        font-size: 1.5rem;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .reservation-modal .close-modal:hover {
        transform: rotate(90deg);
    }

    .reservation-modal .modal-body {
        padding: 2rem;
    }

    .reservation-info {
        display: grid;
        gap: 1.5rem;
    }

    .info-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .info-group label {
        font-size: 0.9rem;
        color: var(--color-dark-variant);
        font-weight: 500;
    }

    .info-group p {
        margin: 0;
        font-size: 1.1rem;
        color: var(--color-dark);
    }

    .servicos-list {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .servico-item {
        background: var(--color-light);
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .servico-item .nome {
        font-weight: 500;
    }

    .servico-item .preco {
        color: var(--color-primary);
        font-weight: 600;
    }

    .reservation-modal .modal-footer {
        padding: 1rem 2rem;
        border-top: 1px solid var(--color-light);
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 768px) {
        .recent-orders {
            padding: 1rem;
        }

        .recent-orders table {
            font-size: 0.9rem;
        }

        .recent-orders table th,
        .recent-orders table td {
            padding: 0.75rem;
        }

        .reservation-modal .modal-body {
            padding: 1.5rem;
        }
    }
</style>
@endpush
@endsection