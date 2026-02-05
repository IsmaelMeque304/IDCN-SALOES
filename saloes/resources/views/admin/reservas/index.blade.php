@extends('layouts.app')

@section('title', 'Reservas - Administrador')

@section('content')
<main class="dashboard">
    <div class="page-header">
        <h1>Reservas</h1>
    </div>

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <div class="recent-orders">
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
                @forelse($reservas as $reserva)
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
</main>

@push('styles')
<style>
    .alert {
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 0.5rem;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .page-header {
        margin-bottom: 2rem;
    }

    .page-header h1 {
        color: var(--color-dark);
        font-size: 1.8rem;
    }

    .pagination {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
    }

    .pagination .pagination-item {
        margin: 0 0.5rem;
    }

    .pagination .pagination-link {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        background: var(--color-white);
        color: var(--color-dark);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .pagination .pagination-link:hover {
        background: var(--color-primary);
        color: var(--color-white);
    }

    .pagination .pagination-link.active {
        background: var(--color-primary);
        color: var(--color-white);
    }
</style>
@endpush

@push('scripts')
<script>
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
@endsection 