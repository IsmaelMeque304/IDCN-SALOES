@extends('layouts.auth')

@section('title', 'Cadastro')

@section('content')
<div class="auth-container">
    <div class="form-box">
        <h2>Criar Conta</h2>
        <form id="formCadastro" class="formulario-auth" autocomplete="off">
            <!-- SEÇÃO DE DADOS PESSOAIS -->
            <div class="form-section">
                <h3>Informações Pessoais</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" class="form-control" required autofocus>
                        <small class="error-message"></small>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" class="form-control" required autocomplete="new-email">
                        <small class="error-message"></small>
                    </div>
                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input type="text" id="telefone" name="telefone" class="form-control" required placeholder="+258">
                        <small class="error-message"></small>
                    </div>
                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="password" class="form-control" required autocomplete="new-password">
                        <small class="error-message"></small>
                    </div>
                </div>
            </div>

            <!-- TIPO DE CONTA -->
            <div class="form-group">
                <label for="tipo_conta">Tipo de Conta</label>
                <select id="tipo_conta" name="tipo_conta" class="form-control" required>
                    <option value="cliente">Cliente</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>

            <!-- Resumo da Empresa -->
            <div id="resumo-empresa" class="empresa-resumo" style="display: none;">
                <div class="empresa-header">
                    <h4>Dados da Empresa</h4>
                    <button type="button" class="btn-edit-empresa" id="editarEmpresa">
                        <span class="material-icons-sharp">edit</span>
                    </button>
                </div>
                <div class="empresa-info">
                    <p class="empresa-nome"><strong>Nome:</strong> <span id="resumo-nome"></span></p>
                    <p class="empresa-descricao"><strong>Descrição:</strong> <span id="resumo-descricao"></span></p>
                </div>
            </div>

            <!-- MODAL CAMPOS ADMIN -->
            <dialog id="modal-admin" class="admin-modal">
                <div class="modal-header">
                    <h3>Informações da Empresa</h3>
                    <button type="button" class="close-modal" id="fecharModalAdmin">
                        <span class="material-icons-sharp">close</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nome_empresa">Nome da Empresa</label>
                        <input type="text" id="nome_empresa" name="nome_empresa" class="form-control">
                        <small class="error-message"></small>
                    </div>

                    <div class="form-group">
                        <label for="descricao_empresa">Descrição da Empresa</label>
                        <textarea id="descricao_empresa" name="descricao_empresa" class="form-control" rows="4"></textarea>
                        <small class="error-message"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="salvarEmpresa">
                        <span class="material-icons-sharp">save</span>
                        Salvar
                    </button>
                    <button type="button" class="btn btn-secondary" id="cancelarEmpresa">
                        <span class="material-icons-sharp">close</span>
                        Cancelar
                    </button>
                </div>
            </dialog>

            <!-- AÇÕES -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="btnSubmit">
                    <span class="material-icons-sharp">person_add</span>
                    Criar Conta
                </button>
                <a href="{{ route('login') }}" class="btn btn-secondary">
                    <span class="material-icons-sharp">arrow_back</span>
                    Voltar ao Login
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Notificação -->
<dialog id="notificationModal" class="notification-modal">
    <div class="notification-content">
        <div class="notification-header">
            <span class="notification-icon"></span>
            <h3 class="notification-title"></h3>
            <button type="button" class="close-notification">
                <span class="material-icons-sharp">close</span>
            </button>
        </div>
        <div class="notification-body">
            <p class="notification-message"></p>
        </div>
        <div class="notification-footer">
            <button type="button" class="btn btn-primary notification-action">OK</button>
        </div>
    </div>
</dialog>

@endsection

@push('styles')
<style>
    :root {
        --primary-color: #e6a756;
        --secondary-color: #092143e6;
        --accent-color: #ffd700;
        --text-color: #333;
        --light-gray: #f8f9fa;
        --dark-gray: #343a40;
        --white: #fff;
        --shadow: 0 4px 12px rgba(0,0,0,0.1);
        --transition: all 0.3s ease;
        --gradient: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        --background-color: #f8f9fa;
        --card-bg: #fff;
        --border-color: #e0e0e0;
        --shadow-color: rgba(0, 0, 0, 0.1);
        --color-danger: #FF0060;
        --color-success: #1B9C85;
        --color-warning: #F7D060;
        --color-info-dark: #9c27b0;
        --border-radius-1: 12px;
        --card-border-radius: 18px;
        --box-shadow: 0 8px 32px rgba(156, 39, 176, 0.10);
    }

    .auth-container {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
        padding: 4rem 2rem;
        background: var(--background-color);
        overflow-y: auto;
    }

    .form-box {
        background: var(--card-bg);
        padding: 2.5rem 2rem;
        border-radius: var(--card-border-radius);
        box-shadow: var(--box-shadow);
        width: 100%;
        max-width: 900px;
        border: 1px solid var(--border-color);
    }

    .form-box h2 {
        color: var(--secondary-color);
        margin-bottom: 2rem;
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        letter-spacing: -1px;
    }

    .form-section {
        margin-bottom: 2rem;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-1);
        padding: 1.2rem 1rem;
        background: var(--light-gray);
    }

    .form-section h3 {
        font-size: 1.2rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .formulario-auth {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }

    @media screen and (max-width: 992px) {
        .form-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media screen and (max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        position: relative;
    }

    .form-group label {
        color: var(--secondary-color);
        font-weight: 500;
    }

    .form-control {
        padding: 0.8rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: var(--border-radius-1);
        font-size: 1rem;
        background: var(--light-gray);
        color: var(--text-color);
        transition: var(--transition);
        box-shadow: 0 1px 2px 0 var(--shadow-color) inset;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px #fa8c16;
        outline: none;
        background: var(--white);
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.85rem;
        display: none;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
        flex-wrap: wrap;
    }

    .btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1.6rem;
        border-radius: var(--border-radius-1);
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        border: none;
        flex: 1;
        justify-content: center;
        font-size: 1rem;
    }

    .btn-primary {
        background: var(--gradient);
        color: var(--white);
        box-shadow: 0 2px 8px 0 var(--shadow-color);
    }

    .btn-primary:hover {
        background: linear-gradient(90deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        transform: translateY(-2px);
        filter: brightness(1.05);
    }

    .btn-secondary {
        background: var(--light-gray);
        color: var(--secondary-color);
        text-decoration: none;
        border: 1.5px solid var(--secondary-color);
    }

    .btn-secondary:hover {
        background: var(--secondary-color);
        color: var(--white);
        transform: translateY(-2px);
    }

    .admin-modal {
        border: none;
        border-radius: var(--card-border-radius);
        padding: 0;
        max-width: 500px;
        width: 90%;
        box-shadow: var(--box-shadow);
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        margin: 0;
        background: var(--card-bg);
    }

    .admin-modal::backdrop {
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(3px);
    }

    .modal-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        margin: 0;
        color: var(--secondary-color);
        font-size: 1.2rem;
    }

    .close-modal {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--dark-gray);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem;
        border-radius: 50%;
        transition: var(--transition);
    }

    .close-modal:hover {
        background-color: var(--light-gray);
        color: var(--primary-color);
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
    }

    /* Quando o modal está aberto */
    body.modal-open {
        overflow: hidden;
    }

    /* Estilos para o resumo da empresa */
    .empresa-resumo {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-1);
        padding: 1rem;
        margin-top: 1rem;
        transition: var(--transition);
    }

    .empresa-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.8rem;
    }

    .empresa-header h4 {
        color: var(--primary-color);
        margin: 0;
        font-size: 1rem;
    }

    .btn-edit-empresa {
        background: none;
        border: none;
        color: var(--dark-gray);
        cursor: pointer;
        padding: 0.4rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }

    .btn-edit-empresa:hover {
        background: var(--light-gray);
        color: var(--primary-color);
        transform: rotate(15deg);
    }

    .empresa-info {
        font-size: 0.95rem;
        color: var(--dark-gray);
    }

    .empresa-info p {
        margin: 0.5rem 0;
    }

    .empresa-info strong {
        color: var(--secondary-color);
    }

    .empresa-nome {
        font-weight: 500;
    }

    .empresa-descricao {
        line-height: 1.4;
    }

    /* Estilos para campos com erro */
    .form-control.error {
        border-color: var(--color-danger);
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.85rem;
        margin-top: 0.3rem;
        display: none;
    }

    /* Estilo para botão desabilitado */
    .btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    /* Estilos do Modal de Notificação */
    .notification-modal {
        border: none;
        padding: 0;
        max-width: 400px;
        width: 90%;
        border-radius: var(--card-border-radius);
        box-shadow: var(--box-shadow);
        background: var(--card-bg);
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1000;
    }

    .notification-modal::backdrop {
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(3px);
    }

    .notification-content {
        position: relative;
    }

    .notification-header {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .notification-icon {
        font-size: 1.8rem;
    }

    .notification-icon.success {
        color: var(--color-success);
    }

    .notification-icon.error {
        color: var(--color-danger);
    }

    .notification-icon.warning {
        color: var(--color-warning);
    }

    .notification-title {
        flex: 1;
        margin: 0;
        font-size: 1.2rem;
        color: var(--secondary-color);
    }

    .close-notification {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--dark-gray);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem;
        border-radius: 50%;
        transition: var(--transition);
    }

    .close-notification:hover {
        background-color: var(--light-gray);
        color: var(--primary-color);
        transform: rotate(90deg);
    }

    .notification-body {
        padding: 1.5rem;
        text-align: center;
    }

    .notification-message {
        margin: 0;
        color: var(--dark-gray);
        line-height: 1.5;
        font-size: 1rem;
    }

    .notification-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: center;
    }

    .notification-modal.success .notification-header {
        background: linear-gradient(135deg, var(--color-success) 0%, #1B9C85 100%);
    }

    .notification-modal.error .notification-header {
        background: linear-gradient(135deg, var(--color-danger) 0%, #FF0060 100%);
    }

    .notification-modal.warning .notification-header {
        background: linear-gradient(135deg, var(--color-warning) 0%, #F7D060 100%);
    }

    .notification-modal.success .notification-title,
    .notification-modal.error .notification-title,
    .notification-modal.warning .notification-title,
    .notification-modal.success .close-notification,
    .notification-modal.error .close-notification,
    .notification-modal.warning .close-notification {
        color: white;
    }

    @keyframes modalSlideIn {
        from {
            transform: translate(-50%, -60%);
            opacity: 0;
        }

        to {
            transform: translate(-50%, -50%);
            opacity: 1;
        }
    }

    .notification-modal[open] {
        animation: modalSlideIn 0.3s ease-out;
    }

    select.form-control {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background: rgba(255,255,255,0.85) url('data:image/svg+xml;utf8,<svg fill="%239c27b0" height="28" viewBox="0 0 24 24" width="28" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>') no-repeat right 1.2rem center/1.5em;
        border: 2px solid transparent;
        border-radius: 16px;
        padding: 1rem 3rem 1rem 1.2rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: #fa8c16;
        box-shadow: 0 4px 24px 0 #fa8c16;
        transition: border 0.25s, box-shadow 0.25s, background 0.25s;
        outline: none;
        cursor: pointer;
        margin-bottom: 0.5rem;
    }

    select.form-control:focus {
        border: 2px solid #fa8c16;;
        background: #fff url('data:image/svg+xml;utf8,<svg fill="%23ff69b4" height="28" viewBox="0 0 24 24" width="28" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>') no-repeat right 1.2rem center/1.5em;
        box-shadow: 0 8px 32px 0 #fa8c16;
        color: #fa8c16;
    }

    select.form-control option {
        color: #333;
        background: #fff;
        font-weight: 500;
        font-size: 1rem;
        border-radius: 0;
    }

    select.form-control:active, select.form-control:focus-visible {
        background-color: #fff;
    }

    select.form-control::-ms-expand {
        display: none;
    }

    @keyframes shake {
        0% { transform: translate(-50%, -50%) translateX(0); }
        20% { transform: translate(-50%, -50%) translateX(-10px); }
        40% { transform: translate(-50%, -50%) translateX(10px); }
        60% { transform: translate(-50%, -50%) translateX(-8px); }
        80% { transform: translate(-50%, -50%) translateX(8px); }
        100% { transform: translate(-50%, -50%) translateX(0); }
    }
    .shake {
        animation: shake 0.4s cubic-bezier(.36,.07,.19,.97) both;
        border: 2px solid #ff69b4 !important;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formCadastro');
        const tipoConta = document.getElementById('tipo_conta');
        const modalAdmin = document.getElementById('modal-admin');
        const nomeEmpresa = document.getElementById('nome_empresa');
        const descricaoEmpresa = document.getElementById('descricao_empresa');
        const fecharModalAdmin = document.getElementById('fecharModalAdmin');
        const salvarEmpresa = document.getElementById('salvarEmpresa');
        const cancelarEmpresa = document.getElementById('cancelarEmpresa');
        const resumoEmpresa = document.getElementById('resumo-empresa');
        const resumoNome = document.getElementById('resumo-nome');
        const resumoDescricao = document.getElementById('resumo-descricao');
        const editarEmpresa = document.getElementById('editarEmpresa');
        const btnSubmit = document.getElementById('btnSubmit');
        

        function closeModal(limparDados = true) {
            // Evita erro caso o dialog ainda não esteja aberto
            if (modalAdmin && modalAdmin.open) {
                modalAdmin.close();
            }
            document.body.classList.remove('modal-open');

            if (limparDados) {
                tipoConta.value = 'cliente';
                nomeEmpresa.value = '';
                descricaoEmpresa.value = '';
                resumoEmpresa.style.display = 'none';
            }
        }

        function abrirModal() {
            if (!modalAdmin) return;
            modalAdmin.showModal();
            document.body.classList.add('modal-open');
        }

        tipoConta.addEventListener('change', function() {
            const isAdmin = this.value === 'admin';
            if (isAdmin) {
                abrirModal();
            } else {
                closeModal();
            }
            nomeEmpresa.required = isAdmin;
            descricaoEmpresa.required = isAdmin;
        });

        fecharModalAdmin.addEventListener('click', () => closeModal());
        cancelarEmpresa.addEventListener('click', () => closeModal());

        // Editar empresa
        editarEmpresa.addEventListener('click', function() {
            abrirModal();
        });

        salvarEmpresa.addEventListener('click', function() {
            if (nomeEmpresa.value.trim() && descricaoEmpresa.value.trim()) {
                // Atualiza o resumo
                resumoNome.textContent = nomeEmpresa.value;
                resumoDescricao.textContent = descricaoEmpresa.value;
                resumoEmpresa.style.display = 'block';

                // Fecha o modal sem limpar os dados
                closeModal(false);
            } else {
                alert('Por favor, preencha todos os campos da empresa.');
            }
        });

        // Fechar modal ao clicar fora: agora só anima
        modalAdmin.addEventListener('click', function(event) {
            if (event.target === modalAdmin) {
                modalAdmin.classList.remove('shake');
                void modalAdmin.offsetWidth; // reflow para reiniciar animação
                modalAdmin.classList.add('shake');
                setTimeout(() => modalAdmin.classList.remove('shake'), 500);
            }
        });

        const telefone = document.getElementById('telefone');
        
        // Função para formatar o número
        function formatarNumero(valor) {
            let numero = valor.replace(/\D/g, '');
            if (numero.startsWith('258')) {
                numero = numero.slice(3);
            }
            numero = numero.slice(0, 9); // Limita a 9 dígitos
            if (numero.length === 9) {
                return `+258 ${numero.slice(0, 2)} ${numero.slice(2, 5)} ${numero.slice(5)}`;
            }
            return `+258 ${numero}`;
        }

        telefone.addEventListener('input', function(e) {
            this.value = formatarNumero(this.value);
        });

        telefone.addEventListener('blur', function() {
            this.value = formatarNumero(this.value);
        });

        telefone.addEventListener('paste', function(e) {
            e.preventDefault();
            const texto = e.clipboardData.getData('text');
            this.value = formatarNumero(texto);
        });

        telefone.addEventListener('beforeinput', function(e) {
            const raw = telefone.value.replace(/\D/g, '');
            let digits = raw.startsWith('258') ? raw.slice(3) : raw;

            // Permitir apagamentos
            if (e.inputType === 'deleteContentBackward' || e.inputType === 'deleteContentForward') return;

            // Bloquear se exceder 9 dígitos
            if (digits.length >= 9 && e.data && /\d/.test(e.data)) {
                e.preventDefault();
            }
        
        });

        // Tradução/normalização de mensagens (evita ReferenceError caso não exista)
        function traduzirMensagemErro(campo, mensagem) {
            // Pode personalizar depois por campo; por enquanto, retorna a mensagem original.
            return mensagem;
        }

        // Função para mostrar mensagens de erro
        function showError(field, message) {
            const errorElement = field.nextElementSibling;
            if (errorElement && errorElement.classList.contains('error-message')) {
                const campo = field.name || field.id;
                const mensagemFinal = traduzirMensagemErro(campo, message);
                errorElement.textContent = mensagemFinal;
                errorElement.style.display = 'block';
                field.classList.add('error');
            }
        }


        // Função para limpar erros
        function clearErrors() {
            document.querySelectorAll('.error-message').forEach(error => {
                error.style.display = 'none';
            });
            document.querySelectorAll('.form-control').forEach(field => {
                field.classList.remove('error');
            });
        }

        // Função para validar o formulário
        function validateForm(data) {
            let isValid = true;
            clearErrors();

            // Validar nome
            if (!data.nome || data.nome.length < 3) {
                showError(document.getElementById('nome'), 'Nome deve ter pelo menos 3 caracteres');
                isValid = false;
            }

            // Validar email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!data.email || !emailRegex.test(data.email)) {
                showError(document.getElementById('email'), 'Email inválido');
                isValid = false;
            }

            // Validar telefone
            if (!data.telefone || data.telefone.replace(/\D/g, '').length < 9) {
                showError(document.getElementById('telefone'), 'Telefone inválido');
                isValid = false;
            }

            // Validar senha
            const senhaInput = document.getElementById('senha');
            if (!data.password || data.password.length < 6) {
                showError(senhaInput, 'Senha deve ter pelo menos 6 caracteres');
                isValid = false;
            } else if (data.password.length > 20) {
                showError(senhaInput, 'A senha deve ter no máximo 20 caracteres');
                isValid = false;
            }

            // Validar campos da empresa se for admin
            if (data.tipo_conta === 'admin') {
                if (!data.nome_empresa || data.nome_empresa.length < 3) {
                    showError(document.getElementById('nome_empresa'), 'Nome da empresa é obrigatório');
                    isValid = false;
                }
                if (!data.descricao_empresa || data.descricao_empresa.length < 10) {
                    showError(document.getElementById('descricao_empresa'), 'Descrição deve ter pelo menos 10 caracteres');
                    isValid = false;
                }
            }

            return isValid;
        }

        // Função para lidar com a resposta da API
        async function handleApiResponse(response) {
            const data = await response.json();

            if (response.ok) {
                return data;
            }

            if (response.status === 422) {
                // Erros de validação do servidor
                if (data.errors) {
                    // Captura campos comuns com mensagens específicas
                    if (data.errors.email) {
                        showNotification({
                            type: 'error',
                            title: 'Email Já Cadastrado',
                            message: 'Este email já está em uso. Por favor, tente outro.'
                        });
                    }

                    if (data.errors.telefone) {
                        showNotification({
                            type: 'error',
                            title: 'Telefone Já Registrado',
                            message: 'Este número de telefone já está vinculado a outro usuário.'
                        });
                    }

                    if (data.errors.nome_empresa) {
                        showNotification({
                            type: 'error',
                            title: 'Empresa Já Cadastrada',
                            message: 'Uma empresa com este nome já existe no sistema.'
                        });
                    }

                    // Exibe os erros diretamente nos campos também
                    Object.keys(data.errors).forEach(key => {
                        const field = document.getElementById(key);
                        if (field) {
                            showError(field, data.errors[key][0]);
                        }
                    });

                    showNotification({
                        type: 'error',
                        title: 'Dados Inválidos',
                        message: 'Corrija os campos em destaque e tente novamente.'
                    });

                    throw new Error('Erro de validação');
                }

                showNotification({
                    type: 'error',
                    title: 'Dados Inválidos',
                    message: 'Por favor, verifique os campos destacados e tente novamente.'
                });
                throw new Error('Dados inválidos');
            }

            if (response.status === 409) {
                // Conflito - exemplo: email já existe
                showNotification({
                    type: 'error',
                    title: 'Email Já Cadastrado',
                    message: 'Este email já está em uso. Por favor, tente outro email ou faça login.'
                });
                throw new Error('Email já cadastrado');
            }

            if (response.status === 500) {
                showNotification({
                    type: 'error',
                    title: 'Erro no Servidor',
                    message: 'Desculpe, ocorreu um erro interno. Por favor, tente novamente mais tarde.'
                });
                throw new Error('Erro interno do servidor');
            }

            showNotification({
                type: 'error',
                title: 'Erro',
                message: data.message || 'Ocorreu um erro ao processar sua solicitação. Por favor, tente novamente.'
            });
            throw new Error(data.message || 'Ocorreu um erro ao processar o cadastro');
        }

        // Função para mostrar notificação
        function showNotification({
            type = 'success',
            title,
            message,
            action = null
        }) {
            const modal = document.getElementById('notificationModal');
            if (!modal) {
                // Fallback simples caso o modal não esteja presente por algum motivo
                alert(`${title}\n\n${message}`);
                return;
            }
            const notificationIcon = modal.querySelector('.notification-icon');
            const notificationTitle = modal.querySelector('.notification-title');
            const notificationMessage = modal.querySelector('.notification-message');
            const actionButton = modal.querySelector('.notification-action');

            // Limpa classes anteriores
            modal.classList.remove('success', 'error', 'warning');
            modal.classList.add(type);

            // Define o ícone baseado no tipo
            let icon = 'check_circle';
            if (type === 'error') icon = 'error';
            if (type === 'warning') icon = 'warning';
            notificationIcon.innerHTML = `<span class="material-icons-sharp">${icon}</span>`;

            // Define título e mensagem
            notificationTitle.textContent = title;
            notificationMessage.textContent = message;

            // Configura o botão de ação
            if (action) {
                actionButton.textContent = action.text || 'OK';
                actionButton.onclick = () => {
                    modal.close();
                    if (action.callback) action.callback();
                };
            } else {
                actionButton.textContent = 'OK';
                actionButton.onclick = () => modal.close();
            }

            // Fecha modal ao clicar fora
            modal.addEventListener('click', (e) => {
                if (e.target === modal) modal.close();
            });

            // Fecha modal ao clicar no X
            modal.querySelector('.close-notification').onclick = () => modal.close();

            // Mostra o modal
            modal.showModal();
        }

        // Atualiza o código de submissão do formulário para usar o novo modal
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            clearErrors();

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            if (data.tipo_conta !== 'admin') {
                delete data.nome_empresa;
                delete data.descricao_empresa;
            }

            // Se for admin e os dados da empresa não foram preenchidos, abre o modal e avisa.
            if (data.tipo_conta === 'admin') {
                const nomeOk = (data.nome_empresa || '').trim().length >= 3;
                const descOk = (data.descricao_empresa || '').trim().length >= 10;
                if (!nomeOk || !descOk) {
                    abrirModal();
                    showNotification({
                        type: 'warning',
                        title: 'Dados da Empresa',
                        message: 'Para criar conta de Administrador, preencha o Nome e a Descrição da empresa e clique em "Salvar".'
                    });
                    return;
                }
            }

            if (!validateForm(data)) {
                showNotification({
                    type: 'error',
                    title: 'Dados Inválidos',
                    message: 'Corrija os campos em destaque e tente novamente.'
                });
                return;
            }

            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="material-icons-sharp">hourglass_empty</span> Processando...';

            try {
                const response = await fetch('/api/registrar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });

                const result = await handleApiResponse(response);

                if (result.access_token) {
                    localStorage.setItem('access_token', result.access_token);

                    showNotification({
                        type: 'success',
                        title: 'Cadastro Realizado!',
                        message: 'Seu cadastro foi concluído com sucesso!',
                        action: {
                            text: 'Continuar',
                            callback: () => {
                                window.location.href = data.tipo_conta === 'admin' ?
                                    '/admin/dashboard' :
                                    '/cliente/home';
                            }
                        }
                    });
                }
            } catch (error) {
                console.error('Erro:', error);
                showNotification({
                    type: 'error',
                    title: 'Erro ao cadastrar',
                    message: error?.message || 'Ocorreu um erro ao processar o cadastro. Tente novamente.'
                });
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<span class="material-icons-sharp">person_add</span> Criar Conta';
            }
        });
    });
</script>
@endpush