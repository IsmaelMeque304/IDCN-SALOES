// Variáveis globais
let servicos = [];
let saloes = [];
let servicoEditando = null;
let fotosSelecionadas = [];

// Elementos DOM
const tabelaServicos = document.getElementById('tabela-servicos');
const formServico = document.getElementById('form-servico');
const modalServico = document.getElementById('modal-servico');
const modalConfirmarExclusao = document.getElementById('modal-confirmar-exclusao');
const modalTitulo = document.getElementById('modal-titulo');
const btnAdicionar = document.getElementById('btn-adicionar-servico');
const btnCancelar = document.getElementById('btn-cancelar');
const closeModal = document.querySelector('.close-modal');
const selectSalao = document.getElementById('salao');
const uploadArea = document.getElementById('upload-area');
const inputFotos = document.getElementById('fotos');
const previewContainer = document.getElementById('preview-container');
const btnFecharConfirmacao = document.getElementById('btn-fechar-confirmacao');
const btnCancelarExclusao = document.getElementById('btn-cancelar-exclusao');
const btnConfirmarExclusao = document.getElementById('btn-confirmar-exclusao');

// Event Listeners
document.addEventListener('DOMContentLoaded', async () => {
    await carregarSaloes();
    await carregarServicos();
    inicializarEventListeners();
});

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
    if (!previewContainer) return;
    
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

btnAdicionar.addEventListener('click', () => abrirModal());
btnCancelar.addEventListener('click', () => fecharModal());
closeModal.addEventListener('click', () => fecharModal());

formServico.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(formServico);
    const servico = {
        nome: formData.get('nome'),
        descricao: formData.get('descricao'),
        duracao: parseInt(formData.get('duracao')),
        preco: parseFloat(formData.get('preco')),
        categoria: formData.get('categoria'),
        salaoId: parseInt(formData.get('salao')),
        fotos: fotosSelecionadas.map(foto => ({
            url: foto.preview,
            file: foto.file
        }))
    };

    try {
        if (servicoEditando) {
            await atualizarServico(servicoEditando.id, servico);
        } else {
            await criarServico(servico);
        }
        fecharModal();
        carregarServicos();
    } catch (error) {
        console.error('Erro ao salvar serviço:', error);
        alert('Erro ao salvar serviço. Tente novamente mais tarde.');
    }
});

// Funções de CRUD
async function carregarSaloes() {
    try {
        const response = await fetch('http://localhost:3000/saloes');
        if (!response.ok) {
            throw new Error('Erro ao carregar salões');
        }
        saloes = await response.json();
        
        if (selectSalao) {
            selectSalao.innerHTML = `
                <option value="">Selecione um salão</option>
                ${saloes.map(salao => `
                    <option value="${salao.id}">${salao.nome}</option>
                `).join('')}
            `;
        }
    } catch (error) {
        console.error('Erro ao carregar salões:', error);
        // Dados de exemplo para desenvolvimento
        saloes = [
            { id: 1, nome: 'Salão Estrela' },
            { id: 2, nome: 'Espaço Glamour' },
            { id: 3, nome: 'Beleza VIP' }
        ];
        
        if (selectSalao) {
            selectSalao.innerHTML = `
                <option value="">Selecione um salão</option>
                ${saloes.map(salao => `
                    <option value="${salao.id}">${salao.nome}</option>
                `).join('')}
            `;
        }
    }
}

async function carregarServicos() {
    try {
        // Dados fictícios de salões para referenciar nos serviços
        const saloes = [
            { id: 1, nome: 'Salão Estrela' },
            { id: 2, nome: 'Espaço Glamour' },
            { id: 3, nome: 'Beleza VIP' }
        ];

        // Dados fictícios de serviços
        const servicos = Array.from({ length: 8 }, (_, i) => ({
            id: i + 1,
            nome: `Serviço ${i + 1}`,
            descricao: `Descrição do serviço ${i + 1}`,
            preco: (30 + i * 5),
            categoria: 'beleza',
            salaoId: saloes[i % saloes.length].id
        }));
        
        if (tabelaServicos) {
            tabelaServicos.innerHTML = servicos.map(servico => {
                const salao = saloes.find(s => s.id === servico.salaoId);
                return `
                    <tr>
                        <td>${servico.nome}</td>
                        <td>${servico.descricao}</td>
                        <td>R$ ${servico.preco.toFixed(2)}</td>
                        <td>${salao ? salao.nome : 'Salão não encontrado'}</td>
                        <td>
                            <button class="btn-editar" onclick="editarServico(${servico.id})">
                                <span class="material-icons-sharp">edit</span>
                            </button>
                            <button class="btn-excluir" onclick="abrirModalConfirmacao('${servico._id}')">
                                <span class="material-icons-sharp">delete</span>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }
    } catch (error) {
        console.error('Erro ao carregar serviços:', error);
        if (tabelaServicos) {
            tabelaServicos.innerHTML = '<tr><td colspan="6">Erro ao carregar serviços. Tente novamente mais tarde.</td></tr>';
        }
    }
}

async function criarServico(servico) {
    const response = await fetch('http://localhost:3000/servicos', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(servico)
    });

    if (!response.ok) {
        throw new Error('Erro ao criar serviço');
    }
}

async function atualizarServico(id, servico) {
    const response = await fetch(`http://localhost:3000/servicos/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(servico)
    });

    if (!response.ok) {
        throw new Error('Erro ao atualizar serviço');
    }
}

async function excluirServico(id) {
    if (!confirm('Tem certeza que deseja excluir este serviço?')) {
        return;
    }

    try {
        const response = await fetch(`http://localhost:3000/servicos/${id}`, {
            method: 'DELETE'
        });

        if (!response.ok) {
            throw new Error('Erro ao excluir serviço');
        }

        carregarServicos();
    } catch (error) {
        console.error('Erro ao excluir serviço:', error);
        alert('Erro ao excluir serviço. Tente novamente mais tarde.');
    }
}

// Funções auxiliares
function abrirModal(servico = null) {
    if (!modalServico || !modalTitulo || !formServico) return;

    servicoEditando = servico;
    modalTitulo.textContent = servico ? 'Editar Serviço' : 'Adicionar Novo Serviço';
    modalServico.style.display = 'block';

    if (servico) {
        formServico.nome.value = servico.nome;
        formServico.descricao.value = servico.descricao;
        formServico.duracao.value = servico.duracao;
        formServico.preco.value = servico.preco;
        formServico.categoria.value = servico.categoria;
        formServico.salao.value = servico.salaoId;
        
        // Limpar previews existentes
        if (previewContainer) {
            previewContainer.innerHTML = '';
        }
        fotosSelecionadas = [];
        
        // Adicionar previews das fotos existentes
        if (servico.fotos && previewContainer) {
            servico.fotos.forEach(foto => {
                const preview = document.createElement('div');
                preview.className = 'preview-item';
                preview.innerHTML = `
                    <img src="${foto.url}" alt="Preview">
                    <button type="button" class="btn-remover-foto">×</button>
                `;
                previewContainer.appendChild(preview);
                fotosSelecionadas.push({
                    preview: foto.url
                });
            });
        }
    } else {
        formServico.reset();
        if (previewContainer) {
            previewContainer.innerHTML = '';
        }
        fotosSelecionadas = [];
    }
}

function fecharModal() {
    if (!modalServico) return;

    modalServico.style.display = 'none';
    servicoEditando = null;
    formServico.reset();
    if (previewContainer) {
        previewContainer.innerHTML = '';
    }
    fotosSelecionadas = [];
}

function editarServico(id) {
    const servico = servicos.find(s => s.id === id);
    if (servico) {
        abrirModal(servico);
    }
}

function inicializarEventListeners() {
    // Eventos do modal de confirmação
    btnFecharConfirmacao?.addEventListener('click', fecharModalConfirmacao);
    btnCancelarExclusao?.addEventListener('click', fecharModalConfirmacao);
    btnConfirmarExclusao?.addEventListener('click', confirmarExclusao);
}

// Funções do modal de confirmação
function abrirModalConfirmacao(id) {
    servicoEditando = id;
    modalConfirmarExclusao.style.display = 'block';
}

function fecharModalConfirmacao() {
    if (!modalConfirmarExclusao) return;
    modalConfirmarExclusao.style.display = 'none';
    servicoEditando = null;
}

async function confirmarExclusao() {
    if (!servicoEditando) return;

    try {
        const response = await fetch(`http://localhost:3000/servicos/${servicoEditando}`, {
            method: 'DELETE'
        });

        if (!response.ok) {
            throw new Error('Erro ao excluir serviço');
        }

        fecharModalConfirmacao();
        carregarServicos();
        mostrarNotificacao('Sucesso', 'Serviço excluído com sucesso!');
    } catch (error) {
        console.error('Erro ao excluir serviço:', error);
        mostrarNotificacao('Erro', 'Erro ao excluir serviço. Tente novamente mais tarde.');
    }
}

// Função para mostrar notificação
function mostrarNotificacao(titulo, mensagem) {
    const modal = document.getElementById('modal-notificacao');
    const tituloElement = document.getElementById('notificacao-titulo');
    const mensagemElement = document.getElementById('notificacao-mensagem');
    const btnFechar = document.getElementById('btn-fechar-notificacao');

    tituloElement.textContent = titulo;
    mensagemElement.textContent = mensagem;

    modal.style.display = 'block';

    btnFechar.onclick = () => {
        modal.style.display = 'none';
    };

    // Fechar o modal ao clicar fora
    window.onclick = (event) => {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    };
}
