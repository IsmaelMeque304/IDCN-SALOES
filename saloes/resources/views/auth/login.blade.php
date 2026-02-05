<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Salões</title>
    <link rel="icon" type="image/x-icon" href="https://ideconmz.com/home/assets/img/idecon_logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #e6a756 0%, #092143e6 100%);
        }
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        .btn-hover:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }
        .modal-content {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            width: 90%;
            max-width: 400px;
        }

        button{
            background-color:#e6a756 !important;
            
        }
        button:hover{
            background-color:#092143e6 !important;
        }

    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Lado Esquerdo - Imagem de Fundo -->
        <div class="hidden md:flex md:w-1/2 gradient-bg items-center justify-center p-12">
            <div class="text-center text-white max-w-md">
                <img src="{{ asset('images/idecon_logo.png') }}" alt="Logo" class="h-24 w-auto mx-auto mb-8">
                <h2 class="text-4xl font-bold mb-4">Bem-vindo ao Portal Salões</h2>
                <p class="text-lg opacity-90">Gerencie seu salão de beleza de forma simples e eficiente</p>
            </div>
        </div>

        <!-- Lado Direito - Formulário de Login -->
        <div class="w-full md:w-1/2 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                <!-- Logo Mobile -->
                <div class="md:hidden flex justify-center mb-8">
                    <img src="{{ asset('images/idecon_logo.png') }}" alt="Logo" class="h-16 w-auto">
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-900">
                            Bem-vindo de volta!
                        </h2>
                        <p class="mt-2 text-sm text-gray-600">
                            Entre com suas credenciais para acessar sua conta
                        </p>
                    </div>

                    <form id="formLogin" class="space-y-6" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="material-icons-sharp text-gray-400">email</span>
                                    </div>
                                    <input id="email" name="email" type="email" autocomplete="email" required 
                                        class="appearance-none block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm input-focus" 
                                        placeholder="seu@email.com">
                                    <small class="error-message text-red-600 text-xs mt-1"></small>
                                </div>
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="material-icons-sharp text-gray-400">lock</span>
                                    </div>
                                    <input id="password" name="password" type="password" autocomplete="current-password" required 
                                        class="appearance-none block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm input-focus" 
                                        placeholder="••••••••">
                                    <small class="error-message text-red-600 text-xs mt-1"></small>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="remember-me" name="remember" type="checkbox" 
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="remember-me" class="ml-2 block text-sm text-gray-900">
                                    Lembrar-me
                                </label>
                            </div>

                            <div class="text-sm">
                                <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors duration-200">
                                    Esqueceu sua senha?
                                </a>
                            </div>
                        </div>

                        <div>
                            <button type="submit" id="btnSubmit"
                                class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 btn-hover">
                                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                    <span class="material-icons-sharp">login</span>
                                </span>
                                Entrar
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="text-sm text-gray-600">
                                Não tem uma conta? 
                                <a href="{{ route('auth.cadastro') }}" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors duration-200">
                                    Cadastre-se
                                </a>
                            </p>
                            <br>
                            <a href="https://saloes.ideconmz.com" class="btn btn-outline-primary">
                                 <span class="material-icons-sharp" style="color:#092143e6">arrow_back</span> Voltar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Notificação -->
    <div id="notificationModal" class="modal">
        <div class="modal-content">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <span id="notificationIcon" class="material-icons-sharp text-2xl"></span>
                    <h3 id="notificationTitle" class="text-lg font-semibold text-gray-900"></h3>
                </div>
                <button type="button" class="text-gray-400 hover:text-gray-500" onclick="closeNotification()">
                    <span class="material-icons-sharp">close</span>
                </button>
            </div>
            <p id="notificationMessage" class="text-gray-600 mb-6"></p>
            <div class="flex justify-end">
                <button type="button" id="notificationAction" 
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200">
                    OK
                </button>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Sistema de login inicializado');
        
        // Limpar qualquer token existente ao carregar a página
        localStorage.removeItem('access_token');
        sessionStorage.removeItem('access_token');
        
        const form = document.getElementById('formLogin');
        const btnSubmit = document.getElementById('btnSubmit');
        const notificationModal = document.getElementById('notificationModal');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        if (!form || !btnSubmit || !notificationModal || !csrfToken) {
            console.error('Erro: Elementos do formulário não encontrados');
            return;
        }

        // Função para mostrar notificação
        function showNotification({ type = 'success', title, message, action = null }) {
            const icon = document.getElementById('notificationIcon');
            const titleEl = document.getElementById('notificationTitle');
            const messageEl = document.getElementById('notificationMessage');
            const actionBtn = document.getElementById('notificationAction');
            
            let iconName = 'check_circle';
            let iconColor = 'text-green-500';
            if (type === 'error') {
                iconName = 'error';
                iconColor = 'text-red-500';
            } else if (type === 'warning') {
                iconName = 'warning';
                iconColor = 'text-yellow-500';
            }
            
            icon.className = `material-icons-sharp text-2xl ${iconColor}`;
            icon.textContent = iconName;
            
            titleEl.textContent = title;
            messageEl.textContent = message;

            if (action) {
                actionBtn.textContent = action.text || 'OK';
                actionBtn.onclick = () => {
                    closeNotification();
                    if (action.callback) action.callback();
                };
            } else {
                actionBtn.textContent = 'OK';
                actionBtn.onclick = closeNotification;
            }

            notificationModal.style.display = 'block';
        }

        function closeNotification() {
            notificationModal.style.display = 'none';
        }

        // Função para limpar erros
        function clearErrors() {
            document.querySelectorAll('.error-message').forEach(error => {
                error.textContent = '';
            });
            document.querySelectorAll('input').forEach(field => {
                field.classList.remove('border-red-500');
            });
        }

        // Função para mostrar erro em um campo
        function showError(field, message) {
            if (!field) return;
            
            const errorElement = field.parentElement.querySelector('.error-message');
            if (errorElement) {
                errorElement.textContent = message;
                field.classList.add('border-red-500');
            }
        }

        // Função para validar o formulário
        function validateForm(data) {
            let isValid = true;
            clearErrors();

            // Validar email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const emailField = document.getElementById('email');
            if (!data.email || !emailRegex.test(data.email)) {
                showError(emailField, 'Email inválido');
                isValid = false;
            }

            // Validar senha
            const passwordField = document.getElementById('password');
            if (!data.password || data.password.length < 6) {
                showError(passwordField, 'Senha deve ter pelo menos 6 caracteres');
                isValid = false;
            }

            return isValid;
        }

        // Event listener para o envio do formulário
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            clearErrors();

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            if (!validateForm(data)) {
                return;
            }

            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="material-icons-sharp animate-spin">hourglass_empty</span> Processando...';

            try {
                // Limpar tokens anteriores
                localStorage.removeItem('access_token');
                sessionStorage.removeItem('access_token');

                // Fazer login
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        email: data.email,
                        password: data.password,
                        _token: csrfToken
                    })
                });

                const result = await response.json();
                console.log('Resposta do servidor:', result);

                if (response.ok) {
                    if (!result.access_token) {
                        throw new Error('Token não recebido do servidor');
                    }

                    // Salvar token em múltiplos lugares para garantir persistência
                    const token = result.access_token;
                    localStorage.setItem('access_token', token);
                    sessionStorage.setItem('access_token', token);
                    
                    // Redirecionar para o dashboard com o token
                    if (result.redirect_url) {
                        window.location.href = result.redirect_url + '?token=' + token;
                    } else {
                        window.location.href = '/dashboard?token=' + token;
                    }
                } else {
                    if (response.status === 422) {
                        // Erros de validação
                        if (result.errors) {
                            Object.keys(result.errors).forEach(key => {
                                const field = document.getElementById(key);
                                if (field) {
                                    showError(field, result.errors[key][0]);
                                }
                            });
                        }
                    } else if (response.status === 401) {
                        showNotification({
                            type: 'error',
                            title: 'Credenciais Inválidas',
                            message: result.message || 'Email ou senha incorretos. Por favor, tente novamente.'
                        });
                    } else {
                        showNotification({
                            type: 'error',
                            title: 'Erro',
                            message: result.message || 'Ocorreu um erro ao fazer login. Por favor, tente novamente.'
                        });
                    }
                }
            } catch (error) {
                console.error('Erro ao processar login:', error);
                showNotification({
                    type: 'error',
                    title: 'Erro',
                    message: error.message || 'Ocorreu um erro ao processar o login. Por favor, tente novamente.'
                });
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<span class="material-icons-sharp">login</span> Entrar';
            }
        });

        // Adiciona evento de clique ao botão de fechar do modal
        document.querySelector('#notificationModal button[onclick="closeNotification()"]').addEventListener('click', closeNotification);
    });
    </script>
</body>
</html> 