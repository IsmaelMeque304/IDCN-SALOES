@extends('layouts.app')

@section('title', 'Gestão de Serviços')

@section('content')
<main class="dashboard">
    <div class="page-header">
        <h1>Gestão de Serviços</h1>
        <div class="header-actions">
            <button type="button" class="btn btn-primary" onclick="openModal()">
                <span class="material-icons-sharp">add</span>
                Novo Serviço
            </button>
        </div>
    </div>

    <!-- Modal de Cadastro de Serviço -->
    <dialog id="servico-modal-add" class="servico-admin-modal">
        <div class="servico-modal-content">
            <div class="servico-modal-header">
                <h2>Adicionar Serviço</h2>
                <button type="button" class="servico-modal-close" onclick="closeModal()">
                    <span class="material-icons-sharp">close</span>
                </button>
            </div>
            <form action="{{ route('admin.servicos.store') }}" method="POST" enctype="multipart/form-data" class="servico-modal-form" id="servico-modal-add-form">
                @csrf
                <div class="servico-modal-body">
                    <!-- Seção de Informações Básicas -->
                    <div class="servico-modal-form-section">
                        <h3><span class="material-icons-sharp">info</span> Informações do Serviço</h3>
                        <div class="servico-modal-form-grid">
                            <div class="form-group">
                                <label for="servico-modal-add-nome">Nome do Serviço</label>
                                <input type="text" id="servico-modal-add-nome" name="nome" class="form-control @error('nome') is-invalid @enderror" required>
                                @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="servico-modal-add-duracao">Duração (minutos)</label>
                                <input type="number" id="servico-modal-add-duracao" name="duracao" class="form-control @error('duracao') is-invalid @enderror" required>
                                @error('duracao')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="servico-modal-add-preco">Preço (R$)</label>
                                <input type="number" id="servico-modal-add-preco" name="preco" step="0.01" class="form-control @error('preco') is-invalid @enderror" required>
                                @error('preco')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="servico-modal-add-salao_id">Salão</label>
                                <select id="servico-modal-add-salao_id" name="salao_id" class="form-control @error('salao_id') is-invalid @enderror" required>
                                    <option value="">Selecione um salão</option>
                                    @foreach($saloes as $salao)
                                    <option value="{{ $salao->id }}">{{ $salao->nome }}</option>
                                    @endforeach
                                </select>
                                @error('salao_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="servico-modal-add-descricao">Descrição do Serviço</label>
                            <textarea id="servico-modal-add-descricao" name="descricao" rows="3" class="form-control @error('descricao') is-invalid @enderror"></textarea>
                            @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <!-- Seção de Fotos -->
                    <div class="servico-modal-form-section">
                        <h3><span class="material-icons-sharp">photo_library</span> Fotos do Serviço</h3>
                        <div class="form-group">
                            <div class="servico-modal-upload-area" id="servico-modal-add-upload-area">
                                <span class="material-icons-sharp upload-cloud-icon">cloud_upload</span>
                                <p class="upload-text">Arraste e solte fotos aqui ou</p>
                                <button type="button" class="btn btn-upload upload-btn" onclick="document.getElementById('servico-modal-add-fotos').click()">Selecionar Fotos</button>
                                <input type="file" id="servico-modal-add-fotos" name="fotos[]" multiple accept="image/*" style="display: none;">
                            </div>
                            <div class="servico-modal-preview-container" id="servico-modal-add-preview-container"></div>
                            <input type="hidden" name="imagem_destaque" id="servico-modal-add-imagem_destaque">
                        </div>
                    </div>
                </div>
                <div class="servico-modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </dialog>

    <div class="recent-orders">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nome do Serviço</th>
                        <th>Salão</th>
                        <th>Duração</th>
                        <th>Preço</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($servicos as $servico)
                    <tr>
                        <td>
                            <div class="servico-info">
                                <div class="servico-detalhes">
                                    <h4>{{ $servico->nome }}</h4>
                                    <p>{{ Str::limit($servico->descricao, 50) }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="salao-info">
                                <span class="material-icons-sharp">store</span>
                                {{ $servico->salao->nome }}
                            </div>
                        </td>
                        <td>
                            <div class="duracao-info">
                                <span class="material-icons-sharp">schedule</span>
                                {{ $servico->duracao }} min
                            </div>
                        </td>
                        <td>
                            <div class="preco-info">
                                <!-- <span class="material-icons-sharp">attach_money</span> -->
                                {{ number_format($servico->preco, 2, ',', '.') }} MT
                            </div>
                        </td>
                        <td>
                            <div class="servico-actions">
                                <button type="button" class="btn-edit" onclick="viewServico('{{ $servico->id }}')" title="Editar">
                                    <span class="material-icons-sharp">edit</span>
                                </button>
                                <button type="button" class="btn-delete" onclick="deleteServico('{{ $servico->id }}')" title="Excluir">
                                    <span class="material-icons-sharp">delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            <div class="empty-state">
                                <span class="material-icons-sharp">inbox</span>
                                <p>Nenhum serviço cadastrado</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- <div class="pagination">
            {{ $servicos->links() }}
        </div> -->
    </div>
</main>

<!-- Modal de Visualização de Serviço -->
<dialog id="servico-modal-view" class="servico-admin-modal">
    <div class="servico-modal-content">
        <div class="servico-modal-header">
            <h2>Detalhes do Serviço</h2>
            <button type="button" class="servico-modal-close" onclick="closeViewModal()">
                <span class="material-icons-sharp">close</span>
            </button>
        </div>
        <form id="servico-modal-view-form" action="" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="servico-modal-body">
                <!-- Seção de Informações Básicas -->
                <div class="servico-modal-form-section">
                    <h3>
                        <span class="material-icons-sharp">info</span>
                        Informações do Serviço
                    </h3>
                    <div class="servico-modal-form-grid">
                        <div class="form-group">
                            <label for="viewNome">Nome do Serviço</label>
                            <input type="text" id="viewNome" name="nome" class="form-control view-mode" required>
                        </div>
                        <div class="form-group">
                            <label for="viewDuracao">Duração (minutos)</label>
                            <input type="number" id="viewDuracao" name="duracao" class="form-control view-mode" required>
                        </div>
                        <div class="form-group">
                            <label for="viewPreco">Preço (MT)</label>
                            <input type="number" id="viewPreco" name="preco" step="0.01" class="form-control view-mode" required>
                        </div>
                        <div class="form-group">
                            <label for="viewSalao">Salão</label>
                            <select id="viewSalao" name="salao_id" class="form-control view-mode" required>
                                @foreach($saloes as $salao)
                                <option value="{{ $salao->id }}">{{ $salao->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="viewDescricao">Descrição do Serviço</label>
                        <textarea id="viewDescricao" name="descricao" rows="3" class="form-control view-mode" required></textarea>
                    </div>
                </div>
                <!-- Seção de Fotos -->
                <div class="servico-modal-form-section">
                    <h3>
                        <span class="material-icons-sharp">photo_library</span>
                        Fotos do Serviço
                    </h3>
                    <div class="servico-modal-upload-area view-mode" id="view-upload-area" style="display: none;">
                        <span class="material-icons-sharp">cloud_upload</span>
                        <p>Arraste e solte fotos aqui ou</p>
                        <button type="button" class="btn btn-upload" onclick="document.getElementById('view-fotos').click()">Selecionar Fotos</button>
                        <input type="file" id="view-fotos" name="fotos[]" multiple accept="image/*" style="display: none;">
                    </div>
                    <div class="servico-modal-preview-container" id="view-preview-container">
                        <!-- As fotos serão carregadas dinamicamente aqui -->
                    </div>
                    <input type="hidden" name="imagem_destaque" id="view-imagem-destaque">
                </div>
            </div>
            <div class="servico-modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeViewModal()">
                    <span class="material-icons-sharp">close</span> Fechar
                </button>
                <button type="button" class="btn btn-primary" id="btnEditServico" onclick="toggleEditMode()">
                    <span class="material-icons-sharp">edit</span> Editar
                </button>
                <button type="button" class="btn btn-success" id="btnSaveServico" onclick="saveServico()" style="display: none;">
                    <span class="material-icons-sharp">save</span> Salvar
                </button>
            </div>
        </form>
    </div>
</dialog>

<!-- Modal de Edição -->
<dialog id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Serviço</h2>
            <button type="button" class="close-modal" onclick="closeEditModal()">
                <span class="material-icons-sharp">close</span>
            </button>
        </div>
        <div class="modal-body">
            <!-- O conteúdo será carregado dinamicamente -->
        </div>
    </div>
</dialog>

<!-- Modal de Erro -->
<dialog id="errorModal" class="modal">
    <div class="modal-content">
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
    </div>
</dialog>

<!-- Modal de Sucesso -->
<dialog id="successModal" class="modal">
    <div class="modal-content">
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
                    <span class="material-icons-sharp">check</span>
                </div>
                <div class="success-message">
                    <h4>Operação realizada com sucesso!</h4>
                    <p id="successText">--</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="closeSuccessModal()">
                <span class="material-icons-sharp">check</span>
                OK
            </button>
        </div>
    </div>
</dialog>

<!-- Modal de Informação -->
<dialog id="infoModal" class="modal">
    <div class="modal-content">
        <div class="modal-header" id="infoModalHeader">
            <h3>
                <span class="material-icons-sharp" id="infoModalIcon">info</span>
                <span id="infoModalTitle">Informação</span>
            </h3>
            <button type="button" class="close-modal" onclick="closeInfoModal()">
                <span class="material-icons-sharp">close</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="info-content">
                <div class="icon-status" id="infoModalIconStatus">
                    <span class="material-icons-sharp" id="infoModalStatusIcon">info</span>
                </div>
                <div class="info-message">
                    <h4 id="infoModalMessageTitle">Título da Mensagem</h4>
                    <p id="infoModalMessage">Conteúdo da mensagem aqui.</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeInfoModal()">
                <span class="material-icons-sharp">close</span>
                Fechar
            </button>
            <button type="button" class="btn btn-primary" id="infoModalActionButton" onclick="infoModalAction()" style="display: none;">
                <span class="material-icons-sharp" id="infoModalActionIcon">check</span>
                <span id="infoModalActionText">Confirmar</span>
            </button>
        </div>
    </div>
</dialog>

<script>
    let currentServicoId = null;

    function openModal() {
        const modal = document.getElementById('servico-modal-add');
        modal.showModal();
        // Limpar previews e fotos selecionadas ao abrir
        const previewContainer = document.getElementById('servico-modal-add-preview-container');
        if (previewContainer) previewContainer.innerHTML = '';
        fotosSelecionadas = [];
        // Garantir que o evento change está sempre ativo
        const fotosInput = document.getElementById('servico-modal-add-fotos');
        if (fotosInput) {
            fotosInput.onchange = function(e) {
                handleFiles(e.target.files);
            };
        }
    }

    function closeModal() {
        const modal = document.getElementById('servico-modal-add');
        modal.close();
    }

    function viewServico(id) {
        currentServicoId = id;
        const modal = document.getElementById('servico-modal-view');
        const modalBody = document.querySelector('#servico-modal-view .servico-modal-body');
        const form = document.getElementById('servico-modal-view-form');

        // Set form action
        form.action = `/admin/servicos/${id}`;

        // Show loading state while preserving structure
        const infoSection = modalBody.querySelector('.servico-modal-form-section');
        if (infoSection) {
            infoSection.style.display = 'none';
        }

        const loadingHtml = `
        <div class="loading-state">
            <span class="material-icons-sharp spinning">refresh</span>
            <p>Carregando dados do serviço...</p>
        </div>
    `;

        const loadingDiv = document.createElement('div');
        loadingDiv.innerHTML = loadingHtml;
        modalBody.appendChild(loadingDiv);

        modal.showModal();

        // Get CSRF token
        const token = document.querySelector('meta[name="csrf-token"]').content;

        fetch(`/admin/servicos/${id}`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Erro ao carregar dados do serviço');
                    });
                }
                return response.json();
            })
            .then(data => {
                // Remove loading div
                loadingDiv.remove();

                // Show info section
                if (infoSection) {
                    infoSection.style.display = 'block';
                }

                // Update content
                document.getElementById('viewNome').value = data.nome;
                document.getElementById('viewDescricao').value = data.descricao || '';
                document.getElementById('viewDuracao').value = data.duracao;
                document.getElementById('viewPreco').value = data.preco;
                document.getElementById('viewSalao').value = data.salao_id;

                // Carregar e exibir as fotos
                const previewContainer = document.getElementById('view-preview-container');
                previewContainer.innerHTML = ''; // Limpa o container

                if (data.imagens && data.imagens.length > 0) {
                    data.imagens.forEach((imagem, index) => {
                        const previewItem = document.createElement('div');
                        previewItem.className = `preview-item ${imagem.destaque ? 'destaque' : ''}`;
                        previewItem.dataset.id = imagem.id;

                        const img = document.createElement('img');
                        img.src = imagem.imagem_url;
                        img.alt = `Foto ${index + 1} do serviço`;

                        const actions = document.createElement('div');
                        actions.className = 'actions';
                        actions.style.display = 'none'; // Inicialmente oculto

                        const btnDestaque = document.createElement('button');
                        btnDestaque.className = 'btn-destaque';
                        btnDestaque.innerHTML = '<span class="material-icons-sharp">star</span>';
                        btnDestaque.onclick = function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            marcarDestaqueView(this);
                            return false;
                        };

                        const btnRemover = document.createElement('button');
                        btnRemover.className = 'btn-remover-foto';
                        btnRemover.innerHTML = '<span class="material-icons-sharp">close</span>';
                        btnRemover.onclick = function(e) {
                            // Prevenir qualquer comportamento padrão do botão
                            e.preventDefault();
                            e.stopPropagation();
                            removerFotoView(this);
                            return false;
                        };

                        actions.appendChild(btnDestaque);
                        actions.appendChild(btnRemover);
                        previewItem.appendChild(img);
                        previewItem.appendChild(actions);
                        previewContainer.appendChild(previewItem);
                    });
                } else {
                    previewContainer.innerHTML = `
                <div class="empty-state">
                    <span class="material-icons-sharp">photo_library</span>
                    <p>Nenhuma foto cadastrada</p>
                </div>
            `;
                }

                // Garantir que os campos estejam em modo de visualização
                const inputs = form.querySelectorAll('.view-mode');
                inputs.forEach(input => {
                    if (input.tagName === 'SELECT') {
                        input.disabled = true;
                    } else {
                        input.readOnly = true;
                    }
                });

                // Garantir que a área de upload esteja oculta
                document.getElementById('view-upload-area').style.display = 'none';

                // Garantir que o botão de salvar esteja oculto
                document.getElementById('btnSaveServico').style.display = 'none';
            })
            .catch(error => {
                console.error('Erro ao carregar dados do serviço:', error);
                // Remove loading div
                loadingDiv.remove();

                // Show error message
                const errorHtml = `
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-heading">
                    <span class="material-icons-sharp">error</span>
                    Erro ao carregar dados
                </h4>
                <p>${error.message}</p>
                <hr>
                <p class="mb-0">Se o problema persistir, entre em contato com o suporte.</p>
            </div>
        `;
                modalBody.innerHTML = errorHtml;
            });
    }

    function closeViewModal() {
        const modal = document.getElementById('servico-modal-view');
        modal.close();
        currentServicoId = null;
    }

    function editServico(id) {
        currentServicoId = id;
        const modal = document.getElementById('editModal');
        const loadingHtml = `
        <div class="text-center p-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <p class="mt-2">Carregando formulário de edição...</p>
        </div>
    `;

        document.querySelector('#editModal .modal-body').innerHTML = loadingHtml;
        modal.showModal();

        fetch(`/admin/servicos/${id}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erro ao carregar dados do serviço');
                }
                return response.json();
            })
            .then(data => {
                const modalBody = document.querySelector('#editModal .modal-body');
                modalBody.innerHTML = `
                <form action="/admin/servicos/${id}" 
                      method="POST" 
                      class="formulario-servico"
                      id="edit-form-servico">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-section">
                        <h3>Informações do Serviço</h3>
                        <div class="form-group">
                            <label for="edit-nome">Nome do Serviço</label>
                            <input type="text" 
                                   id="edit-nome" 
                                   name="nome" 
                                   value="${data.nome}" 
                                   class="form-control" 
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="edit-descricao">Descrição do Serviço</label>
                            <textarea id="edit-descricao" 
                                      name="descricao" 
                                      rows="3" 
                                      class="form-control">${data.descricao || ''}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="edit-duracao">Duração (minutos)</label>
                            <input type="number" 
                                   id="edit-duracao" 
                                   name="duracao" 
                                   value="${data.duracao}" 
                                   class="form-control" 
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="edit-preco">Preço (R$)</label>
                            <input type="number" 
                                   id="edit-preco" 
                                   name="preco" 
                                   step="0.01" 
                                   value="${data.preco}" 
                                   class="form-control" 
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="edit-salao_id">Salão</label>
                            <select id="edit-salao_id" 
                                    name="salao_id" 
                                    class="form-control" 
                                    required>
                                <option value="">Selecione um salão</option>
                                @foreach($saloes as $salao)
                                <option value="{{ $salao->id }}" ${data.salao_id == '{{ $salao->id }}' ? 'selected' : ''}>
                                    {{ $salao->nome }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Imagens do Serviço</label>
                            <div class="upload-area" id="edit-upload-area">
                                <span class="material-icons-sharp">cloud_upload</span>
                                <p>Arraste e solte fotos aqui ou</p>
                                <button type="button" class="btn-upload" onclick="document.getElementById('edit-fotos').click()">
                                    Selecionar Fotos
                                </button>
                                <input type="file" id="edit-fotos" name="fotos[]" multiple accept="image/*" style="display: none;">
                            </div>
                            <div class="preview-container" id="edit-preview-container">
                                ${data.imagens.map((imagem, index) => `
                                    <div class="preview-item ${imagem.destaque ? 'destaque' : ''}" data-index="${index}" data-id="${imagem.id}">
                                        <img src="${imagem.imagem_url}" alt="Preview">
                                        <div class="actions">
                                            <button type="button" class="btn-destaque ${imagem.destaque ? 'active' : ''}" onclick="marcarDestaqueEdit(this)">
                                                <span class="material-icons-sharp">star</span>
                                            </button>
                                            <button type="button" class="btn-remover-foto" onclick="removerFotoEdit(this)">
                                                <span class="material-icons-sharp">close</span>
                                            </button>
                                        </div>
                                        ${imagem.destaque ? `
                                            <div class="destaque-badge">
                                                <span class="material-icons-sharp">star</span>
                                                Foto Principal
                                            </div>
                                        ` : ''}
                                    </div>
                                `).join('')}
                            </div>
                            <input type="hidden" name="imagem_destaque" id="edit-imagem-destaque" value="${data.imagens.findIndex(img => img.destaque)}">
                            <input type="hidden" name="imagens_removidas" id="edit-imagens-removidas" value="">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-secondary" onclick="closeEditModal()">
                            <span class="material-icons-sharp">close</span>
                            Cancelar
                        </button>
                        <button type="submit" class="btn-primary">
                            <span class="material-icons-sharp">check</span>
                            Salvar Alterações
                        </button>
                    </div>
                </form>
            `;

                // Initialize drag and drop for edit modal
                initializeEditUploadArea();

                // Add form submit handler
                const form = document.getElementById('edit-form-servico');
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);

                    // Add CSRF token to headers
                    const token = document.querySelector('meta[name="csrf-token"]').content;

                    fetch(this.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(data => {
                                    if (data.errors) {
                                        const errorMessages = Object.entries(data.errors)
                                            .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
                                            .join('\n');
                                        throw new Error(errorMessages);
                                    }
                                    throw new Error(data.message || 'Erro ao atualizar serviço');
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            closeEditModal();
                            showSuccess('Serviço atualizado com sucesso!');
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        })
                        .catch(error => {
                            console.error('Erro ao atualizar serviço:', error);
                            showError(error.message);
                        });
                });
            })
            .catch(error => {
                console.error('Erro ao carregar dados do serviço:', error);
                const modalBody = document.querySelector('#editModal .modal-body');
                modalBody.innerHTML = `
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">
                        <span class="material-icons-sharp">error</span>
                        Erro ao carregar dados
                    </h4>
                    <p>Não foi possível carregar as informações do serviço. Por favor, tente novamente.</p>
                    <hr>
                    <p class="mb-0">Se o problema persistir, entre em contato com o suporte.</p>
                </div>
            `;
            });
    }

    function initializeEditUploadArea() {
        const uploadArea = document.getElementById('edit-upload-area');
        const inputFotos = document.getElementById('edit-fotos');
        const previewContainer = document.getElementById('edit-preview-container');
        if (previewContainer) previewContainer.innerHTML = '';
        if (uploadArea) {
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });
            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });
            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                handleFilesEdit(e.dataTransfer.files);
            });
        }
        if (inputFotos) {
            inputFotos.onchange = function(e) {
                handleFilesEdit(e.target.files);
            };
        }
    }

    function handleFilesEdit(files) {
        const previewContainer = document.getElementById('edit-preview-container');
        if (!previewContainer) return;
        Array.from(files).forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    previewItem.dataset.index = document.querySelectorAll('#edit-preview-container .preview-item').length;

                    const img = document.createElement('img');
                    img.src = e.target.result;

                    const actions = document.createElement('div');
                    actions.className = 'actions';

                    const btnDestaque = document.createElement('button');
                    btnDestaque.className = 'btn-destaque';
                    btnDestaque.innerHTML = '<span class="material-icons-sharp">star</span>';
                    btnDestaque.onclick = function() {
                        marcarDestaqueEdit(this);
                    };

                    const btnRemover = document.createElement('button');
                    btnRemover.className = 'btn-remover-foto';
                    btnRemover.innerHTML = '<span class="material-icons-sharp">close</span>';
                    btnRemover.onclick = function() {
                        removerFotoEdit(this);
                    };

                    actions.appendChild(btnDestaque);
                    actions.appendChild(btnRemover);
                    previewItem.appendChild(img);
                    previewItem.appendChild(actions);

                    previewContainer.appendChild(previewItem);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function marcarDestaqueEdit(btn) {
        const previewItem = btn.closest('.preview-item');
        const index = previewItem.dataset.index;
        const imagemId = previewItem.dataset.id;

        // Remove destaque de todas as fotos
        document.querySelectorAll('#edit-preview-container .preview-item').forEach(item => {
            item.classList.remove('destaque');
            item.querySelector('.btn-destaque').classList.remove('active');
            if (item.querySelector('.destaque-badge')) {
                item.querySelector('.destaque-badge').remove();
            }
        });

        // Adiciona destaque à foto selecionada
        previewItem.classList.add('destaque');
        btn.classList.add('active');

        const badge = document.createElement('div');
        badge.className = 'destaque-badge';
        badge.innerHTML = `
        <span class="material-icons-sharp">star</span>
        Foto Principal
    `;
        previewItem.appendChild(badge);

        // Se for imagem existente, envia o ID; se for nova, envia o índice
        if (imagemId) {
            document.getElementById('edit-imagem-destaque').value = imagemId;
        } else {
            document.getElementById('edit-imagem-destaque').value = index;
        }
    }

    function removerFotoEdit(btn) {
        const previewItem = btn.closest('.preview-item');
        const index = previewItem.dataset.index;
        const imagemId = previewItem.dataset.id;

        // Se for uma imagem existente, adiciona ao array de imagens removidas
        if (imagemId) {
            const imagensRemovidas = document.getElementById('edit-imagens-removidas');
            const removidas = imagensRemovidas.value ? JSON.parse(imagensRemovidas.value) : [];
            removidas.push(imagemId);
            imagensRemovidas.value = JSON.stringify(removidas);
        }

        // Remove o elemento do DOM
        previewItem.remove();

        // Atualiza os índices dos elementos restantes
        document.querySelectorAll('#edit-preview-container .preview-item').forEach((item, i) => {
            item.dataset.index = i;
        });

        // Se a foto removida era a destaque, limpa o valor
        if (document.getElementById('edit-imagem-destaque').value == index) {
            document.getElementById('edit-imagem-destaque').value = '';
        }
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.close();
        currentServicoId = null;
    }

    function deleteServico(id) {
        if (confirm('Tem certeza que deseja excluir este serviço?')) {
            fetch(`/admin/servicos/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccess('Serviço excluído com sucesso!');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showError(data.message || 'Erro ao excluir serviço');
                    }
                })
                .catch(error => {
                    showError('Erro ao excluir serviço');
                });
        }
    }

    // Funções para manipulação de fotos
    let fotosSelecionadas = [];

    const uploadArea = document.getElementById('servico-modal-add-upload-area');
    if (uploadArea) {
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            handleFiles(e.dataTransfer.files);
        });
    }

    function handleFiles(files) {
        const previewContainer = document.getElementById('servico-modal-add-preview-container');
        if (!previewContainer) return;
        Array.from(files).forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    previewItem.dataset.index = fotosSelecionadas.length;

                    const img = document.createElement('img');
                    img.src = e.target.result;

                    const actions = document.createElement('div');
                    actions.className = 'actions';

                    const btnDestaque = document.createElement('button');
                    btnDestaque.className = 'btn-destaque';
                    btnDestaque.innerHTML = '<span class="material-icons-sharp">star</span>';
                    btnDestaque.onclick = function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        marcarDestaque(this);
                        return false;
                    };

                    const btnRemover = document.createElement('button');
                    btnRemover.className = 'btn-remover-foto';
                    btnRemover.innerHTML = '<span class="material-icons-sharp">close</span>';
                    btnRemover.onclick = function() {
                        removerFoto(this);
                    };

                    actions.appendChild(btnDestaque);
                    actions.appendChild(btnRemover);
                    previewItem.appendChild(img);
                    previewItem.appendChild(actions);

                    previewContainer.appendChild(previewItem);

                    fotosSelecionadas.push({
                        file: file,
                        preview: e.target.result
                    });
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function marcarDestaque(btn) {
        const previewItem = btn.closest('.preview-item');
        const index = previewItem.dataset.index;

        // Remove destaque de todas as fotos
        document.querySelectorAll('.preview-item').forEach(item => {
            item.classList.remove('destaque');
            item.querySelector('.btn-destaque').classList.remove('active');
            if (item.querySelector('.destaque-badge')) {
                item.querySelector('.destaque-badge').remove();
            }
        });

        // Adiciona destaque à foto selecionada
        previewItem.classList.add('destaque');
        btn.classList.add('active');

        const badge = document.createElement('div');
        badge.className = 'destaque-badge';
        badge.innerHTML = `
        <span class="material-icons-sharp">star</span>
        Foto Principal
    `;
        previewItem.appendChild(badge);

        const destaqueInput = document.getElementById('servico-modal-add-imagem_destaque');
        if (destaqueInput) destaqueInput.value = index;
    }

    function removerFoto(btn) {
        const previewItem = btn.closest('.preview-item');
        const index = previewItem.dataset.index;

        // Remove a foto do array
        fotosSelecionadas.splice(index, 1);

        // Remove o elemento do DOM
        previewItem.remove();

        // Atualiza os índices dos elementos restantes
        document.querySelectorAll('.preview-item').forEach((item, i) => {
            item.dataset.index = i;
        });

        // Se a foto removida era a destaque, limpa o valor
        const destaqueInput = document.getElementById('servico-modal-add-imagem_destaque');
        if (destaqueInput && destaqueInput.value == index) {
            destaqueInput.value = '';
        }
    }

    function showError(message) {
        const modal = document.getElementById('errorModal');
        document.getElementById('errorText').textContent = message;
        modal.showModal();
    }

    function closeErrorModal() {
        const modal = document.getElementById('errorModal');
        modal.close();
    }

    function showSuccess(message) {
        const modal = document.getElementById('successModal');
        document.getElementById('successText').textContent = message;
        modal.showModal();
    }

    function closeSuccessModal() {
        const modal = document.getElementById('successModal');
        modal.close();
    }

    const formServico = document.getElementById('servico-modal-add-form');
    if (formServico) {
        formServico.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            // Add CSRF token to headers
            const token = document.querySelector('meta[name="csrf-token"]').content;
            // Add photos to FormData
            fotosSelecionadas.forEach((foto, index) => {
                formData.append(`fotos[${index}]`, foto.file);
            });
            // Log para debug
            console.log('--- ENVIO DE CADASTRO DE SERVIÇO ---');
            for (let pair of formData.entries()) {
                if (pair[0].startsWith('fotos')) {
                    console.log(pair[0], pair[1] instanceof File ? pair[1].name : pair[1]);
                } else {
                    console.log(pair[0], pair[1]);
                }
            }
            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(data => {
                            if (data.errors) {
                                // Handle validation errors
                                const errorMessages = Object.entries(data.errors)
                                    .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
                                    .join('\n');
                                throw new Error(errorMessages);
                            }
                            throw new Error(data.message || 'Erro ao criar serviço');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    closeModal();
                    showSuccess('Serviço criado com sucesso!');
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                })
                .catch(error => {
                    console.error('Erro ao criar serviço:', error);
                    showError(error.message);
                });
        });
    }

    // Edição (edit-form-servico)
    document.addEventListener('DOMContentLoaded', function() {
        const editForm = document.getElementById('edit-form-servico');
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                // Log para debug
                const formData = new FormData(this);
                console.log('--- ENVIO DE EDIÇÃO DE SERVIÇO ---');
                for (let pair of formData.entries()) {
                    if (pair[0].startsWith('fotos')) {
                        console.log(pair[0], pair[1] instanceof File ? pair[1].name : pair[1]);
                    } else {
                        console.log(pair[0], pair[1]);
                    }
                }
            });
        }
    });

    function toggleEditMode() {
        console.log("toggleEditMode chamado");

        const form = document.getElementById('servico-modal-view-form');
        const inputs = form.querySelectorAll('input, select, textarea');
        const uploadArea = document.getElementById('view-upload-area');
        const btnEdit = document.getElementById('btnEditServico');
        const btnSave = document.getElementById('btnSaveServico');
        const actionButtons = document.querySelectorAll('#view-preview-container .actions');

        // Verificar se estamos em modo de visualização ou edição
        // Se o primeiro input estiver readonly ou disabled, estamos em modo de visualização
        const isViewMode = inputs[0].readOnly || inputs[0].disabled;
        console.log("Modo atual:", isViewMode ? "visualização" : "edição");

        // Se estamos em modo de visualização, vamos mudar para modo de edição
        // Se estamos em modo de edição, vamos mudar para modo de visualização
        const newMode = !isViewMode;

        inputs.forEach(input => {
            if (input.tagName === 'SELECT') {
                input.disabled = !newMode;
            } else {
                input.readOnly = !newMode;
            }

            // Alternar classes CSS
            if (newMode) {
                input.classList.remove('view-mode');
                input.classList.add('edit-mode');
            } else {
                input.classList.remove('edit-mode');
                input.classList.add('view-mode');
            }
        });

        // Mostrar/esconder área de upload
        if (uploadArea) {
            uploadArea.style.display = newMode ? 'flex' : 'none';
        }

        // Mostrar/esconder botões de edição/salvar
        if (btnEdit) {
            btnEdit.style.display = newMode ? 'none' : 'inline-flex';
        }
        if (btnSave) {
            btnSave.style.display = newMode ? 'inline-flex' : 'none';
        }

        // Mostrar/esconder botões de ação nas fotos
        actionButtons.forEach(actions => {
            actions.style.display = newMode ? 'flex' : 'none';
        });

        console.log("Modo alterado para:", newMode ? "edição" : "visualização");
    }

    function saveServico() {
        const form = document.getElementById('servico-modal-view-form');
        const formData = new FormData(form);

        // Get CSRF token
        const token = document.querySelector('meta[name="csrf-token"]').content;

        fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        if (data.errors) {
                            const errorMessages = Object.entries(data.errors)
                                .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
                                .join('\n');
                            throw new Error(errorMessages);
                        }
                        throw new Error(data.message || 'Erro ao atualizar serviço');
                    });
                }
                return response.json();
            })
            .then(data => {
                // Fechar o modal de visualização
                closeViewModal();

                // Mostrar mensagem de sucesso
                const successModal = document.getElementById('successModal');
                const successText = document.getElementById('successText');

                if (successModal && successText) {
                    successText.textContent = 'Serviço atualizado com sucesso!';
                    successModal.showModal();

                    // Recarregar a página após 1.5 segundos
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    console.error('Modal de sucesso não encontrado');
                    // Fallback: recarregar a página após 1.5 segundos
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                }
            })
            .catch(error => {
                console.error('Erro ao atualizar serviço:', error);

                // Mostrar mensagem de erro
                const errorModal = document.getElementById('errorModal');
                const errorText = document.getElementById('errorText');

                if (errorModal && errorText) {
                    errorText.textContent = error.message || 'Erro ao atualizar serviço';
                    errorModal.showModal();
                } else {
                    console.error('Modal de erro não encontrado');
                    alert('Erro ao atualizar serviço: ' + error.message);
                }
            });
    }

    function marcarDestaqueView(btn) {
        const previewItem = btn.closest('.preview-item');
        const index = Array.from(previewItem.parentNode.children).indexOf(previewItem);
        const imagemId = previewItem.dataset.id;

        // Remove destaque de todas as fotos
        document.querySelectorAll('#view-preview-container .preview-item').forEach(item => {
            item.classList.remove('destaque');
            item.querySelector('.btn-destaque').classList.remove('active');
        });

        // Adiciona destaque à foto selecionada
        previewItem.classList.add('destaque');
        btn.classList.add('active');

        // Se for imagem existente, envia o ID; se for nova, envia o índice
        if (imagemId) {
            document.getElementById('view-imagem-destaque').value = imagemId;
        } else {
            document.getElementById('view-imagem-destaque').value = index;
        }
        // Não salvar automaticamente, apenas marcar como destaque
        // O salvamento só deve acontecer quando o usuário clicar no botão "Salvar"
        return false;
    }

    // Adicionar evento para prevenir o envio automático do formulário
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('servico-modal-view-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Se o formulário não foi submetido pelo botão "Salvar", cancelar o envio
                if (!e.submitter || e.submitter.id !== 'btnSaveServico') {
                    e.preventDefault();
                    return false;
                }
            });
        }
    });

    function removerFotoView(btn) {
        const previewItem = btn.closest('.preview-item');
        const imagemId = previewItem.dataset.id;

        if (imagemId) {
            // Se for uma imagem existente, adiciona ao array de imagens removidas
            const imagensRemovidas = document.createElement('input');
            imagensRemovidas.type = 'hidden';
            imagensRemovidas.name = 'imagens_removidas[]';
            imagensRemovidas.value = imagemId;
            document.getElementById('servico-modal-view-form').appendChild(imagensRemovidas);
        }

        previewItem.remove();
    }

    // Funções para o modal de informação
    function showInfoModal(options = {}) {
        const modal = document.getElementById('infoModal');
        const header = document.getElementById('infoModalHeader');
        const icon = document.getElementById('infoModalIcon');
        const title = document.getElementById('infoModalTitle');
        const iconStatus = document.getElementById('infoModalIconStatus');
        const statusIcon = document.getElementById('infoModalStatusIcon');
        const messageTitle = document.getElementById('infoModalMessageTitle');
        const message = document.getElementById('infoModalMessage');
        const actionButton = document.getElementById('infoModalActionButton');
        const actionIcon = document.getElementById('infoModalActionIcon');
        const actionText = document.getElementById('infoModalActionText');

        // Configurações padrão
        const defaults = {
            type: 'info', // info, success, error, warning
            title: 'Informação',
            messageTitle: 'Título da Mensagem',
            message: 'Conteúdo da mensagem aqui.',
            showAction: false,
            actionText: 'Confirmar',
            actionIcon: 'check',
            actionCallback: null
        };

        // Mesclar configurações
        const config = {
            ...defaults,
            ...options
        };

        // Configurar estilo com base no tipo
        header.className = 'modal-header';
        iconStatus.className = 'icon-status';

        switch (config.type) {
            case 'success':
                header.classList.add('success-header');
                iconStatus.classList.add('success');
                icon.textContent = 'check_circle';
                statusIcon.textContent = 'check';
                break;
            case 'error':
                header.classList.add('error-header');
                iconStatus.classList.add('danger');
                icon.textContent = 'error_outline';
                statusIcon.textContent = 'error';
                break;
            case 'warning':
                header.classList.add('warning-header');
                iconStatus.classList.add('warning');
                icon.textContent = 'warning';
                statusIcon.textContent = 'warning';
                break;
            default: // info
                header.classList.add('info-header');
                iconStatus.classList.add('info');
                icon.textContent = 'info';
                statusIcon.textContent = 'info';
        }

        // Configurar conteúdo
        title.textContent = config.title;
        messageTitle.textContent = config.messageTitle;
        message.textContent = config.message;

        // Configurar botão de ação
        if (config.showAction) {
            actionButton.style.display = 'inline-flex';
            actionText.textContent = config.actionText;
            actionIcon.textContent = config.actionIcon;

            // Armazenar callback para uso posterior
            actionButton.dataset.callback = config.actionCallback ? config.actionCallback.toString() : '';
        } else {
            actionButton.style.display = 'none';
        }

        // Exibir modal
        modal.showModal();
    }

    function closeInfoModal() {
        const modal = document.getElementById('infoModal');
        modal.close();
    }

    function infoModalAction() {
        const actionButton = document.getElementById('infoModalActionButton');
        const callbackStr = actionButton.dataset.callback;

        // Fechar o modal
        closeInfoModal();

        // Executar callback se existir
        if (callbackStr && callbackStr !== 'null') {
            try {
                // Tentar executar o callback como uma função
                const callback = new Function('return ' + callbackStr)();
                if (typeof callback === 'function') {
                    callback();
                }
            } catch (e) {
                console.error('Erro ao executar callback do modal:', e);
            }
        }
    }

    // Exemplos de uso:
    // showInfoModal({
    //     type: 'success',
    //     title: 'Sucesso',
    //     messageTitle: 'Operação realizada',
    //     message: 'O serviço foi salvo com sucesso!',
    //     showAction: true,
    //     actionText: 'Continuar',
    //     actionIcon: 'arrow_forward',
    //     actionCallback: () => { console.log('Ação executada!'); }
    // });
</script>

@push('styles')
<style>
    .servico-admin-modal {
        z-index: 9999 !important;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 32px rgba(0, 0, 0, 0.25);
        padding: 0;
        width: 95%;
        max-width: 600px;
        max-height: 90vh;
        overflow: auto;
        background: #fff;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        margin: 0;
        display: none;
    }

    .servico-admin-modal[open] {
        display: flex;
        flex-direction: column;
    }

    .servico-admin-modal::backdrop {
        background: rgba(0, 0, 0, 0.7) !important;
        z-index: 9998 !important;
    }

    .servico-modal-content {
        display: flex;
        flex-direction: column;
        height: 100%;
        max-height: inherit;
        position: relative;
        overflow: auto;
        background: #fff;
    }

    .servico-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.2rem 2rem;
        border-bottom: 1px solid #f0f0f0;
        background: #f4f6fb;
        color: #222;
        position: sticky;
        top: 0;
        left: 0;
        right: 0;
        z-index: 10;
        width: 100%;
    }

    .servico-modal-header h2 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 700;
    }

    .servico-modal-close {
        background: none;
        border: none;
        color: #888;
        font-size: 1.8rem;
        cursor: pointer;
        padding: 0.25rem;
        line-height: 1;
        border-radius: 50%;
        transition: background 0.2s;
    }

    .servico-modal-close:hover {
        color: #6c63ff;
        background: #e0e7ff;
    }

    .servico-modal-body {
        padding: 2rem;
        overflow-y: auto;
        flex-grow: 1;
        background: #fff;
    }

    .servico-modal-form-section {
        margin-bottom: 2rem;
        padding: 1.5rem;
        border: 1px solid #f0f0f0;
        border-radius: 10px;
        background: #f9fafe;
    }

    .servico-modal-form-section h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #6c63ff;
        margin-bottom: 1.2rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 2px solid #a084ee;
        padding-bottom: 0.5rem;
    }

    .servico-modal-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.7rem 0;
        border-bottom: 1px solid #e5e7eb;
        color: #222;
        font-size: 1rem;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item .material-icons-sharp {
        color: #6c63ff;
        font-size: 1.2rem;
    }

    .servico-modal-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        padding: 1.2rem 2rem;
        border-top: 1px solid #f0f0f0;
        background: #f4f6fb;
        gap: 0.8rem;
        position: sticky;
        bottom: 0;
        z-index: 10;
    }

    .btn.btn-secondary {
        background: #fff;
        color: #6c63ff;
        border: 1px solid #6c63ff;
        border-radius: 8px;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        transition: background 0.2s, color 0.2s;
    }

    .btn.btn-secondary:hover {
        background: #6c63ff;
        color: #fff;
    }

    .btn-view {
        background: none;
        border: none;
        color: #6c63ff;
        cursor: pointer;
        padding: 0.4rem;
        font-size: 1.1rem;
        transition: color 0.3s ease;
    }

    .btn-view:hover {
        color: #4a42cc;
    }

    .servico-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .info-content {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .info-content label {
        font-size: 0.8rem;
        color: #666;
    }

    .info-content span {
        font-size: 1rem;
        color: #222;
    }

    #view-preview-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    #view-preview-container .preview-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    #view-preview-container .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    #view-preview-container .preview-item.destaque::after {
        content: 'Foto Principal';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(108, 99, 255, 0.9);
        color: white;
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
        text-align: center;
    }

    .view-mode {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #495057;
    }

    .view-mode:read-only {
        cursor: default;
    }

    .view-mode:disabled {
        background-color: #e9ecef;
        cursor: not-allowed;
    }

    .edit-mode {
        background-color: #fff;
        border: 1px solid #6c63ff;
        color: #222;
    }

    .edit-mode:focus {
        border-color: #6c63ff;
        box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
    }

    .servico-modal-view .servico-modal-info-item {
        background: var(--color-white);
        padding: 1.2rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
    }

    .servico-modal-view .servico-modal-info-item:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .servico-modal-view .servico-modal-info-item .material-icons-sharp {
        color: var(--color-primary);
        font-size: 1.6rem;
        padding: 0.8rem;
        background: var(--color-light);
        border-radius: 8px;
    }

    .servico-modal-view .servico-modal-info-item span:last-child {
        font-size: 1.1rem;
        color: var(--color-dark);
        font-weight: 500;
    }

    .servico-modal-preview-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .servico-modal-preview-container .preview-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .servico-modal-preview-container .preview-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .servico-modal-preview-container .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .servico-modal-preview-container .preview-item .actions {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        display: flex;
        gap: 0.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .servico-modal-preview-container .preview-item:hover .actions {
        opacity: 1;
    }

    .servico-modal-preview-container .preview-item .btn-destaque,
    .servico-modal-preview-container .preview-item .btn-remover-foto {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .servico-modal-preview-container .preview-item .btn-destaque:hover,
    .servico-modal-preview-container .preview-item .btn-remover-foto:hover {
        background: white;
        transform: scale(1.1);
    }

    .servico-modal-preview-container .preview-item .btn-destaque.active {
        background: #6c63ff;
        color: white;
    }

    .servico-modal-preview-container .preview-item.destaque::after {
        content: 'Foto Principal';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(108, 99, 255, 0.9);
        color: white;
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
        text-align: center;
    }

    .servico-modal-upload-area {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        background: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
        min-height: 200px;
        gap: 0.5rem;
    }

    .servico-modal-upload-area .upload-cloud-icon {
        font-size: 3.5rem;
        color: #6c63ff;
        margin-bottom: 0.5rem;
    }

    .servico-modal-upload-area .upload-text {
        margin: 0.5rem 0 0.5rem 0;
        color: #495057;
        font-size: 1.1rem;
    }

    .servico-modal-upload-area .upload-btn {
        margin-top: 0.5rem;
    }

    .servico-modal-form-section {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .servico-modal-form-section h3 {
        color: #6c63ff;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.2rem;
    }

    .servico-modal-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #495057;
        font-weight: 500;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.8rem;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #6c63ff;
        box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
        outline: none;
    }

    .servico-modal-footer {
        padding: 1.5rem;
        border-top: 1px solid #dee2e6;
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
    }

    .btn {
        padding: 0.8rem 1.5rem;
        border-radius: 4px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: #e9ecef;
        color: #495057;
        border: none;
    }

    .btn-secondary:hover {
        background: #dee2e6;
    }

    .btn-primary {
        background: #6c63ff;
        color: white;
        border: none;
    }

    .btn-primary:hover {
        background: #5a52d5;
    }

    .btn-success {
        background: #28a745;
        color: white;
        border: none;
    }

    .btn-success:hover {
        background: #218838;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .servico-modal-content {
        animation: fadeIn 0.3s ease-out;
    }

    /* Estilos para o modal de informação */
    .info-header {
        background-color: #e3f2fd;
        color: #0d47a1;
        border-bottom: 1px solid #bbdefb;
    }

    .info-content {
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
        padding: 1.5rem;
    }

    .info-message {
        flex: 1;
    }

    .info-message h4 {
        margin-top: 0;
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
        color: #0d47a1;
    }

    .info-message p {
        margin: 0;
        color: #0d47a1;
        line-height: 1.5;
    }

    .icon-status.info {
        background-color: #e3f2fd;
        color: #0d47a1;
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-status.info .material-icons-sharp {
        font-size: 24px;
    }

    /* Estilos para o modal de aviso */
    .warning-header {
        background-color: #fff8e1;
        color: #ff6f00;
        border-bottom: 1px solid #ffe0b2;
    }

    .warning-content {
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
        padding: 1.5rem;
    }

    .warning-message {
        flex: 1;
    }

    .warning-message h4 {
        margin-top: 0;
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
        color: #ff6f00;
    }

    .warning-message p {
        margin: 0;
        color: #ff6f00;
        line-height: 1.5;
    }

    .icon-status.warning {
        background-color: #fff8e1;
        color: #ff6f00;
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-status.warning .material-icons-sharp {
        font-size: 24px;
    }

    /* Ajustes para todos os modais */
    .modal-content {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modal-header h3 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
    }

    .modal-body {
        padding: 0;
    }

    .modal-footer {
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: flex-end;
        gap: 0.8rem;
        border-top: 1px solid #e0e0e0;
        background-color: #f8f9fa;
    }

    .modal[open],
    .dialog[open] {
        display: flex !important;
        justify-content: center;
        align-items: center;
    }

    /* Estilos para o modal de sucesso */
    .success-header {
        background-color: #d4edda;
        color: #155724;
        border-bottom: 1px solid #c3e6cb;
    }

    .success-content {
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
        padding: 1.5rem;
    }

    .success-message {
        flex: 1;
    }

    .success-message h4 {
        margin-top: 0;
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
        color: #155724;
    }

    .success-message p {
        margin: 0;
        color: #155724;
        line-height: 1.5;
    }

    .icon-status.success {
        background-color: #d4edda;
        color: #155724;
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-status.success .material-icons-sharp {
        font-size: 24px;
    }

    /* Estilos para o modal de erro */
    .error-header {
        background-color: #f8d7da;
        color: #721c24;
        border-bottom: 1px solid #f5c6cb;
    }

    .error-content {
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
        padding: 1.5rem;
    }

    .error-message {
        flex: 1;
    }

    .error-message h4 {
        margin-top: 0;
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
        color: #721c24;
    }

    .error-message p {
        margin: 0;
        color: #721c24;
        line-height: 1.5;
    }

    .icon-status.danger {
        background-color: #f8d7da;
        color: #721c24;
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-status.danger .material-icons-sharp {
        font-size: 24px;
    }

    /* Estilos para o modal de informação */
    .info-header {
        background-color: #e3f2fd;
        color: #0d47a1;
        border-bottom: 1px solid #bbdefb;
    }

    .info-content {
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
        padding: 1.5rem;
    }

    .info-message {
        flex: 1;
    }

    .info-message h4 {
        margin-top: 0;
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
        color: #0d47a1;
    }

    .info-message p {
        margin: 0;
        color: #0d47a1;
        line-height: 1.5;
    }

    .icon-status.info {
        background-color: #e3f2fd;
        color: #0d47a1;
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-status.info .material-icons-sharp {
        font-size: 24px;
    }

    /* Ajustes para o modal de aviso */
    #infoModal .modal-content {
        max-width: 500px;
    }

    #infoModal .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e0e0e0;
    }

    #infoModal .modal-header h3 {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
        font-size: 1.2rem;
    }

    #infoModal .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.8rem;
        padding: 1rem 1.5rem;
        border-top: 1px solid #e0e0e0;
    }

    .modal[open],
    .dialog[open] {
        display: flex !important;
        justify-content: center;
        align-items: center;
    }

    dialog::backdrop,
    .modal::backdrop,
    .servico-admin-modal::backdrop {
        background: rgba(102, 102, 102, 0.7) !important;
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 9998 !important;
    }

    /* Estilos do Header e Botões de Ação */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding: 1rem;
        border-radius: 8px;
    }

    .page-header h1 {
        font-size: 1.8rem;
        color: var(--color-dark);
        margin: 0;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
    }

    .header-actions .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.7rem 1.4rem;
        background: linear-gradient(to right, var(--color-primary), #4a90e2);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(108, 155, 207, 0.2);
    }

    .header-actions .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(108, 155, 207, 0.3);
        background: linear-gradient(to right, #4a90e2, var(--color-primary));
    }

    /* Estilos da Tabela */
    .recent-orders {
        background: var(--color-white);
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-top: 1rem;
    }

    .recent-orders table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1rem;
        min-width: 600px;
    }

    .recent-orders table th {
        padding: 1rem;
        text-align: left;
        color: var(--color-dark);
        font-weight: 600;
        border-bottom: 2px solid var(--color-white);
    }

    .recent-orders table td {
        padding: 1rem;
        border-bottom: 1px solid var(--color-white);
        color: var(--color-white);
    }

    .recent-orders table tr:hover {
        background: var(--color-light-variant);
    }

    /* Estilos para as informações do serviço */
    .servico-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .servico-detalhes h4 {
        margin: 0;
        color: var(--color-dark);
        font-size: 1rem;
        font-weight: 500;
    }

    .servico-detalhes p {
        margin: 0.25rem 0 0;
        color: var(--color-dark-variant);
        font-size: 0.9rem;
    }

    /* Estilos para as colunas específicas */
    .salao-info,
    .duracao-info,
    .preco-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--color-dark);
    }

    .salao-info .material-icons-sharp,
    .duracao-info .material-icons-sharp,
    .preco-info .material-icons-sharp {
        color: var(--color-primary);
        font-size: 1.2rem;
    }

    /* Estilos para os botões de ação */
    .servico-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .btn-edit,
    .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-edit {
        background: rgba(108, 155, 207, 0.1);
        color: var(--color-primary);
    }

    .btn-delete {
        background: rgba(255, 0, 96, 0.1);
        color: var(--color-danger);
    }

    .btn-edit:hover {
        background: var(--color-primary);
        color: white;
        transform: translateY(-2px);
    }

    .btn-delete:hover {
        background: var(--color-danger);
        color: white;
        transform: translateY(-2px);
    }

    .btn-edit .material-icons-sharp,
    .btn-delete .material-icons-sharp {
        font-size: 1.1rem;
    }

    /* Estado vazio */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
        padding: 2rem;
        color: var(--color-dark-variant);
    }

    .empty-state .material-icons-sharp {
        font-size: 3rem;
        color: var(--color-light-variant);
    }

    /* Paginação */
    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }

    .pagination .pagination {
        margin: 0;
    }

    .pagination .page-link {
        color: var(--color-primary);
        border: 1px solid var(--color-light-variant);
        padding: 0.5rem 1rem;
        margin: 0 0.25rem;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .pagination .page-link:hover {
        background: var(--color-primary);
        color: var(--color-white);
        border-color: var(--color-primary);
    }

    .pagination .active .page-link {
        background: var(--color-primary);
        color: var(--color-white);
        border-color: var(--color-primary);
    }

    /* Responsividade */
    @media screen and (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions .btn-primary {
            width: 100%;
            justify-content: center;
        }

        .recent-orders {
            padding: 1rem;
            overflow-x: auto;
        }

        .recent-orders table {
            font-size: 0.9rem;
        }

        .recent-orders table th,
        .recent-orders table td {
            padding: 0.75rem;
        }
    }

    /* Dark Mode */
    .dark-mode-variables .recent-orders {
        background: var(--color-white);
    }

    .dark-mode-variables .recent-orders table thead tr {
        background: var(--color-dark);
        border-bottom-color: var(--color-dark-variant);
    }

    .dark-mode-variables .recent-orders table td {
        border-bottom-color: var(--color-dark-variant);
    }

    .dark-mode-variables .recent-orders table tr:hover {
        background: var(--color-dark);
    }
</style>
@endpush
@endsection