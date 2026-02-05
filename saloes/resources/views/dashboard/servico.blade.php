<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    <link rel="stylesheet" href="../../app.css">
    <link rel="stylesheet" href="servico.css">
    

    <title>Gestão de Serviços | Dashboard</title>
</head>

<body>
    <div class="container">
        <!-- Sidebar Section -->
        <aside>
            <div class="toggle">
                <div class="logo">
                    <img src="../../images/logo1.png">
                    <h2><span class="danger">Admin</span></h2>
                </div>
                <div class="close" id="close-btn">
                    <span class="material-icons-sharp">close</span>
                </div>
            </div>

            <div class="sidebar">
                <a href="../../index.html">
                    <span class="material-icons-sharp">
                        dashboard
                    </span>
                    <h3>Principal</h3>
                </a>
                <a href="saloes.html">
                    <span class="material-icons-sharp">store</span>
                    <h3>Salões</h3>
                </a>
                <a href="#" class="active">
                    <span class="material-icons-sharp">miscellaneous_services</span>
                    <h3>Serviços</h3>
                </a>
                <a href="#">
                    <span class="material-icons-sharp">event</span>
                    <h3>Reservas</h3>
                </a>
                <a href="#">
                    <span class="material-icons-sharp">
                        logout
                    </span>
                    <h3>Sair</h3>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main>
            <div class="header">
                <h1>Gestão de Serviços</h1>
                <button class="btn-primary" id="btn-adicionar-servico">
                    <span class="material-icons-sharp">add</span>
                    Adicionar Serviço
                </button>
            </div>

            <div class="recent-orders">
                <div class="tabela-wrapper">
                    <table class="tabela-fixa">
                        <thead>
                            <tr>
                                <th>Nome do Serviço</th>
                                <th>Descrição</th>
                                <th>Preço</th>
                                <th>Salão</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="tabela-servicos">
                            <!-- Preenchido via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        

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
                        <p>Hey, <b>Admin</b></p>
                        <small class="text-muted">Administrador</small>
                    </div>
                    <div class="profile-photo">
                        <img src="../../images/profile-1.jpg">
                    </div>
                </div>
            </div>

            <div class="user-profile">
                <div class="logo">
                    <img src="../../images/logo1.png">
                    <h2>SALAO DE BELEZA</h2>
                    <p>Desenvolvido por: IDCON</p>
                </div>
            </div>

            <div class="reminders">
                <div class="header">
                    <h2>Reservas Recentes</h2>
                    <div class="header-actions">
                        <span class="material-icons-sharp">
                            event_note
                        </span>
                        <button class="btn-refresh" title="Atualizar">
                            <span class="material-icons-sharp">refresh</span>
                        </button>
                    </div>
                </div>

                <div class="reservas-container">
                    <div class="reserva-card">
                        <div class="reserva-header">
                            <div class="cliente-info">
                                <div class="avatar">
                                    <span class="material-icons-sharp">person</span>
                                </div>
                                <div class="info">
                                    <h3>Maria Silva</h3>
                                    <span class="status-badge confirmada">Confirmada</span>
                                </div>
                            </div>
                            <button class="btn-more">
                                <span class="material-icons-sharp">more_vert</span>
                            </button>
                        </div>
                        <div class="reserva-details">
                            <div class="detail-item">
                                <span class="material-icons-sharp">schedule</span>
                                <span>14:00 - 15:00</span>
                            </div>
                            <div class="detail-item">
                                <span class="material-icons-sharp">content_cut</span>
                                <span>Corte Feminino</span>
                            </div>
                            <div class="detail-item">
                                <span class="material-icons-sharp">payments</span>
                                <span>R$ 80,00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Adicionar/Editar Serviço -->
        <div class="modal" id="modal-servico">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 id="modal-titulo">Adicionar Novo Serviço</h2>
                    <span class="close-modal material-icons-sharp">close</span>
                </div>
                <div class="modal-body">
                    <form id="form-servico" class="formulario-servico">
                        <div class="form-section">
                            <h3>Informações do Serviço</h3>
                            <div class="form-group">
                                <label for="nome">Nome do Serviço</label>
                                <input type="text" id="nome" name="nome" placeholder="Ex: Corte Feminino" required>
                            </div>

                            <div class="form-group">
                                <label for="descricao">Descrição do Serviço</label>
                                <textarea id="descricao" name="descricao" rows="3" placeholder="Descreva o serviço em detalhes"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="duracao">Duração (minutos)</label>
                                <input type="number" id="duracao" name="duracao" placeholder="Ex: 45" required>
                            </div>

                            <div class="form-group">
                                <label for="preco">Preço (R$)</label>
                                <input type="number" id="preco" name="preco" step="0.01" placeholder="Ex: 80.00" required>
                            </div>

                            <div class="form-group">
                                <label for="categoria">Categoria</label>
                                <select id="categoria" name="categoria" required>
                                    <option value="">Selecione uma categoria</option>
                                    <option value="corte">Corte</option>
                                    <option value="coloring">Coloração</option>
                                    <option value="tratamento">Tratamento</option>
                                    <option value="barba">Barba</option>
                                    <option value="manicure">Manicure</option>
                                    <option value="pedicure">Pedicure</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="salao">Salão</label>
                                <select id="salao" name="salao" required>
                                    <option value="">Selecione um salão</option>
                                    <!-- Preenchido via JavaScript -->
                                </select>
                            </div>
                        </div>

                        <!-- Seção de Fotos -->
                        <div class="form-group">
                            <label>Fotos do Serviço</label>
                            <div class="upload-area" id="upload-area">
                                <div class="upload-prompt">
                                    <span class="material-icons-sharp">cloud_upload</span>
                                    <p>Arraste e solte fotos aqui ou</p>
                                    <label for="fotos" class="btn-secondary">Selecionar Fotos</label>
                                    <input type="file" id="fotos" name="fotos" multiple accept="image/*" style="display: none;">
                                </div>
                                <div class="preview-container" id="preview-container">
                                    <!-- Preview das imagens será adicionado aqui via JavaScript -->
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn-secondary" id="btn-cancelar">Cancelar</button>
                            <button type="submit" class="btn-primary">Salvar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <!-- Modal de Confirmação para Exclusão -->
    <div class="modal" id="modal-confirmar-exclusao">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Confirmar Exclusão</h2>
                <span class="close-modal material-icons-sharp" id="btn-fechar-confirmacao">close</span>
            </div>
            <div class="formulario-servico">
                <p>Tem certeza que deseja excluir este serviço?</p>
                <div class="form-actions">
                    <button type="button" class="btn-secondary" id="btn-cancelar-exclusao">
                        <span class="material-icons-sharp">close</span>
                        Cancelar
                    </button>
                    <button type="button" class="btn-danger" id="btn-confirmar-exclusao">
                        <span class="material-icons-sharp">delete</span>
                        Sim, excluir
                    </button>                    
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Detalhes da Reserva -->
    <div class="modal" id="modal-detalhes-reserva">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detalhes da Reserva</h2>
                <span class="close-modal material-icons-sharp">close</span>
            </div>
            <div class="reserva-detalhes">
                <div class="cliente-info">
                    <div class="avatar">
                        <span class="material-icons-sharp">person</span>
                    </div>
                    <div class="info">
                        <h3 id="detalhes-nome">Maria Silva</h3>
                        <span class="status-badge" id="detalhes-status">Confirmada</span>
                    </div>
                </div>

                <div class="detalhes-grid">
                    <div class="detalhe-item">
                        <span class="material-icons-sharp">schedule</span>
                        <div class="detalhe-info">
                            <h4>Horário</h4>
                            <p id="detalhes-horario">14:00 - 15:00</p>
                        </div>
                    </div>
                    <div class="detalhe-item">
                        <span class="material-icons-sharp">content_cut</span>
                        <div class="detalhe-info">
                            <h4>Serviço</h4>
                            <p id="detalhes-servico">Corte Feminino</p>
                        </div>
                    </div>
                    <div class="detalhe-item">
                        <span class="material-icons-sharp">payments</span>
                        <div class="detalhe-info">
                            <h4>Valor</h4>
                            <p id="detalhes-valor">R$ 80,00</p>
                        </div>
                    </div>
                    <div class="detalhe-item">
                        <span class="material-icons-sharp">phone</span>
                        <div class="detalhe-info">
                            <h4>Telefone</h4>
                            <p id="detalhes-telefone">(11) 99999-9999</p>
                        </div>
                    </div>
                </div>

                <div class="observacoes">
                    <h4>Observações</h4>
                    <p id="detalhes-observacoes">Cliente solicitou corte com franja assimétrica.</p>
                </div>

                <div class="acoes-reserva">
                    <button class="btn-secondary" id="btn-cancelar-reserva">
                        <span class="material-icons-sharp">close</span>
                        Cancelar Reserva
                    </button>
                    <button class="btn-primary" id="btn-confirmar-reserva">
                        <span class="material-icons-sharp">check</span>
                        Confirmar Reserva
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Notificação -->
    <div class="modal" id="modal-notificacao">
        <div class="modal-content notificacao-content">
            <div class="notificacao-header">
                <span class="material-icons-sharp notificacao-icon">check_circle</span>
                <h2 id="notificacao-titulo">Sucesso</h2>
            </div>
            <div class="notificacao-body">
                <p id="notificacao-mensagem">Operação realizada com sucesso!</p>
            </div>
            <div class="notificacao-footer">
                <button class="btn-primary" id="btn-fechar-notificacao">
                    <span class="material-icons-sharp">check</span>
                    OK
                </button>
            </div>
        </div>
    </div>

    </div>
    <script src="../../app.js"></script>
    <script src="servico.js"></script>
</body>

</html>