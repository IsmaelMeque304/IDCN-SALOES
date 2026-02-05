// Variáveis globais
let saloes = [];
let salaoEditando = null;
let fotosSelecionadas = [];

// Elementos do DOM
const tabelaSaloes = document.getElementById('tabela-saloes');
const formSalao = document.getElementById('salao-modal-add-form');
const modalSalao = document.getElementById('salao-modal-add');
const modalTitulo = document.getElementById('modal-titulo');
const btnAdicionarSalao = document.querySelector('[onclick="openModal(\'salao-modal-add\')"]');
const btnCancelar = document.querySelector('[onclick="closeModal(\'salao-modal-add\')"]');
const uploadArea = document.getElementById('salao-modal-add-upload-area');
const inputFotos = document.getElementById('salao-modal-add-fotos');
const previewContainer = document.getElementById('salao-modal-add-preview-container');
const closeModalBtn = document.querySelector('.close-modal');

// Modal de confirmação de exclusão
const modalConfirmarExclusao = document.getElementById('modal-confirmar-exclusao');
let salonIdToDelete = null;

// Inicialização do mapa
let map = null;
let marker = null;

// Adicionar estilos para notificações
const style = document.createElement('style');
style.textContent = `
    .notificacoes-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }

    .notificacao {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 20px;
        margin-bottom: 10px;
        border-radius: 4px;
        min-width: 300px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        animation: slideIn 0.3s ease-out;
    }

    .notificacao.sucesso {
        background-color: #4CAF50;
        color: white;
    }

    .notificacao.erro {
        background-color: #f44336;
        color: white;
    }

    .notificacao-conteudo {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .notificacao-fechar {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 0;
        margin-left: 15px;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);

// Verificar se os elementos existem antes de adicionar event listeners
if (btnAdicionarSalao) {
    btnAdicionarSalao.addEventListener('click', () => openModal('salao-modal-add'));
}

if (btnCancelar) {
    btnCancelar.addEventListener('click', () => closeModal('salao-modal-add'));
}

if (closeModalBtn) {
    closeModalBtn.addEventListener('click', () => closeModal('salao-modal-add'));
}

if (formSalao) {
    formSalao.addEventListener('submit', handleSubmit);
}

// Event Listeners para upload de fotos
if (uploadArea) {
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        handleFiles(files);
    });
}

if (inputFotos) {
    inputFotos.addEventListener('change', (e) => {
        handleFiles(e.target.files);
    });
}

// Funções para manipulação de fotos
function handleFiles(files) {
    const previewContainer = document.getElementById('preview-container');
    if (!previewContainer) return;

    Array.from(files).forEach(file => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewItem = document.createElement('div');
                previewItem.className = 'preview-item';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                
                const removeBtn = document.createElement('button');
                removeBtn.className = 'btn-remover-foto';
                removeBtn.innerHTML = '<span class="material-icons-sharp">close</span>';
                removeBtn.onclick = function() {
                    previewItem.remove();
                    // Remover o arquivo do array de fotos selecionadas
                    const index = fotosSelecionadas.indexOf(file);
                    if (index > -1) {
                        fotosSelecionadas.splice(index, 1);
                    }
                };
                
                previewItem.appendChild(img);
                previewItem.appendChild(removeBtn);
                previewContainer.appendChild(previewItem);
            };
            reader.readAsDataURL(file);
            fotosSelecionadas.push(file);
        }
    });
}

function updatePreview() {
    previewContainer.innerHTML = '';
    fotosSelecionadas.forEach((foto, index) => {
        const previewItem = document.createElement('div');
        previewItem.className = 'preview-item';
        previewItem.innerHTML = `
            <img src="${foto.preview}" alt="Preview">
            <button type="button" class="remove-btn" onclick="removerFoto(${index})">
                <span class="material-icons-sharp">close</span>
            </button>
        `;
        previewContainer.appendChild(previewItem);
    });
}

function removerFoto(index) {
    fotosSelecionadas.splice(index, 1);
    updatePreview();
}

// Funções
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    
    modal.showModal();
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    
    modal.close();
    
    // Limpar formulário
    const form = modal.querySelector('form');
    if (form) {
        form.reset();
        const previewContainer = form.querySelector('.salao-modal-preview-container');
        if (previewContainer) {
            previewContainer.innerHTML = '';
        }
        fotosSelecionadas = [];
    }
}

// Função para mostrar notificações
function mostrarNotificacao(tipo, mensagem) {
    const notificacao = document.createElement('div');
    notificacao.className = `notificacao ${tipo}`;
    notificacao.innerHTML = `
        <div class="notificacao-conteudo">
            <span class="material-icons-sharp">
                ${tipo === 'sucesso' ? 'check_circle' : 'error'}
            </span>
            <p>${mensagem}</p>
        </div>
        <button type="button" class="notificacao-fechar" onclick="this.parentElement.remove()">
            <span class="material-icons-sharp">close</span>
        </button>
    `;

    let container = document.querySelector('.notificacoes-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'notificacoes-container';
        document.body.appendChild(container);
    }
    container.appendChild(notificacao);

    setTimeout(() => {
        notificacao.remove();
    }, 5000);
}

// Função para lidar com o envio do formulário
async function handleSubmit(e) {
    e.preventDefault(); // Impede o envio tradicional do formulário

    const form = e.target;
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]');

    if (!csrfToken) {
        mostrarNotificacao('erro', 'Erro de segurança: Token CSRF não encontrado');
        return;
    }

    // Validação básica dos campos obrigatórios
    const requiredFields = ['nome', 'descricao', 'endereco', 'bairro', 'cidade', 'telefone', 'email'];
    for (const field of requiredFields) {
        if (!formData.get(field)) {
            mostrarNotificacao('erro', `Por favor, preencha o campo ${field}`);
            return;
        }
    }

    try {
        const response = await fetch('/admin/saloes', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken.content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest' // Indica que é uma requisição AJAX
            }
        });

        const data = await response.json();

        if (!response.ok) {
            if (response.status === 422) {
                // Erro de validação
                const errors = Object.values(data.errors || {}).flat();
                throw new Error(errors.join('\n'));
            }
            throw new Error(data.message || 'Erro ao salvar salão');
        }

        // Sucesso
        closeModal('salao-modal-add');
        form.reset(); // Limpa o formulário
        await carregarSaloes(); // Recarrega a lista de salões
        mostrarNotificacao('sucesso', 'Salão cadastrado com sucesso!');
    } catch (error) {
        console.error('Erro ao salvar salão:', error);
        mostrarNotificacao('erro', error.message || 'Erro ao salvar salão. Por favor, tente novamente.');
    }
}

// Função para carregar salões
async function carregarSaloes() {
    try {
        const response = await fetch('/admin/saloes');
        if (!response.ok) {
            throw new Error('Erro ao carregar salões');
        }
        const data = await response.json();
        const saloes = data.data || [];
        
        const tbody = document.querySelector('table tbody');
        if (!tbody) return;

        tbody.innerHTML = ''; // Limpa a tabela antes de popular

        if (saloes.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center">Nenhum salão cadastrado</td>
                </tr>
            `;
            return;
        }

        saloes.forEach(salao => {
            const linha = document.createElement('tr');
            linha.innerHTML = `
                <td>${salao.nome}</td>
                <td>${salao.endereco}</td>
                <td>${salao.telefone}</td>
                <td>${salao.email}</td>
                <td>
                    <div class="salao-actions">
                        <button type="button" class="btn-edit" onclick="editSalao('${salao.id}')">
                            <span class="material-icons-sharp">edit</span>
                        </button>
                        <button type="button" class="btn-delete" onclick="deleteSalao('${salao.id}')">
                            <span class="material-icons-sharp">delete</span>
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(linha);
        });
    } catch (error) {
        console.error('Erro ao carregar salões:', error);
        mostrarNotificacao('erro', 'Erro ao carregar salões. Por favor, recarregue a página.');
    }
}

function abrirModalConfirmacao(id) {
    salonIdToDelete = id;
    modalConfirmarExclusao.style.display = 'block';
}

function fecharModalConfirmacao() {
    modalConfirmarExclusao.style.display = 'none';
    salonIdToDelete = null;
}

async function confirmarExclusao() {
    if (!salonIdToDelete) return;

    try {
        const response = await fetch(`http://localhost:3000/saloes/${salonIdToDelete}`, {
            method: 'DELETE'
        });

        if (response.ok) {
            // Remove o salão da tabela
            const row = document.querySelector(`tr[data-id="${salonIdToDelete}"]`);
            if (row) {
                row.remove();
            }
            
            // Fecha o modal e limpa o ID
            fecharModalConfirmacao();
            
            // Mostra mensagem de sucesso
            mostrarNotificacao('sucesso', 'Salão excluído com sucesso.');
        } else {
            throw new Error('Erro ao excluir o salão');
        }
    } catch (error) {
        console.error('Erro:', error);
        mostrarNotificacao('erro', 'Não foi possível excluir o salão. Tente novamente mais tarde.');
    }
}

// Atualiza a função de excluir para usar o modal
function excluirSalao(id) {
    abrirModalConfirmacao(id);
}

// Função para abrir o modal de detalhes da reserva
function abrirDetalhesReserva(reserva) {
    const modal = document.getElementById('modal-detalhes-reserva');
    const closeModalBtn = modal.querySelector('.close-modal');
    
    // Preencher os detalhes da reserva
    document.getElementById('detalhes-nome').textContent = reserva.nome;
    document.getElementById('detalhes-status').textContent = reserva.status;
    document.getElementById('detalhes-status').className = `status-badge ${reserva.status.toLowerCase()}`;
    document.getElementById('detalhes-horario').textContent = reserva.horario;
    document.getElementById('detalhes-servico').textContent = reserva.servico;
    document.getElementById('detalhes-valor').textContent = reserva.valor;
    document.getElementById('detalhes-telefone').textContent = reserva.telefone;
    document.getElementById('detalhes-observacoes').textContent = reserva.observacoes || 'Nenhuma observação registrada.';

    // Mostrar/ocultar botões baseado no status
    const btnCancelar = document.getElementById('btn-cancelar-reserva');
    const btnConfirmar = document.getElementById('btn-confirmar-reserva');
    
    if (reserva.status.toLowerCase() === 'confirmada') {
        btnConfirmar.style.display = 'none';
        btnCancelar.style.display = 'flex';
    } else if (reserva.status.toLowerCase() === 'pendente') {
        btnConfirmar.style.display = 'flex';
        btnCancelar.style.display = 'flex';
    } else {
        btnConfirmar.style.display = 'none';
        btnCancelar.style.display = 'none';
    }

    // Abrir o modal
    modal.style.display = 'block';

    // Fechar o modal ao clicar no X
    closeModalBtn.onclick = () => {
        modal.style.display = 'none';
    };

    // Fechar o modal ao clicar fora
    window.onclick = (event) => {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    };
}

// Adicionar evento de clique nos botões de detalhes
document.addEventListener('DOMContentLoaded', () => {
    const reservaCards = document.querySelectorAll('.reserva-card');
    
    reservaCards.forEach(card => {
        const btnMore = card.querySelector('.btn-more');
        btnMore.onclick = () => {
            // Obter dados da reserva do card
            const reserva = {
                nome: card.querySelector('.info h3').textContent,
                status: card.querySelector('.status-badge').textContent,
                horario: card.querySelector('.detail-item:nth-child(1) span:last-child').textContent,
                servico: card.querySelector('.detail-item:nth-child(2) span:last-child').textContent,
                valor: card.querySelector('.detail-item:nth-child(3) span:last-child').textContent,
                telefone: '(11) 99999-9999', // Exemplo
                observacoes: 'Cliente solicitou corte com franja assimétrica.' // Exemplo
            };
            
            abrirDetalhesReserva(reserva);
        };
    });

    // Eventos para os botões de ação
    document.getElementById('btn-cancelar-reserva').onclick = () => {
        mostrarNotificacao('sucesso', 'Reserva cancelada com sucesso!');
        document.getElementById('modal-detalhes-reserva').style.display = 'none';
    };

    document.getElementById('btn-confirmar-reserva').onclick = () => {
        mostrarNotificacao('sucesso', 'Reserva confirmada com sucesso!');
        document.getElementById('modal-detalhes-reserva').style.display = 'none';
    };

    // Inicialização
    carregarSaloes();
});

document.addEventListener('DOMContentLoaded', function() {
    // Elementos do DOM
    const btnNovoSalao = document.getElementById('btn-novo-salao');
    const modalSalao = document.getElementById('modal-salao');
    const formSalao = document.getElementById('form-salao');
    const saloesGrid = document.querySelector('.saloes-grid');

    // Funções auxiliares
    function carregarSaloes() {
        fetch('/api/saloes')
            .then(response => response.json())
            .then(saloes => {
                saloesGrid.innerHTML = '';
                saloes.forEach(salao => {
                    const card = criarCardSalao(salao);
                    saloesGrid.appendChild(card);
                });
            })
            .catch(error => console.error('Erro ao carregar salões:', error));
    }

    function criarCardSalao(salao) {
        const card = document.createElement('div');
        card.className = 'salao-card';
        card.innerHTML = `
            <div class="salao-info">
                <h3>${salao.nome}</h3>
                <p>${salao.endereco}</p>
                <p>${salao.telefone}</p>
                <span class="status ${salao.status}">${salao.status}</span>
            </div>
            <div class="salao-actions">
                <button class="btn-edit" onclick="editarSalao(${salao.id})">
                    <span class="material-icons-sharp">edit</span>
                </button>
                <button class="btn-delete" onclick="deletarSalao(${salao.id})">
                    <span class="material-icons-sharp">delete</span>
                </button>
            </div>
        `;
        return card;
    }

    // Event Listeners
    btnNovoSalao.addEventListener('click', () => {
        document.getElementById('modal-titulo').textContent = 'Novo Salão';
        document.getElementById('salao-id').value = '';
        fotosSelecionadas = [];
        atualizarPreviewFotos();
        modalSalao.style.display = 'block';
    });

    formSalao.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            nome: document.getElementById('nome').value,
            endereco: document.getElementById('endereco').value,
            telefone: document.getElementById('telefone').value,
            status: document.getElementById('status').value
        };

        const salaoId = document.getElementById('salao-id').value;
        const url = salaoId ? `/api/saloes/${salaoId}` : '/api/saloes';
        const method = salaoId ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            modalSalao.style.display = 'none';
            formSalao.reset();
            carregarSaloes();
        })
        .catch(error => console.error('Erro ao salvar salão:', error));
    });

    // Fechar modal ao clicar no X
    document.querySelector('.close').addEventListener('click', () => {
        modalSalao.style.display = 'none';
    });

    // Fechar modal ao clicar fora dele
    window.addEventListener('click', (e) => {
        if (e.target === modalSalao) {
            modalSalao.style.display = 'none';
        }
    });

    // Carregar salões ao iniciar
    carregarSaloes();
});

// Funções globais
async function editSalao(id) {
    try {
        const response = await fetch(`/admin/saloes/${id}/view`);
        if (!response.ok) {
            throw new Error('Erro ao carregar dados do salão');
        }
        
        const salao = await response.json();
        
        // Preencher formulário
        const form = document.getElementById('salao-modal-add-form');
        if (!form) return;
        
        form.action = `/admin/saloes/${id}`;
        form.method = 'POST';
        
        // Adicionar método PUT
        const methodInput = form.querySelector('input[name="_method"]');
        if (methodInput) {
            methodInput.value = 'PUT';
        } else {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_method';
            input.value = 'PUT';
            form.appendChild(input);
        }
        
        // Preencher campos
        form.querySelector('#salao-modal-add-nome').value = salao.nome;
        form.querySelector('#salao-modal-add-telefone').value = salao.telefone;
        form.querySelector('#salao-modal-add-email').value = salao.email;
        form.querySelector('#salao-modal-add-descricao').value = salao.descricao;
        form.querySelector('#salao-modal-add-endereco').value = salao.endereco;
        form.querySelector('#salao-modal-add-bairro').value = salao.bairro;
        form.querySelector('#salao-modal-add-cidade').value = salao.cidade;
        
        // Preencher coordenadas
        form.querySelector('#salao-modal-add-latitude').value = salao.latitude;
        form.querySelector('#salao-modal-add-longitude').value = salao.longitude;
        
        // Atualizar display de coordenadas
        document.querySelector('#salao-modal-add-lat-display').textContent = salao.latitude;
        document.querySelector('#salao-modal-add-lng-display').textContent = salao.longitude;
        
        // Marcar comodidades
        if (salao.comodidades) {
            salao.comodidades.forEach(comodidade => {
                const checkbox = form.querySelector(`input[name="comodidades[]"][value="${comodidade.slug}"]`);
                if (checkbox) checkbox.checked = true;
            });
        }
        
        // Preencher horários
        if (salao.horarios) {
            salao.horarios.forEach(horario => {
                const diaToggle = form.querySelector(`input[data-dia="${horario.dia_semana}"]`);
                if (diaToggle) {
                    diaToggle.checked = true;
                    const horariosDiv = document.getElementById(`salao-modal-add-horarios-${horario.dia_semana}`);
                    if (horariosDiv) {
                        const inputs = horariosDiv.querySelectorAll('input[type="time"]');
                        inputs[0].value = horario.hora_abertura;
                        inputs[1].value = horario.hora_fechamento;
                        inputs.forEach(input => input.disabled = false);
                    }
                }
            });
        }
        
        // Mostrar fotos existentes
        if (salao.imagens) {
            const previewContainer = document.getElementById('salao-modal-add-preview-container');
            if (previewContainer) {
                previewContainer.innerHTML = '';
                salao.imagens.forEach(imagem => {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    previewItem.innerHTML = `
                        <img src="${imagem.imagem_url}" alt="Preview">
                        <button type="button" class="btn-remover-foto" onclick="removerFotoExistente(${imagem.id})">
                            <span class="material-icons-sharp">close</span>
                        </button>
                    `;
                    previewContainer.appendChild(previewItem);
                });
            }
        }
        
        openModal('salao-modal-add');
    } catch (error) {
        console.error('Erro ao carregar salão:', error);
        alert('Erro ao carregar dados do salão. Por favor, tente novamente.');
    }
}

async function deleteSalao(id) {
    if (!confirm('Tem certeza que deseja excluir este salão?')) return;
    
    try {
        const response = await fetch(`/admin/saloes/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        if (!response.ok) {
            throw new Error('Erro ao excluir salão');
        }
        
        carregarSaloes();
        alert('Salão excluído com sucesso!');
    } catch (error) {
        console.error('Erro ao excluir salão:', error);
        alert('Erro ao excluir salão. Por favor, tente novamente.');
    }
}

function atualizarPreviewFotos() {
    const previewContainer = document.getElementById('preview-container');
    if (!previewContainer) return;
    
    previewContainer.innerHTML = '';
    fotosSelecionadas.forEach((foto, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewItem = document.createElement('div');
            previewItem.className = 'preview-item';
            
            const img = document.createElement('img');
            img.src = e.target.result;
            
            const removeBtn = document.createElement('button');
            removeBtn.className = 'btn-remover-foto';
            removeBtn.innerHTML = '<span class="material-icons-sharp">close</span>';
            removeBtn.onclick = function() {
                previewItem.remove();
                fotosSelecionadas.splice(index, 1);
            };
            
            previewItem.appendChild(img);
            previewItem.appendChild(removeBtn);
            previewContainer.appendChild(previewItem);
        };
        reader.readAsDataURL(foto);
    });
}

function initMap(containerId = 'salao-modal-add-map') {
    const mapContainer = document.getElementById(containerId);
    if (!mapContainer) return;

    // Coordenadas iniciais (centro de Maputo)
    const initialLat = -25.9692;
    const initialLng = 32.5732;

    map = L.map(containerId).setView([initialLat, initialLng], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Adicionar marcador ao clicar no mapa
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        updateMarker(lat, lng);
        updateCoordinatesDisplay(lat, lng);
        updateCoordinatesInputs(lat, lng);
    });
}

function updateMarker(lat, lng) {
    if (marker) {
        map.removeLayer(marker);
    }
    
    marker = L.marker([lat, lng]).addTo(map);
    map.setView([lat, lng], map.getZoom());
}

function updateCoordinatesDisplay(lat, lng) {
    document.getElementById('salao-modal-add-lat-display').textContent = lat.toFixed(6);
    document.getElementById('salao-modal-add-lng-display').textContent = lng.toFixed(6);
}

function updateCoordinatesInputs(lat, lng) {
    document.getElementById('salao-modal-add-latitude').value = lat;
    document.getElementById('salao-modal-add-longitude').value = lng;
}

function getCurrentLocation() {
    if (!navigator.geolocation) {
        alert('Geolocalização não é suportada pelo seu navegador');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            updateMarker(lat, lng);
            updateCoordinatesDisplay(lat, lng);
            updateCoordinatesInputs(lat, lng);
        },
        function(error) {
            let message = 'Erro ao obter localização';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    message = 'Permissão para geolocalização negada';
                    break;
                case error.POSITION_UNAVAILABLE:
                    message = 'Localização indisponível';
                    break;
                case error.TIMEOUT:
                    message = 'Tempo esgotado ao tentar obter localização';
                    break;
            }
            alert(message);
        }
    );
}

// Inicializar mapa quando o modal for aberto
document.addEventListener('DOMContentLoaded', function() {
    const addModal = document.getElementById('salao-modal-add');
    if (addModal) {
        addModal.addEventListener('show', function() {
            setTimeout(() => {
                initMap();
            }, 100);
        });
    }
});

function toggleHorario(checkbox, prefix) {
    const dia = checkbox.dataset.dia;
    const horariosDiv = document.getElementById(`${prefix}horarios-${dia}`);
    if (!horariosDiv) return;
    
    const inputs = horariosDiv.querySelectorAll('input[type="time"]');
    inputs.forEach(input => {
        input.disabled = !checkbox.checked;
        if (!checkbox.checked) {
            input.value = '';
        }
    });
}

// Função para formatar horários
function formatarHorario(hora) {
    if (!hora) return '';
    return hora.substring(0, 5); // Retorna apenas HH:mm
}

// Função para validar horários
function validarHorarios(form) {
    const dias = ['domingo', 'segunda', 'terca', 'quarta', 'quinta', 'sexta', 'sabado'];
    let horarioValido = true;
    
    dias.forEach(dia => {
        const toggle = form.querySelector(`input[data-dia="${dia}"]`);
        if (toggle && toggle.checked) {
            const horariosDiv = document.getElementById(`salao-modal-add-horarios-${dia}`);
            if (horariosDiv) {
                const [abreInput, fechaInput] = horariosDiv.querySelectorAll('input[type="time"]');
                const abre = abreInput.value;
                const fecha = fechaInput.value;
                
                if (!abre || !fecha) {
                    alert(`Por favor, preencha os horários de ${dia}`);
                    horarioValido = false;
                    return;
                }
                
                if (abre >= fecha) {
                    alert(`O horário de abertura deve ser menor que o de fechamento em ${dia}`);
                    horarioValido = false;
                    return;
                }
            }
        }
    });
    
    return horarioValido;
}

// Adicionar validação ao submit do formulário
document.getElementById('salao-modal-add-form').addEventListener('submit', function(e) {
    if (!validarHorarios(this)) {
        e.preventDefault();
    }
});

// Adicionar evento de submit ao formulário quando o documento for carregado
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('salao-modal-add-form');
    if (form) {
        form.addEventListener('submit', handleSubmit);
    }
});
