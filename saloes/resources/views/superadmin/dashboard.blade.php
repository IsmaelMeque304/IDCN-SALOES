@extends('layouts.app')

@section('title', 'Analytics')
@php use Illuminate\Support\Str; @endphp
@php
    function getUsuarioIcon($usuario) {
        if ($usuario->isSuperAdmin()) {
            return 'admin_panel_settings';
        } elseif ($usuario->isAdmin()) {
            return 'business';
        } else {
            return 'account_circle';
        }
    }
@endphp

@section('content')
<main>
    <h1>Analytics</h1>

    <!-- Analyses -->
    <div class="analyse">
        <div class="sales">
            <div class="status">
                <div class="info">
                    <h3>Total de Salões</h3>
                    <h1>{{ $totalSaloes }}</h1>
                </div>
                <div class="progresss">
                    <svg>
                        <circle cx="38" cy="38" r="36"></circle>
                    </svg>
                    <div class="percentage">
                        <p>+81%</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="visits">
            <div class="status">
                <div class="info">
                    <h3>Total de Empresas</h3>
                    <h1>{{ $totalEmpresas }}</h1>
                </div>
                <div class="progresss">
                    <svg>
                        <circle cx="38" cy="38" r="36"></circle>
                    </svg>
                    <div class="percentage">
                        <p>-48%</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="searches">
            <div class="status">
                <div class="info">
                    <h3>Total de Usuários</h3>
                    <h1>{{ $totalUsuarios }}</h1>
                </div>
                <div class="progresss">
                    <svg>
                        <circle cx="38" cy="38" r="36"></circle>
                    </svg>
                    <div class="percentage">
                        <p>+21%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End of Analyses -->

    <!-- New Users Section -->
    <div class="new-users">
        <h2>Novos Usuários</h2>
        <div class="user-list">
            @forelse($novosUsuarios as $usuario)
            <div class="user" onclick="openUserModal('{{ $usuario->id }}')" style="cursor: pointer;">
                <span class="material-icons-sharp">account_circle</span>
                <h2>{{ $usuario->nome }}</h2>
                <p>{{ $usuario->create_at->diffForHumans() }}</p>
            </div>
            @empty
            <div class="user">
                <span class="material-icons-sharp">person_off</span>
                <h2>Nenhum usuário</h2>
                <p>Nenhum usuário cadastrado</p>
            </div>
            @endforelse
        </div>
    </div>
    <!-- End of New Users Section -->

    <!-- Recent Orders -->
    <div class="recent-orders">
        <h2>Empresas Pendentes</h2>
        <table>
            <thead>
                <tr>
                    <th>Empresa</th>
                    <th>Email</th>
                    <th>Resumo</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($empresasPendentesLista as $empresa)
                <tr data-company-id="{{ $empresa->id }}">
                    <td>{{ $empresa->nome }}</td>
                    <td>{{ $empresa->administrador->email ?? 'Email não disponível' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($empresa->descricao, 30, '...') }}</td>
                    <td class="warning">Pendente</td>
                    <td>

                        <button type="button"
                            data-company-id="{{ $empresa->id }}"
                            class="btn-icon view-company"
                            title="Ver detalhes">
                            <span class="material-icons-sharp">visibility</span>
                        </button>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">
                        <span class="material-icons-sharp">inbox</span>
                        <p>Nenhuma empresa pendente no momento</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <a href="#">Mostrar Todas</a>
    </div>

    <!-- End of Recent Orders -->

</main>

<!-- Modal de Detalhes da Empresa -->
<dialog id="companyDetailsModal" class="admin-modal">
    <div class="modal-header">
        <div class="header-content">
            <span class="material-icons-sharp">store</span>
            <h3>Detalhes da Empresa</h3>
        </div>
    </div>
    <div class="modal-body">
        <div class="scrollable-content">
            <!-- Seção Detalhes da Empresa -->
            <div class="section-title">
                <span class="material-icons-sharp">business</span>
                <h4>Informações da Empresa</h4>
            </div>
            <!-- Agrupamento horizontal -->
            <div class="empresa-wrapper">
                <div class="form-group">
                    <label>
                        <span class="material-icons-sharp">badge</span>
                        Nome da Empresa
                    </label>
                    <p id="empresaNome" class="form-control-static">--</p>
                </div>

                <div class="form-group">
                    <label>
                        <span class="material-icons-sharp">calendar_today</span>
                        Data de Cadastro
                    </label>
                    <p id="cadastroDate" class="form-control-static">--/--/----</p>
                </div>
            </div>

            <!-- Descrição separada -->
            <div class="form-group descricao-wrapper">
                <label>
                    <span class="material-icons-sharp">description</span>
                    Descrição da Empresa
                </label>
                <p id="empresaDescricao" class="form-control-static descricao">--</p>

            </div>

            <!-- Seção Detalhes do Responsável -->
            <div class="section-title">
                <span class="material-icons-sharp">person</span>
                <h4>Informações do Responsável</h4>
            </div>
            <div class="responsavel-wrapper">
                <div class="form-group">
                    <label>
                        <span class="material-icons-sharp">person_outline</span>
                        Nome do Responsável
                    </label>
                    <p id="usuarioNome" class="form-control-static">--</p>
                </div>

                <div class="form-group">
                    <label>
                        <span class="material-icons-sharp">email</span>
                        Email
                    </label>
                    <p id="usuarioEmail" class="form-control-static">--</p>
                </div>

                <div class="form-group">
                    <label>
                        <span class="material-icons-sharp">phone</span>
                        Telefone
                    </label>
                    <p id="usuarioTelefone" class="form-control-static">--</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="openApproveModal()">
                    <span class="material-icons-sharp">check_circle</span>
                    Aprovar
                </button>
                <button type="button" class="btn btn-danger" onclick="openRejectModal()">
                    <span class="material-icons-sharp">cancel</span>
                    Rejeitar
                </button>
                <button type="button" class="btn btn-secondary" onclick="closeCompanyModal()">
                    <span class="material-icons-sharp">close</span>
                    Fechar
                </button>
            </div>
        </div>

</dialog>

<!-- Modal de Confirmação de Aprovação -->
<dialog id="approveModal" class="admin-modal">
    <div class="modal-header">
        <h3>Confirmar Aprovação</h3>
    </div>
    <div class="modal-body">
        <div class="confirmation-content">
            <div class="icon-status success">
                <span class="material-icons-sharp">check_circle</span>
            </div>
            <div class="confirmation-text">
                <h4>Aprovar Empresa</h4>
                <p>Você está prestes a aprovar esta empresa. Esta ação irá:</p>
                <ul>
                    <li>Ativar a conta da empresa</li>
                    <li>Permitir acesso ao sistema</li>
                    <li>Enviar email de confirmação</li>
                </ul>
                <p>Tem certeza que deseja continuar?</p>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeApproveModal()">
            <span class="material-icons-sharp">close</span>
            Cancelar
        </button>
        <button type="button" class="btn btn-success" onclick="confirmApprove()">
            <span class="material-icons-sharp">check_circle</span>
            Confirmar Aprovação
        </button>
    </div>
</dialog>

<!-- Modal de Confirmação de Rejeição -->
<dialog id="rejectModal" class="admin-modal">
    <div class="modal-header">
    </div>
    <div class="modal-body">
        <div class="confirmation-content">
            <div class="icon-status danger">
                <span class="material-icons-sharp">cancel</span>
            </div>
            <div class="confirmation-text">
                <h4>Rejeitar Empresa</h4>
                <p>Você está prestes a rejeitar esta empresa. Esta ação irá:</p>
                <ul>
                    <li>Desativar a conta da empresa</li>
                    <li>Enviar email de notificação</li>
                    <li>Mover para lista de rejeitados</li>
                </ul>
                <div class="form-group mt-4">
                    <label for="rejectReason">Motivo da Rejeição</label>
                    <textarea id="rejectReason" class="form-control" rows="3" placeholder="Descreva o motivo da rejeição..."></textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">
            <span class="material-icons-sharp">close</span>
            Cancelar
        </button>
        <button type="button" class="btn btn-danger" onclick="confirmReject()">
            <span class="material-icons-sharp">cancel</span>
            Confirmar Rejeição
        </button>
    </div>
</dialog>

<!-- Modal de Erro -->
<dialog id="errorModal" class="admin-modal">
    <div class="modal-header error-header">
        <h3>
            <span class="material-icons-sharp">error_outline</span>
            Erro
        </h3>
        <button type="button" class="close-modal" onclick="closeErrorModal()">
            <span class="material-icons-sharp">close</span>
        </button>
    </div>
    <div class="modal-body">
        <div class="error-content">
            <div class="icon-status danger">
                <span class="material-icons-sharp">warning</span>
            </div>
            <div class="error-message">
                <h4>Ocorreu um erro</h4>
                <p id="errorText">--</p>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeErrorModal()">
            <span class="material-icons-sharp">close</span>
            Fechar
        </button>
    </div>
</dialog>

<!-- Modal de Sucesso -->
<dialog id="successModal" class="admin-modal">
    <div class="modal-header success-header">
        <h3>
            <span class="material-icons-sharp">check_circle</span>
            Sucesso
        </h3>
        <button type="button" class="close-modal" onclick="closeSuccessModal()">
            <span class="material-icons-sharp">close</span>
        </button>
    </div>
    <div class="modal-body">
        <div class="success-content">
            <div class="icon-status success">
                <span class="material-icons-sharp">check_circle</span>
            </div>
            <div class="success-message">
                <h4>Operação Concluída</h4>
                <p id="successText">--</p>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-success" onclick="closeSuccessModal()">
            <span class="material-icons-sharp">check</span>
            OK
        </button>
    </div>
</dialog>

<!-- Modal de Detalhes do Usuário -->
<dialog id="userDetailsModal" class="user-profile-modal">
    <div class="user-profile-content">
        <div class="user-profile-header">
            <div class="user-profile-avatar">
                <span class="material-icons-sharp">account_circle</span>
            </div>
            <button type="button" class="user-profile-close" onclick="closeUserModal()">
                <span class="material-icons-sharp">close</span>
            </button>
        </div>
        <div class="user-profile-body">
            <div class="user-profile-title">
                <h2 id="userNome" class="user-profile-name">--</h2>
                <p id="userTipo" class="user-profile-role">--</p>
            </div>
            <div class="user-profile-details">
                <div class="user-profile-card">
                    <span class="material-icons-sharp">email</span>
                    <div class="user-profile-info">
                        <label>Email</label>
                        <p id="userEmail">--</p>
                    </div>
                </div>
                <div class="user-profile-card">
                    <span class="material-icons-sharp">phone</span>
                    <div class="user-profile-info">
                        <label>Telefone</label>
                        <p id="userTelefone">--</p>
                    </div>
                </div>
                <div class="user-profile-card">
                    <span class="material-icons-sharp">calendar_today</span>
                    <div class="user-profile-info">
                        <label>Data de Cadastro</label>
                        <p id="userCadastro">--</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</dialog>

@endsection

@push('scripts')
<script>
    let currentCompanyId = null;

    function showError(message) {
        const errorModal = document.getElementById('errorModal');
        document.getElementById('errorText').textContent = message;
        errorModal.showModal();
    }

    function closeErrorModal() {
        document.getElementById('errorModal').close();
    }

    function showSuccess(message) {
        const successModal = document.getElementById('successModal');
        document.getElementById('successText').textContent = message;
        successModal.showModal();
    }

    function closeSuccessModal() {
        document.getElementById('successModal').close();
    }

    // Atualizado para usar delegação de eventos
    document.addEventListener('DOMContentLoaded', function() {
        const table = document.querySelector('.recent-orders table');

        if (table) {
            table.addEventListener('click', function(e) {
                const viewButton = e.target.closest('.view-company');
                if (viewButton) {
                    const empresaId = viewButton.getAttribute('data-company-id');
                    console.log('Clicou no botão visualizar. ID:', empresaId);
                    if (empresaId) {
                        openCompanyModal(empresaId);
                    } else {
                        showError('ID da empresa não encontrado no botão');
                    }
                }
            });
        }
    });

    function openCompanyModal(empresaId) {
        console.log('Abrindo modal com ID:', empresaId);

        if (!empresaId) {
            showError('ID da empresa não encontrado. Por favor, tente novamente ou contate o suporte.');
            return;
        }

        currentCompanyId = empresaId;
        const modal = document.getElementById('companyDetailsModal');

        // Mostrar loading no modal
        modal.showModal();
        document.getElementById('empresaNome').textContent = 'Carregando...';
        document.getElementById('empresaDescricao').textContent = 'Carregando...';
        document.getElementById('usuarioNome').textContent = 'Carregando...';
        document.getElementById('usuarioEmail').textContent = 'Carregando...';
        document.getElementById('usuarioTelefone').textContent = 'Carregando...';
        document.getElementById('cadastroDate').textContent = 'Carregando...';

        fetch(`/superadmin/empresa/${empresaId}/detalhes`)
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Erro ao carregar detalhes da empresa');
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Dados recebidos:', data);
                document.getElementById('empresaNome').textContent = data.nome ?? '--';
                document.getElementById('empresaDescricao').textContent = data.descricao ?? '--';
                document.getElementById('usuarioNome').textContent = data.responsavel_nome ?? '--';
                document.getElementById('usuarioEmail').textContent = data.responsavel_email ?? '--';
                document.getElementById('usuarioTelefone').textContent = data.responsavel_telefone ?? '--';
                document.getElementById('cadastroDate').textContent = new Date(data.created_at).toLocaleDateString('pt-BR');
            })
            .catch(error => {
                console.error('Erro:', error);
                showError(error.message || 'Erro ao carregar detalhes da empresa. Por favor, tente novamente.');
                modal.close();
            });
    }

    function closeCompanyModal(preserveId = false) {
        const modal = document.getElementById('companyDetailsModal');
        modal.close();
        if (!preserveId) {
            currentCompanyId = null;
        }
    }


    function openApproveModal() {
        closeCompanyModal(true);
        document.getElementById('approveModal').showModal();
    }

    function closeApproveModal() {
        document.getElementById('approveModal').close();
    }

    function openRejectModal() {
        closeCompanyModal(true);
        document.getElementById('rejectModal').showModal();
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').close();
    }

    function confirmApprove() {
        const button = event.currentTarget;

        if (!currentCompanyId) {
            showError('ID da empresa não encontrado. Por favor, tente novamente ou contate o suporte.');
            closeApproveModal();
            return;
        }

        button.classList.add('loading');

        fetch(`/superadmin/empresa/${currentCompanyId}/aprovar`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Erro ao aprovar empresa');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const row = document.querySelector(`button[data-company-id="${currentCompanyId}"]`).closest('tr');
                    if (row) {
                        row.remove();
                    }
                    closeApproveModal();
                    showSuccess('Empresa aprovada com sucesso!');
                } else {
                    throw new Error(data.message || 'Erro ao aprovar empresa');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showError(error.message || 'Erro ao aprovar empresa. Por favor, tente novamente.');
            })
            .finally(() => {
                button.classList.remove('loading');
            });
    }

    function confirmReject() {
        const button = event.currentTarget;

        if (!currentCompanyId) {
            showError('ID da empresa não encontrado. Por favor, tente novamente ou contate o suporte.');
            closeRejectModal();
            return;
        }

        const reason = document.getElementById('rejectReason').value.trim();

        if (!reason) {
            showError('Por favor, informe o motivo da rejeição.');
            return;
        }

        button.classList.add('loading');

        fetch(`/superadmin/empresa/${currentCompanyId}/rejeitar`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    motivo: reason
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Erro ao rejeitar empresa');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const row = document.querySelector(`button[data-company-id="${currentCompanyId}"]`).closest('tr');
                    if (row) {
                        row.remove();
                    }
                    closeRejectModal();
                    showSuccess('Empresa rejeitada com sucesso!');
                } else {
                    throw new Error(data.message || 'Erro ao rejeitar empresa');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showError(error.message || 'Erro ao rejeitar empresa. Por favor, tente novamente.');
            })
            .finally(() => {
                button.classList.remove('loading');
            });
    }

    // Atualiza os botões no modal de detalhes
    document.querySelector('#companyDetailsModal .btn-success').onclick = openApproveModal;
    document.querySelector('#companyDetailsModal .btn-danger').onclick = openRejectModal;

    function openUserModal(userId) {
        const modal = document.getElementById('userDetailsModal');
        modal.showModal();

        // Mostrar loading
        document.getElementById('userNome').textContent = 'Carregando...';
        document.getElementById('userEmail').textContent = 'Carregando...';
        document.getElementById('userTelefone').textContent = 'Carregando...';
        document.getElementById('userCadastro').textContent = 'Carregando...';
        document.getElementById('userTipo').textContent = 'Carregando...';

        // Buscar detalhes do usuário
        fetch(`/superadmin/usuario/${userId}/detalhes`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erro ao carregar detalhes do usuário');
                }
                return response.json();
            })
            .then(data => {
                document.getElementById('userNome').textContent = data.nome ?? '--';
                document.getElementById('userEmail').textContent = data.email ?? '--';
                document.getElementById('userTelefone').textContent = data.telefone ?? '--';
                document.getElementById('userCadastro').textContent = new Date(data.created_at).toLocaleDateString('pt-BR');
                document.getElementById('userTipo').textContent = data.tipo_usuario ?? '--';
            })
            .catch(error => {
                console.error('Erro:', error);
                showError('Erro ao carregar detalhes do usuário. Por favor, tente novamente.');
                modal.close();
            });
    }

    function closeUserModal() {
        document.getElementById('userDetailsModal').close();
    }
</script>
@endpush

@push('styles')
<style>
    .admin-modal {
        padding: 0;
        border: none;
        border-radius: 1rem;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        max-width: 880px;
        /* 🔹 Largura aumentada */
        width: 95%;
        background: #fefefe;
        /* Cor de fundo mais clara e neutra */
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1000;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .admin-modal::backdrop {
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(4px);
    }

    .modal-header {
        background: var(--color-primary);
        color: var(--color-white);
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 1rem 1rem 0 0;
    }

    .modal-header h3 {
        font-size: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
    }

    .modal-body {
        padding: 1.2rem 2rem 2rem 2rem;
        max-height: 75vh;
        display: flex;
        flex-direction: column;
        overflow: auto;
    }

    .modal-body>*:first-child {
        margin-top: 0 !important;
    }
    .modal-header {
    margin-bottom: 0 !important;
}

.modal-body {
    margin-top: 0 !important;
}

    .modal-body .section-title:first-of-type {
        margin-top: 0.5rem !important;
    }


    .scrollable-content {
        overflow-y: auto;
        flex: 1;
        scroll-behavior: smooth;
    }

    /* Garante que a descrição longa não estoure */
    .form-control-static.descricao {
        grid-column: 1 / -1;
        background: #f5f7fa;
        border-left: 4px solid var(--color-primary);
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
        max-height: 150px;
        overflow-y: auto;
    }

    .close-modal {
        background: none;
        border: none;
        color: inherit;
        font-size: 1.5rem;
        cursor: pointer;
        transition: 0.3s ease;
        border-radius: 50%;
        padding: 0.3rem;
    }

    .close-modal:hover {
        background-color: rgba(255, 255, 255, 0.15);
        transform: rotate(90deg);
    }


    /* Garante que a descrição fique abaixo, sem interferir no grid */
    .descricao-wrapper {
        grid-column: 1 / -1;
        margin-top: 0.5rem;
    }

    .form-control-static.descricao {
        background: #f5f7fa;
        border-left: 4px solid var(--color-primary);
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
    }


    @media (max-width: 768px) {
        .modal-body {
            grid-template-columns: 1fr;
            padding: 1.5rem;
        }
    }

    .section-title {
        grid-column: 1 / -1;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--color-primary);
        margin-top: 1rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    /* Elevar a seção 'Informações do Responsável' */
    #companyDetailsModal .section-title:nth-of-type(2) {
        margin-top: 30.5rem;
        /* Menor margem acima */
    }

    /* Agrupar campos do responsável em linha */
    .responsavel-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        width: 100%;
        margin-top: 0.5rem;
    }

    .responsavel-wrapper .form-group {
        flex: 1 1 30%;
        min-width: 200px;
    }

    /* Agrupamento horizontal da empresa */
    .empresa-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        width: 100%;
        margin-top: 1rem;
    }

    .empresa-wrapper .form-group {
        flex: 1 1 45%;
        min-width: 220px;
    }

    /* A descrição da empresa aparece abaixo */
    .descricao-wrapper {
        margin-top: 1rem;
        grid-column: 1 / -1;
    }


    .form-group label {
        font-weight: 500;
        font-size: 0.95rem;
        color: var(--color-dark-variant);
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 0.4rem;
    }

    .form-group .form-control-static {
        padding: 0.9rem 1rem;
        background: var(--color-light);
        border-left: 4px solid var(--color-primary);
        border-radius: 0.6rem;
        color: var(--color-dark);
        font-size: 0.95rem;
    }

    .section-divider {
        grid-column: 1 / -1;
        height: 1px;
        background: rgba(0, 0, 0, 0.07);
        margin: 1.5rem 0;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.8rem;
        padding: 1.25rem 2rem;
        background: var(--color-white);
        position: sticky;
        bottom: 0;
        z-index: 10;
    }

    @media (max-width: 768px) {
        .modal-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 0.5rem;
        }
    }

    .btn {
        padding: 0.75rem 1.25rem;
        font-size: 0.95rem;
        font-weight: 500;
        border: none;
        border-radius: 0.75rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        transition: all 0.3s ease;
    }

    .btn-success {
        background: linear-gradient(to right, #1B9C85, #28c9a4);
        color: #fff;
    }

    .btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: var(--color-light);
        color: var(--color-primary);
        border: none;
        cursor: pointer;
        transition: 0.3s ease;
        vertical-align: middle;
        /* reforça alinhamento vertical */
    }


    .btn-icon:hover {
        background: var(--color-primary);
        color: white;
        transform: scale(1.05);
    }

    .btn-icon .material-icons-sharp {
        font-size: 1.25rem;
    }


    .btn-danger {
        background: linear-gradient(to right, #FF0060, #ff4b8b);
        color: #fff;
    }

    .btn-secondary {
        background: var(--color-dark-variant);
        color: #fff;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }

    .btn .material-icons-sharp {
        font-size: 1.2rem;
    }

    /* Dark mode opcional */
    @media (prefers-color-scheme: dark) {
        .admin-modal {
            background: #1e1e2f;
            color: #ddd;
        }

        .form-control-static {
            background: #2a2a3c;
            color: #fff;
            border-left-color: var(--color-primary);
        }

        .modal-footer {
            background: #1e1e2f;
        }

        .section-title {
            color: #7ec8e3;
        }

        .form-group label {
            color: #bbb;
        }
    }

    .form-group .material-icons-sharp {
        font-size: 1.25rem;
        color: var(--color-primary);
    }

    .form-control-static {
        padding: 1rem;
        background: var(--color-light);
        border-radius: 0.75rem;
        color: var(--color-dark);
        margin: 0;
        font-size: 1rem;
        line-height: 1.5;
    }

    .section-divider {
        height: 1px;
        background: var(--color-light);
        margin: 2rem 0;
    }

    .modal-footer {
        padding: 1.5rem;
        border-top: 1px solid var(--color-light);
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        background: var(--color-white);
        border-radius: 0 0 1rem 1rem;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        font-size: 1rem;
        font-weight: 500;
    }

    .btn-success {
        background: var(--color-success);
        color: var(--color-white);
    }

    .btn-danger {
        background: var(--color-danger);
        color: var(--color-white);
    }

    .btn-secondary {
        background: var(--color-dark-variant);
        color: var(--color-white);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn .material-icons-sharp {
        font-size: 1.25rem;
    }

    @media (max-width: 768px) {
        .admin-modal {
            width: 95%;
            max-width: none;
        }

        .modal-body {
            padding: 1.5rem;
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

    .confirmation-content {
        text-align: center;
        padding: 1rem;
    }

    .icon-status {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .icon-status.success {
        background: rgba(27, 156, 133, 0.1);
        color: var(--color-success);
    }

    .icon-status.danger {
        background: rgba(255, 0, 96, 0.1);
        color: var(--color-danger);
    }

    .icon-status .material-icons-sharp {
        font-size: 2.5rem;
    }

    .confirmation-text {
        margin-top: 1rem;
    }

    .confirmation-text h4 {
        color: var(--color-dark);
        margin-bottom: 1rem;
        font-size: 1.2rem;
    }

    .confirmation-text p {
        color: var(--color-dark-variant);
        margin-bottom: 1rem;
    }

    .confirmation-text ul {
        text-align: left;
        margin: 1rem 0;
        padding-left: 1.5rem;
        color: var(--color-dark-variant);
    }

    .confirmation-text ul li {
        margin-bottom: 0.5rem;
        list-style-type: disc;
    }

    .mt-4 {
        margin-top: 1.5rem;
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

    .loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .loading::after {
        content: "";
        display: inline-block;
        width: 1rem;
        height: 1rem;
        border: 2px solid #fff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
        margin-left: 0.5rem;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .error-header {
        background: var(--color-danger);
        color: var(--color-white);
    }

    .error-header .close-modal {
        color: var(--color-white);
    }

    .error-content {
        text-align: center;
        padding: 2rem 1rem;
    }

    .error-message {
        margin-top: 1.5rem;
    }

    .error-message h4 {
        color: var(--color-danger);
        margin-bottom: 1rem;
        font-size: 1.2rem;
    }

    .error-message p {
        color: var(--color-dark);
        font-size: 1rem;
        line-height: 1.5;
    }

    .success-header {
        background: var(--color-success);
        color: var(--color-white);
    }

    .success-header .close-modal {
        color: var(--color-white);
    }

    .success-content {
        text-align: center;
        padding: 2rem 1rem;
    }

    .success-message {
        margin-top: 1.5rem;
    }

    .success-message h4 {
        color: var(--color-success);
        margin-bottom: 1rem;
        font-size: 1.2rem;
    }

    .success-message p {
        color: var(--color-dark);
        font-size: 1rem;
        line-height: 1.5;
    }

    /* Estilo atualizado da visualização de campo estático */
    .form-control-static {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 1rem;
        background: #f0f2f5;
        border-left: 4px solid var(--color-primary);
        border-radius: 0.75rem;
        font-size: 1rem;
        color: var(--color-dark);
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .form-group label {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--color-dark-variant);
        margin-bottom: 0.3rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .section-title {
        margin-top: 2rem;
        font-size: 1.1rem;
        color: var(--color-primary);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    @media (max-width: 768px) {
        .form-control-static {
            font-size: 0.95rem;
            padding: 0.8rem;
        }

        .modal-body {
            padding: 1.5rem;
            gap: 1rem;
        }
    }

    .user-profile-modal {
        padding: 0;
        border: none;
        border-radius: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        max-width: 480px;
        width: 95%;
        background: #fff;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        overflow: hidden;
    }

    .user-profile-modal::backdrop {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .user-profile-content {
        position: relative;
    }

    .user-profile-header {
        background: linear-gradient(135deg, #6c9bcf, #4a90e2);
        padding: 2.5rem 2rem;
        text-align: center;
        position: relative;
    }

    .user-profile-avatar {
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 4px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .user-profile-avatar .material-icons-sharp {
        font-size: 60px;
        color: white;
    }

    .user-profile-close {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .user-profile-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .user-profile-body {
        padding: 2rem;
    }

    .user-profile-title {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .user-profile-name {
        font-size: 1.75rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
    }

    .user-profile-role {
        color: #6c9bcf;
        font-size: 1rem;
        margin: 0.5rem 0 0;
        font-weight: 500;
    }

    .user-profile-details {
        display: grid;
        gap: 1.5rem;
    }

    .user-profile-card {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
        background: #f8fafc;
        border-radius: 16px;
        transition: all 0.3s ease;
        border: 1px solid rgba(108, 155, 207, 0.1);
    }

    .user-profile-card:hover {
        background: #f1f5f9;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .user-profile-card .material-icons-sharp {
        color: #6c9bcf;
        font-size: 1.75rem;
        padding: 0.75rem;
        background: rgba(108, 155, 207, 0.1);
        border-radius: 12px;
    }

    .user-profile-info {
        flex: 1;
    }

    .user-profile-info label {
        display: block;
        font-size: 0.875rem;
        color: #64748b;
        margin-bottom: 0.25rem;
        font-weight: 500;
    }

    .user-profile-info p {
        margin: 0;
        font-size: 1.125rem;
        color: #1e293b;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .user-profile-modal {
            width: 90%;
        }

        .user-profile-header {
            padding: 2rem 1.5rem;
        }

        .user-profile-avatar {
            width: 100px;
            height: 100px;
        }

        .user-profile-avatar .material-icons-sharp {
            font-size: 50px;
        }

        .user-profile-body {
            padding: 1.5rem;
        }

        .user-profile-name {
            font-size: 1.5rem;
        }

        .user-profile-card {
            padding: 1rem;
        }
    }
</style>
@endpush