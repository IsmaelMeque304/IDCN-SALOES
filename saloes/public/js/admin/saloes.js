// Variáveis globais
let currentSalaoId = null;
let addMap = null;
let addMarker = null;
let editMap = null;
let editMarker = null;
let viewMap = null;
let viewMarker = null;
let newFiles = [];

// Funções auxiliares
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.showModal();
    } else {
        console.error(`Modal com ID '${modalId}' não encontrado.`);
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.close();
    } else {
        console.error(`Modal com ID '${modalId}' não encontrado.`);
    }
}

function showNotification(message, type = 'info') {
    if (type === 'error') {
        const errorText = document.getElementById('salao-modal-error-text');
        if (errorText) {
            errorText.textContent = message;
        }
        openModal('salao-modal-error');
    } else if (type === 'success') {
        const successText = document.getElementById('salao-modal-success-text');
        if (successText) {
            successText.textContent = message;
        }
        openModal('salao-modal-success');
    }
}

function debugObject(obj, label = 'Debug') {
    console.log(`${label}:`, JSON.stringify(obj, null, 2));
}

function formatImagens(imagens) {
    if (!imagens || imagens.length === 0) {
        return '<p class="text-muted">Nenhuma imagem cadastrada</p>';
    }

    return imagens.map((imagem, index) => {
        let imageUrl;
        let isDestaque = false;

        if (typeof imagem === 'string') {
            imageUrl = imagem;
        } else if (typeof imagem === 'object') {
            imageUrl = imagem.imagem_url || '';
            isDestaque = imagem.destaque === 1;
        }

        if (!imageUrl) {
            console.warn('Imagem sem URL válida:', imagem);
            return '';
        }

        return `
            <div class="salao-modal-preview-item ${isDestaque ? 'destaque' : ''}" data-image-id="${imagem.id || index}">
                <img src="${imageUrl}" alt="Foto do salão" onerror="this.onerror=null; this.src='/assets/images/no-image.png';">
                ${isDestaque ? `
                    <div class="salao-modal-destaque-badge">
                        <span class="material-icons-sharp">star</span>
                        Foto Principal
                    </div>
                ` : ''}
            </div>
        `;
    })
    .filter(html => html !== '')
    .join('');
}

function initViewMap(lat, lng) {
    setTimeout(() => {
        const mapContainer = document.getElementById('view-map');
        if (!mapContainer) {
            console.error('Container do mapa não encontrado');
            return;
        }

        if (viewMap) {
            viewMap.remove();
        }

        viewMap = L.map('view-map').setView([lat, lng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(viewMap);

        if (viewMarker) {
            viewMarker.remove();
        }
        viewMarker = L.marker([lat, lng]).addTo(viewMap);

        viewMap.whenReady(() => {
            viewMap.invalidateSize();
        });
    }, 100);
}

function atualizarHorariosFuncionamento(horarios) {
    const dias = ['domingo', 'segunda', 'terca', 'quarta', 'quinta', 'sexta', 'sabado'];
    
    // Primeiro, desmarcar todos os checkboxes e desabilitar os inputs
    dias.forEach(dia => {
        const checkbox = document.querySelector(`input[data-dia="${dia}"]`);
        const abreInput = document.querySelector(`input[name="horario_funcionamento[${dia}][abre]"]`);
        const fechaInput = document.querySelector(`input[name="horario_funcionamento[${dia}][fecha]"]`);
        
        if (checkbox) {
            checkbox.checked = false;
        }
        if (abreInput) {
            abreInput.value = '';
            abreInput.disabled = true;
        }
        if (fechaInput) {
            fechaInput.value = '';
            fechaInput.disabled = true;
        }
    });

    // Agora, atualizar com os horários recebidos
    horarios.forEach(horario => {
        const dia = horario.dia;
        if (!dia) return;

        const checkbox = document.querySelector(`input[data-dia="${dia}"]`);
        const abreInput = document.querySelector(`input[name="horario_funcionamento[${dia}][abre]"]`);
        const fechaInput = document.querySelector(`input[name="horario_funcionamento[${dia}][fecha]"]`);

        if (checkbox && abreInput && fechaInput) {
            checkbox.checked = true;
            abreInput.disabled = false;
            fechaInput.disabled = false;
            abreInput.value = horario.abertura ? horario.abertura.substring(0, 5) : '';
            fechaInput.value = horario.fechamento ? horario.fechamento.substring(0, 5) : '';
        }
    });
}

// Função para gerar o conteúdo do modal
function generateModalContent(salao) {
    return `
        <div class="salao-modal-content">
            <div class="salao-modal-header">
                <h2>Detalhes do Salão</h2>
                <button type="button" class="salao-modal-close" onclick="closeModal('salao-modal-view')">
                    <span class="material-icons-sharp">close</span>
                </button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="salao-modal-form" id="salao-modal-edit-form">
                @csrf
                @method('PUT')
                <div class="salao-modal-body">
                    <!-- Seção de Informações Básicas -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">info</span>
                            Informações Básicas
                        </h3>
                        <div class="salao-modal-form-grid">
                            <div class="form-group">
                                <label for="view-nome">Nome do Salão</label>
                                <input type="text" id="view-nome" name="nome" class="form-control" value="${salao.nome || ''}" required disabled>
                            </div>
                            <div class="form-group">
                                <label for="view-telefone">Telefone</label>
                                <input type="tel" id="view-telefone" name="telefone" class="form-control" value="${salao.telefone || ''}" required disabled>
                            </div>
                            <div class="form-group">
                                <label for="view-email">Email</label>
                                <input type="email" id="view-email" name="email" class="form-control" value="${salao.email || ''}" required disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="view-descricao">Descrição do Salão</label>
                            <textarea id="view-descricao" name="descricao" rows="3" class="form-control" required disabled>${salao.descricao || ''}</textarea>
                        </div>
                    </div>

                    <!-- Seção de Localização -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">location_on</span>
                            Localização
                        </h3>
                        <div class="salao-modal-form-grid">
                            <div class="form-group">
                                <label for="view-endereco">Endereço</label>
                                <input type="text" id="view-endereco" name="logradouro" class="form-control" value="${salao.logradouro || salao.endereco || ''}" required disabled>
                            </div>
                            <div class="form-group">
                                <label for="view-cidade">Cidade</label>
                                <input type="text" id="view-cidade" name="cidade" class="form-control" value="${salao.cidade || ''}" required disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Localização no Mapa</label>
                            <div class="map-wrapper">
                                <div id="view-map"></div>
                                <div class="map-info">
                                    <div class="coordinates-display">
                                        <span>Latitude: <strong id="view-lat-display">${salao.latitude || '-'}</strong></span>
                                        <span>Longitude: <strong id="view-lng-display">${salao.longitude || '-'}</strong></span>
                                    </div>
                                </div>
                                <input type="hidden" id="view-latitude" name="latitude" value="${salao.latitude || ''}" required>
                                <input type="hidden" id="view-longitude" name="longitude" value="${salao.longitude || ''}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Seção de Horário de Funcionamento -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">schedule</span>
                            Horário de Funcionamento
                        </h3>
                        <div class="salao-modal-horario-funcionamento" id="view-horario-container">
                            ${generateHorarioInputs()}
                        </div>
                    </div>

                    <!-- Seção de Fotos -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">photo_library</span>
                            Fotos
                        </h3>
                        <div class="form-group view-mode">
                            <label>Fotos do Salão</label>
                            <div class="salao-modal-preview-container" id="view-preview-container">
                                ${formatImagens(salao.imagens || [])}
                            </div>
                        </div>
                    </div>

                    <!-- Seção de Comodidades -->
                    <div class="salao-modal-form-section">
                        <h3>
                            <span class="material-icons-sharp">star</span>
                            Comodidades
                        </h3>
                        <div class="salao-modal-comodidades-container" id="view-comodidades-container">
                            ${generateComodidadesInputs(salao.comodidades || [])}
                        </div>
                    </div>
                </div>

                <div class="salao-modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('salao-modal-view')">Cancelar</button>
                    <button type="button" class="btn btn-primary btn-edit" onclick="enableEditing()">
                        <span class="material-icons-sharp">edit</span>
                        Editar
                    </button>
                    <button type="submit" class="btn btn-success btn-save" style="display: none;">
                        <span class="material-icons-sharp">save</span>
                        Salvar
                    </button>
                </div>
            </form>
        </div>
    `;
}

// Função para gerar os inputs de horário
function generateHorarioInputs() {
    const dias = {
        'domingo': 'Domingo',
        'segunda': 'Segunda-feira',
        'terca': 'Terça-feira',
        'quarta': 'Quarta-feira',
        'quinta': 'Quinta-feira',
        'sexta': 'Sexta-feira',
        'sabado': 'Sábado'
    };

    return Object.entries(dias).map(([key, label]) => `
        <div class="salao-modal-dia-horario">
            <div class="salao-modal-dia-header">
                <label class="salao-modal-dia-checkbox">
                    <input type="checkbox"
                        class="salao-modal-dia-toggle"
                        data-dia="${key}"
                        onchange="toggleHorario(this, 'view')"
                        disabled>
                    <span class="salao-modal-dia-nome">
                        <span class="material-icons-sharp">event</span>
                        ${label}
                    </span>
                </label>
            </div>
            <div class="salao-modal-horarios" id="view-horarios-${key}">
                <div class="salao-modal-horario-inputs">
                    <div class="salao-modal-time-input">
                        <label>Horário de Abertura</label>
                        <input type="time"
                            name="horario_funcionamento[${key}][abre]"
                            class="form-control"
                            disabled>
                    </div>
                    <div class="salao-modal-time-input">
                        <label>Horário de Fechamento</label>
                        <input type="time"
                            name="horario_funcionamento[${key}][fecha]"
                            class="form-control"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

// Função para gerar os inputs de comodidades
function generateComodidadesInputs(comodidades) {
    // Contar comodidades selecionadas e total
    let selectedCount = 0;
    let totalCount = 0;
    const selectedComodidades = [];

    // Primeiro, vamos marcar as comodidades selecionadas
    const comodidadesSelecionadas = new Set();
    comodidades.forEach(categoria => {
        if (categoria.items) {
            categoria.items.forEach(item => {
                if (item.selected) {
                    comodidadesSelecionadas.add(item.slug);
                    selectedCount++;
                }
            });
        }
    });

    // Agora vamos usar ALL_COMODIDADES_DATA para gerar a lista completa
    return `
        <div class="comodidades-summary">
            <div class="comodidades-header">
                <h4>Comodidades Disponíveis</h4>
                <span class="comodidades-indicator">${selectedCount}/${ALL_COMODIDADES_DATA.reduce((total, categoria) => total + categoria.items.length, 0)}</span>
            </div>
            <div class="selected-comodidades-list">
                ${comodidades.filter(categoria => categoria.items.some(item => item.selected)).map(categoria => 
                    categoria.items.filter(item => item.selected).map(item => `
                        <div class="selected-comodidade-item">
                            <span class="material-icons-sharp">${item.icone}</span>
                            <div class="comodidade-info">
                                <span class="comodidade-nome">${item.nome}</span>
                                <span class="comodidade-categoria">${categoria.nome}</span>
                            </div>
                        </div>
                    `).join('')
                ).join('')}
            </div>
        </div>
        <div class="salao-modal-comodidades-container">
            ${ALL_COMODIDADES_DATA.map(categoria => `
                <div class="salao-modal-comodidade-categoria">
                    <h4>
                        <span class="material-icons-sharp">${categoria.icone}</span>
                        ${categoria.nome}
                    </h4>
                    <div class="salao-modal-comodidades-grid">
                        ${categoria.items.map(item => `
                            <label class="salao-modal-comodidade-item ${comodidadesSelecionadas.has(item.slug) ? 'selected' : ''}">
                                <input type="checkbox"
                                    name="comodidades[]"
                                    value="${item.slug}"
                                    ${comodidadesSelecionadas.has(item.slug) ? 'checked' : ''}
                                    disabled>
                                <span class="salao-modal-comodidade-content">
                                    <span class="material-icons-sharp">${item.icone}</span>
                                    <span class="salao-modal-comodidade-nome">${item.nome}</span>
                                </span>
                            </label>
                        `).join('')}
                    </div>
                </div>
            `).join('')}
        </div>
    `;
}

// Função para editar salão
window.editSalao = function(id) {
    // Criar o conteúdo do modal primeiro
    const modalView = document.getElementById('salao-modal-view');
    if (!modalView) {
        console.error('Modal de visualização não encontrado');
        showNotification('Erro ao abrir modal de visualização', 'error');
        return;
    }

    // Mostrar loading state
    const loadingHtml = `
        <div class="loading-state">
            <span class="material-icons-sharp spinning">refresh</span>
            <p>Carregando dados do salão...</p>
        </div>
    `;

    // Mostrar loading e abrir modal
    modalView.innerHTML = loadingHtml;
    openModal('salao-modal-view');

    // Fazer a requisição
    fetch(`/admin/saloes/${id}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Erro na requisição: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        // Verificar a estrutura da resposta
        const salao = data.data || data.salao || data;
        if (!salao || typeof salao !== 'object') {
            throw new Error('Estrutura de dados inválida');
        }

        // Debug dos dados recebidos
        debugObject(data, 'Dados completos do salão');

        // Restaurar o conteúdo do modal com os dados
        modalView.innerHTML = generateModalContent(salao);

        // Aguardar o próximo ciclo do event loop para garantir que o DOM foi atualizado
        setTimeout(() => {
            try {
                // Atualizar elementos com segurança
                const elements = {
                    'view-nome': salao.nome,
                    'view-telefone': salao.telefone,
                    'view-email': salao.email,
                    'view-descricao': salao.descricao,
                    'view-endereco': salao.logradouro || salao.endereco,
                    'view-cidade': salao.cidade,
                    'view-lat-display': salao.latitude,
                    'view-lng-display': salao.longitude
                };

                Object.entries(elements).forEach(([id, value]) => {
                    const element = document.getElementById(id);
                    if (element) {
                        element.textContent = value || '-';
                    }
                });

                // Inicializar mapa com verificação
                if (salao.latitude && salao.longitude) {
                    initViewMap(salao.latitude, salao.longitude);
                }

                // Atualizar horários
                if (salao.horario_funcionamento) {
                    atualizarHorariosFuncionamento(salao.horario_funcionamento);
                }

                // Atualizar comodidades
                if (salao.comodidades) {
                    atualizarComodidades(salao.comodidades);
                }

                // Atualizar fotos
                if (salao.imagens) {
                    const previewContainer = document.getElementById('view-preview-container');
                    if (previewContainer) {
                        previewContainer.innerHTML = formatImagens(salao.imagens);
                    }
                }

                // Armazenar o ID do salão atual
                currentSalaoId = id;

            } catch (error) {
                console.error('Erro ao atualizar elementos:', error);
                showNotification('Erro ao carregar dados do salão: ' + error.message, 'error');
            }
        }, 0);
    })
    .catch(error => {
        console.error('Erro:', error);
        modalView.innerHTML = `
            <div class="error-state">
                <span class="material-icons-sharp">error_outline</span>
                <p>Erro ao carregar dados do salão</p>
                <small>${error.message}</small>
            </div>
        `;
        showNotification('Erro ao carregar dados do salão: ' + error.message, 'error');
    });
}

// Função para atualizar as comodidades
function atualizarComodidades(comodidades) {
    // Primeiro, desmarcar todos os checkboxes
    document.querySelectorAll('.comodidade-checkbox input[type="checkbox"]').forEach(checkbox => {
        checkbox.checked = false;
    });

    // Se comodidades for um array de strings (slugs)
    if (typeof comodidades[0] === 'string') {
        comodidades.forEach(slug => {
            const checkbox = document.querySelector(`input[value="${slug}"]`);
            if (checkbox) {
                checkbox.checked = true;
            }
        });
    } else {
        // Se comodidades for um array de objetos
        comodidades.forEach(categoria => {
            if (categoria.items) {
                categoria.items.forEach(item => {
                    if (item.selected) {
                        const checkbox = document.querySelector(`input[value="${item.slug}"]`);
                        if (checkbox) {
                            checkbox.checked = true;
                        }
                    }
                });
            }
        });
    }
}

// Exportar funções para uso global
window.editSalao = editSalao;
window.atualizarComodidades = atualizarComodidades;
window.openModal = openModal;
window.closeModal = closeModal;
window.showNotification = showNotification;
window.debugObject = debugObject;
window.formatImagens = formatImagens;
window.initViewMap = initViewMap;
window.atualizarHorariosFuncionamento = atualizarHorariosFuncionamento;
window.generateModalContent = generateModalContent;
window.generateHorarioInputs = generateHorarioInputs;
window.generateComodidadesInputs = generateComodidadesInputs; 