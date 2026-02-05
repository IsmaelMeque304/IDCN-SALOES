// Variáveis globais para o modal
let agendarModal = null;
let agendarModalInstance = null;
let participantesContainer = null;
let btnAddParticipante = null;

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded');
    
    // Inicialização das variáveis globais
    agendarModal = document.getElementById('agendarModal');
    participantesContainer = document.getElementById('participantesContainer');
    btnAddParticipante = document.getElementById('btnAddParticipante');
    const servicosContainer = document.getElementById('servicosContainer');
    const resumoAgendamento = document.getElementById('resumoAgendamento');
    const formAgendamento = document.getElementById('formAgendamento');
    const salaoId = agendarModal?.getAttribute('data-salao-id');
    
    console.log('Modal element:', agendarModal);
    console.log('Bootstrap:', typeof bootstrap);
    
    // Array para armazenar os serviços selecionados
    let servicosSelecionados = [];
    
    if (agendarModal) {
        try {
            agendarModalInstance = new bootstrap.Modal(agendarModal, {
                backdrop: 'static',
                keyboard: false
            });
            console.log('Modal instance created:', agendarModalInstance);
        } catch (error) {
            console.error('Erro ao criar modal:', error);
        }
    }

    // Galeria: troca da imagem principal ao clicar na miniatura
    const mainImage = document.querySelector('.main-image');
    const miniThumbs = document.querySelectorAll('.mini-thumb');
    
    if (mainImage && miniThumbs.length > 0) {
        miniThumbs[0].classList.add('active');
        
        miniThumbs.forEach(thumb => {
            thumb.addEventListener('click', function() {
                miniThumbs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                mainImage.src = this.src;
            });
        });
    }

    // Gerenciamento das Tabs
    const tabLinks = document.querySelectorAll('#salaoTabs .nav-link');
    const tabPanes = document.querySelectorAll('.tab-pane');

    if (tabLinks.length > 0 && tabPanes.length > 0) {
        function switchTab(targetId) {
            tabLinks.forEach(link => link.classList.remove('active'));
            tabPanes.forEach(pane => pane.classList.remove('active'));

            const activeLink = document.querySelector(`[data-tab="${targetId}"]`);
            if (activeLink) {
                activeLink.classList.add('active');
            }

            const activePane = document.querySelector(targetId);
            if (activePane) {
                activePane.classList.add('active');
            }
        }

        tabLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('data-tab');
                if (targetId) {
                    switchTab(targetId);
                    history.pushState(null, null, targetId);
                }
            });
        });

        if (window.location.hash) {
            switchTab(window.location.hash);
        }
    }

    // Gerenciamento do Carrossel de Serviços
    const carousel = document.querySelector('#servicosCarousel');
    if (carousel) {
        const dots = carousel.querySelectorAll('.dot');
        
        carousel.addEventListener('slide.bs.carousel', function(e) {
            dots.forEach(dot => dot.classList.remove('active'));
            if (dots[e.to]) {
                dots[e.to].classList.add('active');
            }
        });
    }

    // Modal de Galeria de Serviço
    const galeriaModal = document.getElementById('galeriaServicoModal');
    if (galeriaModal) {
        galeriaModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            if (!button) return;

            const servicoId = button.getAttribute('data-servico-id');
            if (!servicoId) return;

            const modalCarousel = galeriaModal.querySelector('#galeriaServicoCarousel');
            const modalThumbs = galeriaModal.querySelector('.modal-thumbs');
            
            if (!modalCarousel || !modalThumbs) return;

            const carouselInner = modalCarousel.querySelector('.carousel-inner');
            if (!carouselInner) return;

            // Limpa o conteúdo anterior
            carouselInner.innerHTML = '';
            modalThumbs.innerHTML = '';
            
            // Busca as fotos do serviço
            fetch(`/api/servicos/${servicoId}/fotos`)
                .then(response => response.json())
                .then(data => {
                    if (data.fotos && data.fotos.length > 0) {
                        // Popula o carrossel
                        data.fotos.forEach((foto, index) => {
                            const itemDiv = document.createElement('div');
                            itemDiv.className = `carousel-item ${index === 0 ? 'active' : ''}`;
                            itemDiv.innerHTML = `
                                <img src="${foto.url}" class="d-block w-100" alt="Foto do serviço">
                            `;
                            carouselInner.appendChild(itemDiv);
                            
                            // Adiciona thumbnail
                            const thumb = document.createElement('img');
                            thumb.src = foto.url;
                            thumb.className = 'modal-thumb';
                            thumb.onclick = () => {
                                const carouselInstance = bootstrap.Carousel.getInstance(modalCarousel);
                                if (carouselInstance) {
                                    carouselInstance.to(index);
                                }
                            };
                            modalThumbs.appendChild(thumb);
                        });
                    } else {
                        carouselInner.innerHTML = `
                            <div class="carousel-item active">
                                <div class="no-images-placeholder">
                                    <i class="fas fa-image"></i>
                                    <p>Nenhuma foto disponível</p>
                                </div>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Erro ao carregar fotos:', error);
                    carouselInner.innerHTML = `
                        <div class="carousel-item active">
                            <div class="error-placeholder">
                                <i class="fas fa-exclamation-circle"></i>
                                <p>Erro ao carregar as fotos</p>
                            </div>
                        </div>
                    `;
                });
        });
    }

    // Função para criar um novo participante
    function criarParticipante(index) {
        const participanteHtml = `
            <div class="participante-block card mb-4" data-index="${index}">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Cliente ${index}</h5>
                    <button type="button" class="btn btn-sm btn-outline-danger remover-participante">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nome do Cliente</label>
                            <input type="text" class="form-control" name="participantes[${index}][nome]" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apelido</label>
                            <input type="text" class="form-control" name="participantes[${index}][apelido]">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="participantes[${index}][email]" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telefone</label>
                            <input type="tel" class="form-control" name="participantes[${index}][telefone]" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6>Serviços do Cliente</h6>
                        <div class="servicos-participante row g-3" data-index="${index}">
                            <!-- Serviços serão carregados dinamicamente -->
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6>Data e Hora</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Data</label>
                                <input type="date" class="form-control" name="participantes[${index}][data]" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hora</label>
                                <input type="time" class="form-control" name="participantes[${index}][hora]" required>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6>Observações</h6>
                        <textarea class="form-control" name="participantes[${index}][observacoes]" rows="3"></textarea>
                    </div>
                </div>
            </div>
        `;
        return participanteHtml;
    }

    // Função para atualizar o resumo da reserva
    function atualizarResumoReserva() {
        const resumoContainer = document.getElementById('resumoReserva');
        if (!resumoContainer) return;

        let totalGeral = 0;
        const resumo = [];

        document.querySelectorAll('.participante-block').forEach(participante => {
            const nomeInput = participante.querySelector('input[name="nome"]');
            const nome = nomeInput?.value || 'Participante';
            const servicos = participante.querySelectorAll('.servicos-selecionados .badge');
            
            if (servicos.length > 0) {
                let totalParticipante = 0;
                const servicosParticipante = [];

                servicos.forEach(badge => {
                    const precoText = badge.textContent.split('-')[1]?.trim();
                    if (precoText) {
                        const preco = parseFloat(precoText.replace('MT', '').replace(',', '.'));
                        if (!isNaN(preco)) {
                            totalParticipante += preco;
                            servicosParticipante.push(badge.textContent.split('-')[0].trim());
                        }
                    }
                });

                totalGeral += totalParticipante;
                resumo.push(`
                    <div class="mb-3">
                        <strong>${nome}</strong>
                        <div class="ms-3">
                            ${servicosParticipante.map(s => `<div>${s}</div>`).join('')}
                            <div class="text-end"><strong>Total: MT ${totalParticipante.toFixed(2)}</strong></div>
                        </div>
                    </div>
                `);
            }
        });

        resumoContainer.innerHTML = resumo.length > 0 
            ? `
                ${resumo.join('')}
                <div class="total-geral text-end">
                    <h5>Total Geral: MT ${totalGeral.toFixed(2)}</h5>
                </div>
            `
            : '<p class="text-muted">Nenhum serviço selecionado</p>';
    }

    // Event listener para remover serviços
    document.addEventListener('click', function(e) {
        if (e.target.matches('.btn-close[data-servico-id]')) {
            e.target.closest('.badge').remove();
            atualizarResumoReserva();
        }
    });

    // Observar mudanças nos participantes para atualizar o resumo
    const observerConfig = { childList: true, subtree: true };
    const observer = new MutationObserver(() => atualizarResumoReserva());
    if (participantesContainer) {
        observer.observe(participantesContainer, observerConfig);
    }

    // Função para atualizar o resumo
    function atualizarResumo() {
        const resumoAgendamento = document.getElementById('resumoAgendamento');
        if (!resumoAgendamento) return;

        // Calcular totais
        const total = servicosSelecionados.reduce((sum, servico) => {
            const preco = parseFloat(servico.preco) || 0;
            return sum + preco;
        }, 0);
        const duracaoTotal = servicosSelecionados.reduce((sum, servico) => {
            const duracao = parseInt(servico.duracao) || 0;
            return sum + duracao;
        }, 0);

        // Atualizar o botão de confirmação
        const btnConfirmar = document.querySelector('#formAgendamento button[type="submit"]');
        if (btnConfirmar) {
            if (servicosSelecionados.length === 0) {
                btnConfirmar.disabled = true;
                btnConfirmar.classList.add('btn-secondary');
                btnConfirmar.classList.remove('btn-primary');
            } else {
                btnConfirmar.disabled = false;
                btnConfirmar.classList.add('btn-primary');
                btnConfirmar.classList.remove('btn-secondary');
            }
        }

        // Atualizar o resumo
        resumoAgendamento.innerHTML = `
            <div class="mb-3">
                <h6 class="fw-bold mb-2">Serviços Selecionados:</h6>
                ${servicosSelecionados.length > 0 
                    ? servicosSelecionados.map(servico => {
                        const preco = parseFloat(servico.preco) || 0;
                        const duracao = parseInt(servico.duracao) || 0;
                        return `
                            <div class="servico-item d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <span class="fw-medium">${servico.nome}</span>
                                    <small class="text-muted d-block">
                                        <i class="far fa-clock me-1"></i>${duracao} min
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="text-pink fw-bold">${preco.toFixed(2)} MT</span>
                                </div>
                            </div>
                        `;
                    }).join('')
                    : '<p class="text-muted mb-0">Nenhum serviço selecionado</p>'
                }
            </div>
            ${servicosSelecionados.length > 0 ? `
                <div class="total d-flex justify-content-between align-items-center pt-3 border-top">
                    <div>
                        <strong>Total:</strong>
                        <br>
                        <small class="text-muted">
                            <i class="far fa-clock me-1"></i>Duração total: ${duracaoTotal} min
                        </small>
                    </div>
                    <div class="h5 mb-0 text-pink">${total.toFixed(2)} MT</div>
                </div>
            ` : ''}
        `;
    }

    // Adicionar serviço ao participante
    document.querySelectorAll('.btn-add-servico').forEach(button => {
        button.addEventListener('click', function() {
            const participanteBlock = this.closest('.participante-block');
            const servicoSelect = participanteBlock.querySelector('.servico-select');
            const servicosSelecionados = participanteBlock.querySelector('.servicos-selecionados');
            
            if (servicoSelect.value) {
                const servicoOption = servicoSelect.options[servicoSelect.selectedIndex];
                const servicoId = servicoSelect.value;
                const servicoNome = servicoOption.text;
                
                const servicoBadge = document.createElement('span');
                servicoBadge.className = 'badge bg-pink me-2 mb-2';
                servicoBadge.innerHTML = `
                    ${servicoNome}
                    <button type="button" class="btn-close btn-close-white ms-2" data-servico-id="${servicoId}"></button>
                `;
                servicosSelecionados.appendChild(servicoBadge);
                
                // Remove o serviço da lista de opções
                servicoSelect.remove(servicoSelect.selectedIndex);
            }
        });
    });

    // Função para carregar horários disponíveis
    async function carregarHorariosDisponiveis(data, salaoId) {
        try {
            const response = await fetch(`/api/saloes/${salaoId}/horarios-disponiveis?data=${data}`);
            if (!response.ok) throw new Error('Erro ao carregar horários');
            const horarios = await response.json();
            
            // Atualizar interface com os horários
            const horariosContainer = document.getElementById('horariosContainer');
            if (!horariosContainer) return;

            if (horarios.length === 0) {
                horariosContainer.innerHTML = `
                    <div class="text-center p-3 text-muted">
                        <i class="fas fa-calendar-times fa-2x mb-2"></i>
                        <p>Nenhum horário disponível nesta data</p>
                    </div>`;
                return;
            }

            // Criar grid de horários
            horariosContainer.innerHTML = `
                <div class="salao-modal-horario-funcionamento">
                    <div class="salao-modal-dia-horario">
                        <div class="salao-modal-horarios">
                            ${horarios.map(horario => `
                                <div class="horario-item ${horario.disponivel ? '' : 'disabled'}" 
                                     data-horario="${horario.horario}">
                                    <div class="horario-texto">${horario.horario}</div>
                                    <div class="horario-status">
                                        ${horario.disponivel ? 'Disponível' : 'Ocupado'}
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;

            // Adicionar event listeners para seleção de horário
            horariosContainer.querySelectorAll('.horario-item').forEach(item => {
                if (!item.classList.contains('disabled')) {
                    item.addEventListener('click', function() {
                        horariosContainer.querySelectorAll('.horario-item').forEach(i => i.classList.remove('selected'));
                        this.classList.add('selected');
                        const horarioSelecionado = this.getAttribute('data-horario');
                        // Atualizar input hidden
                        const horarioInput = document.querySelector('input[name="horario"]');
                        if (horarioInput) {
                            horarioInput.value = horarioSelecionado;
                        } else {
                            // Se não existir, criar um input hidden
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'horario';
                            input.value = horarioSelecionado;
                            horariosContainer.parentElement.appendChild(input);
                        }
                        // Mostrar resumo
                        const dataAgendamento = document.getElementById('dataAgendamento');
                        const resumoSelecao = document.getElementById('resumoSelecao');
                        const resumoDataHora = document.getElementById('resumoDataHora');
                        if (dataAgendamento && resumoSelecao && resumoDataHora) {
                            const dataFormatada = new Date(dataAgendamento.value).toLocaleDateString('pt-BR');
                            resumoDataHora.textContent = `${dataFormatada} às ${horarioSelecionado}`;
                            resumoSelecao.style.display = 'block';
                        }
                    });
                }
            });
        } catch (error) {
            console.error('Erro ao carregar horários:', error);
            const horariosContainer = document.getElementById('horariosContainer');
            if (horariosContainer) {
                horariosContainer.innerHTML = `
                    <div class="text-center p-3 text-danger">
                        <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                        <p>Erro ao carregar horários. Tente novamente.</p>
                    </div>`;
            }
        }
    }

    // Inicializar listeners e carregamento de serviços/participantes ao exibir o modal
    if (agendarModal) {
        agendarModal.addEventListener('shown.bs.modal', function () {
            // Carregar serviços
            if (typeof carregarServicos === 'function') {
                carregarServicos();
            }
            // Adicionar participante
            const btnAddParticipante = document.getElementById('btnAddParticipante');
            if (btnAddParticipante) {
                btnAddParticipante.onclick = function() {
                    const participantesContainer = document.getElementById('participantesContainer');
                    if (participantesContainer && typeof criarParticipante === 'function') {
                        const participanteCount = participantesContainer.children.length;
                        const novoParticipante = criarParticipante(participanteCount + 1);
                        participantesContainer.appendChild(novoParticipante);
                    }
                };
            }
            // Carregar horários para a data atual
            const dataInput = document.getElementById('dataAgendamento');
            const salaoId = agendarModal.getAttribute('data-salao-id');
            if (dataInput && salaoId) {
                dataInput.onchange = null;
                dataInput.addEventListener('change', function() {
                    carregarHorariosDisponiveis(this.value, salaoId);
                });
                const hoje = new Date().toISOString().split('T')[0];
                dataInput.value = hoje;
                carregarHorariosDisponiveis(hoje, salaoId);
            }
        });
    }

    // Função para carregar os serviços
    async function carregarServicos() {
        console.log('Função carregarServicos chamada');
        try {
            const servicosContainer = document.getElementById('servicosContainer');
            console.log('Container de serviços:', servicosContainer);
            
            if (!servicosContainer) {
                console.error('Container de serviços não encontrado');
                return;
            }

            // Limpar o container
            servicosContainer.innerHTML = '<div class="col-12"><div class="text-center"><i class="fas fa-spinner fa-spin"></i> Carregando serviços...</div></div>';

            // Carregar serviços do HTML já renderizado
            const servicosCards = document.querySelectorAll('.service-card');
            console.log('Cards de serviços encontrados:', servicosCards.length);

            const servicosDisponiveis = Array.from(servicosCards).map(card => {
                const servicoId = card.querySelector('.btn-agendar-servico')?.getAttribute('data-servico-id');
                const servicoNome = card.querySelector('h6.fw-bold')?.textContent || '';
                const servicoPreco = card.querySelector('div[style*="color:#ff69b4"]')?.textContent || '';
                
                // Buscar a duração no card de serviço completo
                const servicoCardCompleto = document.querySelector(`.servico-card .btn-schedule[data-servico-id="${servicoId}"]`)?.closest('.servico-card');
                const servicoDuracao = servicoCardCompleto?.querySelector('.servico-duracao')?.textContent?.match(/\d+/)?.[0] || '0';
                const servicoDescricao = card.querySelector('p.text-muted')?.textContent || '';

                console.log('Serviço extraído:', {
                    id: servicoId,
                    nome: servicoNome,
                    preco: servicoPreco,
                    duracao: servicoDuracao,
                    descricao: servicoDescricao
                });

                return {
                    id: servicoId,
                    nome: servicoNome,
                    preco: servicoPreco,
                    duracao: servicoDuracao,
                    descricao: servicoDescricao
                };
            });

            console.log('Serviços disponíveis:', servicosDisponiveis);

            if (servicosDisponiveis.length === 0) {
                console.log('Nenhum serviço encontrado na página');
                servicosContainer.innerHTML = '<div class="col-12"><div class="alert alert-info">Nenhum serviço disponível</div></div>';
                return;
            }

            // Renderizar os serviços no modal
            servicosContainer.innerHTML = servicosDisponiveis.map(servico => `
                <div class="col-md-6 mb-3">
                    <div class="servico-mini-card ${servicosSelecionados.some(s => s.id === parseInt(servico.id)) ? 'selected' : ''}" 
                         data-servico-id="${servico.id}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="servico-nome mb-2">${servico.nome}</h6>
                                <div class="servico-preco text-pink fw-bold mb-1">${servico.preco}</div>
                                <div class="servico-duracao text-muted small">
                                    <i class="far fa-clock me-1"></i>${servico.duracao} min
                                </div>
                            </div>
                            <div class="servico-check">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');

            console.log('HTML renderizado:', servicosContainer.innerHTML);

            // Adicionar event listeners para seleção de serviços
            servicosContainer.querySelectorAll('.servico-mini-card').forEach(card => {
                card.addEventListener('click', function() {
                    this.classList.toggle('selected');
                    const servicoId = this.getAttribute('data-servico-id');
                    const servicoNome = this.querySelector('.servico-nome').textContent;
                    const servicoPreco = this.querySelector('.servico-preco').textContent;
                    const servicoDuracao = this.querySelector('.servico-duracao').textContent.match(/\d+/)[0];

                    if (this.classList.contains('selected')) {
                        servicosSelecionados.push({
                            id: parseInt(servicoId),
                            nome: servicoNome,
                            preco: parseFloat(servicoPreco.replace('MT', '').replace(',', '.')),
                            duracao: parseInt(servicoDuracao)
                        });
                    } else {
                        const index = servicosSelecionados.findIndex(s => s.id === parseInt(servicoId));
                        if (index > -1) {
                            servicosSelecionados.splice(index, 1);
                        }
                    }

                    atualizarResumo();
                });
            });

        } catch (error) {
            console.error('Erro ao carregar serviços:', error);
            if (servicosContainer) {
                servicosContainer.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-danger">
                            Erro ao carregar serviços. Tente novamente mais tarde.
                        </div>
                    </div>
                `;
            }
        }
    }

    // Manipular envio do formulário
    if (formAgendamento) {
        // Remove qualquer listener anterior para evitar múltiplos submits
        formAgendamento.onsubmit = null;
        formAgendamento.addEventListener('submit', async function(e) {
            e.preventDefault();
            const btnConfirmar = this.querySelector('button[type="submit"]');
            if (btnConfirmar) btnConfirmar.disabled = true;
            if (servicosSelecionados.length === 0) {
                document.getElementById('salao-modal-error-message').textContent = 'Por favor, selecione pelo menos um serviço.';
                abrirModalErro();
                if (btnConfirmar) btnConfirmar.disabled = false;
                return;
            }
            const formData = new FormData(this);
            formData.append('servicos', JSON.stringify(servicosSelecionados));
            formData.append('salao_id', salaoId);
            try {
                const response = await fetch('/api/agendamentos', {
                    method: 'POST',
                    body: formData
                });
                if (!response.ok) {
                    const errorData = await response.json().catch(() => ({}));
                    console.error('Erro ao criar agendamento:', errorData);
                    let mensagem = errorData.message || 'Erro ao criar agendamento. Tente novamente mais tarde.';
                    if (errorData.errors) {
                        mensagem += '<ul style="text-align:left; margin-top:10px;">';
                        for (const campo in errorData.errors) {
                            errorData.errors[campo].forEach(msg => {
                                mensagem += `<li>${msg}</li>`;
                            });
                        }
                        mensagem += '</ul>';
                    }
                    document.getElementById('salao-modal-error-message').innerHTML = mensagem;
                    abrirModalErro();
                    if (btnConfirmar) btnConfirmar.disabled = false;
                    return;
                }
                const data = await response.json();
                document.getElementById('codigoReserva').textContent = data.codigo_reserva || '';
                const modal = bootstrap.Modal.getInstance(agendarModal);
                modal.hide();
                setTimeout(() => {
                    document.querySelector('.btn-agendar')?.focus();
                }, 350);
                abrirModalSucesso();
                if (btnConfirmar) btnConfirmar.disabled = false;
            } catch (error) {
                console.error('Erro ao criar agendamento:', error);
                document.getElementById('salao-modal-error-message').textContent = 'Erro ao criar agendamento. Tente novamente mais tarde.';
                abrirModalErro();
                if (btnConfirmar) btnConfirmar.disabled = false;
            }
        });
    }

    // Botões de ação
    const btnFavoritar = document.querySelector('.btn-favoritar');
    if (btnFavoritar) {
        btnFavoritar.addEventListener('click', function() {
            const icon = this.querySelector('i');
            const span = this.querySelector('span');
            
            if (icon && span) {
                if (icon.classList.contains('far')) {
                    icon.classList.replace('far', 'fas');
                    span.textContent = 'Favoritado';
                    this.classList.add('active');
                } else {
                    icon.classList.replace('fas', 'far');
                    span.textContent = 'Favoritar';
                    this.classList.remove('active');
                }
            }
        });
    }

    const btnCompartilhar = document.querySelector('.btn-compartilhar');
    if (btnCompartilhar) {
        btnCompartilhar.addEventListener('click', async () => {
            try {
                if (navigator.share) {
                    await navigator.share({
                        title: document.title,
                        url: window.location.href
                    });
                } else {
                    await navigator.clipboard.writeText(window.location.href);
                    alert('Link copiado para a área de transferência!');
                }
            } catch (err) {
                console.error('Erro ao compartilhar:', err);
            }
        });
    }

    // Função para carregar serviços para um participante específico
    function carregarServicosParaParticipante(container) {
        const servicosCards = Array.from(document.querySelectorAll('.service-card'));
        
        if (servicosCards.length === 0) {
            container.innerHTML = '<div class="col-12"><div class="alert alert-info">Nenhum serviço disponível</div></div>';
            return;
        }

        container.innerHTML = servicosCards.map(card => {
            const servicoId = card.querySelector('.btn-agendar-servico')?.getAttribute('data-servico-id');
            const servicoNome = card.querySelector('h6.fw-bold')?.textContent || '';
            const servicoPreco = card.querySelector('div[style*="color:#ff69b4"]')?.textContent || '';
            const servicoCardCompleto = document.querySelector(`.servico-card .btn-schedule[data-servico-id="${servicoId}"]`)?.closest('.servico-card');
            const servicoDuracao = servicoCardCompleto?.querySelector('.servico-duracao')?.textContent?.match(/\d+/)?.[0] || '0';

            return `
                <div class="col-md-6">
                    <div class="servico-mini-card" data-servico-id="${servicoId}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="servico-nome mb-2">${servicoNome}</h6>
                                <div class="servico-preco text-pink fw-bold mb-1">${servicoPreco}</div>
                                <div class="servico-duracao text-muted small">
                                    <i class="far fa-clock me-1"></i>${servicoDuracao} min
                                </div>
                            </div>
                            <div class="servico-check">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        // Adicionar event listeners para seleção de serviços
        container.querySelectorAll('.servico-mini-card').forEach(card => {
            card.addEventListener('click', function() {
                this.classList.toggle('selected');
                const servicoId = this.getAttribute('data-servico-id');
                const servicoNome = this.querySelector('.servico-nome').textContent;
                const servicoPreco = this.querySelector('.servico-preco').textContent;
                const servicoDuracao = this.querySelector('.servico-duracao').textContent.match(/\d+/)[0];

                const participanteBlock = this.closest('.participante-block');
                const servicosSelecionados = participanteBlock.querySelector('.servicos-selecionados') || 
                    (() => {
                        const div = document.createElement('div');
                        div.className = 'servicos-selecionados mt-3';
                        participanteBlock.querySelector('.servicos-participante').after(div);
                        return div;
                    })();

                if (this.classList.contains('selected')) {
                    const badge = document.createElement('span');
                    badge.className = 'badge bg-pink me-2 mb-2';
                    badge.innerHTML = `
                        ${servicoNome} - ${servicoPreco}
                        <button type="button" class="btn-close btn-close-white ms-2" data-servico-id="${servicoId}"></button>
                    `;
                    servicosSelecionados.appendChild(badge);
                } else {
                    const badge = servicosSelecionados.querySelector(`.badge button[data-servico-id="${servicoId}"]`)?.closest('.badge');
                    if (badge) {
                        badge.remove();
                    }
                }

                atualizarResumo();
            });
        });
    }

    // Função para abrir o modal de erro com backdrop estático e garantir que não fique sombra presa
    function abrirModalErro() {
        const modalErrorEl = document.getElementById('salao-modal-error');
        if (modalErrorEl) {
            // Fecha se já estiver aberto
            const instance = bootstrap.Modal.getInstance(modalErrorEl);
            if (instance) instance.hide();
            // Remove backdrop manualmente se existir
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            const modalError = new bootstrap.Modal(modalErrorEl, {
                backdrop: 'static',
                keyboard: false
            });
            modalError.show();
        }
    }

    // Garante que ao fechar o modal, a sombra some
    const modalErrorEl = document.getElementById('salao-modal-error');
    if (modalErrorEl) {
        modalErrorEl.addEventListener('hidden.bs.modal', function () {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style = '';
        });
    }

    // Função para abrir o modal de sucesso com backdrop estático
    function abrirModalSucesso() {
        const modalSuccessEl = document.getElementById('salao-modal-success');
        if (modalSuccessEl) {
            const modalSuccess = new bootstrap.Modal(modalSuccessEl, {
                backdrop: 'static',
                keyboard: false
            });
            modalSuccess.show();
        }
    }

    const participantesContainer = document.getElementById('participantesContainer');
    const btnAdicionarParticipante = document.getElementById('btnAdicionarParticipante');
    let participanteIndex = 1;

    if (btnAdicionarParticipante) {
        btnAdicionarParticipante.addEventListener('click', function() {
            const participanteHtml = criarParticipante(participanteIndex);
            participantesContainer.insertAdjacentHTML('beforeend', participanteHtml);
            
            // Adicionar event listener para o botão de remover
            const novoParticipante = participantesContainer.lastElementChild;
            const btnRemover = novoParticipante.querySelector('.remover-participante');
            if (btnRemover) {
                btnRemover.addEventListener('click', function() {
                    novoParticipante.remove();
                    atualizarResumo();
                });
            }

            // Carregar serviços para o novo participante
            const servicosContainer = novoParticipante.querySelector('.servicos-participante');
            if (servicosContainer) {
                carregarServicosParaParticipante(servicosContainer);
            }

            participanteIndex++;
            atualizarResumo();
        });
    }

    // Função para carregar serviços para um participante
    function carregarServicosParaParticipante(container) {
        const servicos = document.querySelectorAll('.servico-mini-card');
        servicos.forEach(servico => {
            const clone = servico.cloneNode(true);
            clone.addEventListener('click', function() {
                this.classList.toggle('selected');
                atualizarResumo();
            });
            container.appendChild(clone);
        });
    }

    // Função para atualizar o resumo
    function atualizarResumo() {
        const resumoContainer = document.getElementById('resumoReserva');
        if (!resumoContainer) return;

        let total = 0;
        const participantes = document.querySelectorAll('.participante-block');
        
        let resumoHtml = '<div class="resumo-participantes">';
        
        participantes.forEach((participante, index) => {
            const nome = participante.querySelector('input[name$="[nome]"]').value || `Cliente ${index + 1}`;
            const servicosSelecionados = participante.querySelectorAll('.servico-mini-card.selected');
            
            resumoHtml += `
                <div class="participante-resumo mb-3">
                    <h6 class="mb-2">${nome}</h6>
                    <div class="servicos-selecionados">
            `;

            servicosSelecionados.forEach(servico => {
                const nome = servico.querySelector('.servico-nome').textContent;
                const preco = parseFloat(servico.querySelector('.servico-preco').textContent.replace('R$ ', ''));
                total += preco;
                
                resumoHtml += `
                    <div class="badge bg-primary">
                        ${nome} - R$ ${preco.toFixed(2)}
                    </div>
                `;
            });

            resumoHtml += `
                    </div>
                </div>
            `;
        });

        resumoHtml += `
            <div class="total-geral mt-3">
                <h5>Total: R$ ${total.toFixed(2)}</h5>
            </div>
        </div>`;

        resumoContainer.innerHTML = resumoHtml;
    }
}); 