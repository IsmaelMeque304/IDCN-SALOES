// Preloader
window.addEventListener('load', () => {
    const preloader = document.getElementById('preloader');
    preloader.classList.add('hidden');
});

// Dark Mode Toggle
const toggleTheme = document.querySelector('.toggle-theme');
const body = document.body;

// Check for saved theme preference
const savedTheme = localStorage.getItem('theme');
if (savedTheme) {
    body.setAttribute('data-theme', savedTheme);
}

toggleTheme.addEventListener('click', () => {
    const currentTheme = body.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    body.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
});

// Mobile Menu Toggle
const menuBtn = document.querySelector('.menu-btn');
const nav = document.querySelector('.nav');

menuBtn.addEventListener('click', () => {
    nav.classList.toggle('active');
    menuBtn.classList.toggle('active');
});

// Close mobile menu when clicking outside
document.addEventListener('click', (e) => {
    if (!nav.contains(e.target) && !menuBtn.contains(e.target)) {
        nav.classList.remove('active');
        menuBtn.classList.remove('active');
    }
});

// Smooth Scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Search Form Validation
const searchForm = document.querySelector('.search-form');
if (searchForm) {
    searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const searchInput = searchForm.querySelector('input[type="text"]');
        const locationInput = searchForm.querySelector('input[name="location"]');
        const serviceSelect = searchForm.querySelector('select[name="service"]');
        const priceSelect = searchForm.querySelector('select[name="price"]');
        
        // Basic validation
        if (!searchInput.value && !locationInput.value && !serviceSelect.value && !priceSelect.value) {
            showError('Por favor, preencha pelo menos um campo de busca');
            return;
        }
        
        // If validation passes, you can submit the form or handle the search
        handleSearch({
            search: searchInput.value,
            location: locationInput.value,
            service: serviceSelect.value,
            price: priceSelect.value
        });
    });
}

// Error Message Display
function showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.innerHTML = `
        <i class="material-icons-sharp">error</i>
        <span>${message}</span>
    `;
    
    const searchForm = document.querySelector('.search-form');
    searchForm.insertBefore(errorDiv, searchForm.firstChild);
    
    // Remove error message after 3 seconds
    setTimeout(() => {
        errorDiv.remove();
    }, 3000);
}

// Handle Search
function handleSearch(params) {
    // Show loading state
    const searchBtn = document.querySelector('.search-btn');
    const originalBtnText = searchBtn.innerHTML;
    searchBtn.innerHTML = '<i class="material-icons-sharp">hourglass_empty</i> Buscando...';
    searchBtn.disabled = true;
    
    // Simulate API call (replace with actual API call)
    setTimeout(() => {
        // Reset button state
        searchBtn.innerHTML = originalBtnText;
        searchBtn.disabled = false;
        
        // Handle search results
        // This is where you would update the UI with search results
    }, 1500);
}

// Animate elements on scroll
const animateOnScroll = () => {
    const elements = document.querySelectorAll('.salon-card, .service-card, .testimonial-card');
    
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementBottom = element.getBoundingClientRect().bottom;
        
        if (elementTop < window.innerHeight && elementBottom > 0) {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }
    });
};

// Initial animation check
window.addEventListener('load', animateOnScroll);
window.addEventListener('scroll', animateOnScroll);

// Back to Top Button
const backToTop = document.createElement('button');
backToTop.className = 'back-to-top';
backToTop.innerHTML = '<i class="material-icons-sharp">arrow_upward</i>';
document.body.appendChild(backToTop);

window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        backToTop.style.display = 'flex';
    } else {
        backToTop.style.display = 'none';
    }
});

backToTop.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Initialize tooltips
const tooltips = document.querySelectorAll('[data-tooltip]');
tooltips.forEach(tooltip => {
    tooltip.addEventListener('mouseenter', (e) => {
        const tooltipText = e.target.getAttribute('data-tooltip');
        const tooltipElement = document.createElement('div');
        tooltipElement.className = 'tooltip';
        tooltipElement.textContent = tooltipText;
        
        document.body.appendChild(tooltipElement);
        
        const rect = e.target.getBoundingClientRect();
        tooltipElement.style.top = `${rect.top - tooltipElement.offsetHeight - 5}px`;
        tooltipElement.style.left = `${rect.left + (rect.width - tooltipElement.offsetWidth) / 2}px`;
    });
    
    tooltip.addEventListener('mouseleave', () => {
        const tooltipElement = document.querySelector('.tooltip');
        if (tooltipElement) {
            tooltipElement.remove();
        }
    });
});

// Add CSS for tooltips
const tooltipStyle = document.createElement('style');
tooltipStyle.textContent = `
    .tooltip {
        position: fixed;
        background: var(--dark);
        color: var(--white);
        padding: 0.5rem 1rem;
        border-radius: var(--radius);
        font-size: 0.875rem;
        z-index: 1000;
        pointer-events: none;
        opacity: 0;
        animation: fadeIn 0.2s ease forwards;
    }
    
    @keyframes fadeIn {
        to {
            opacity: 1;
        }
    }
`;
document.head.appendChild(tooltipStyle);

// Add initial styles for animated elements
const animatedElements = document.querySelectorAll('.salon-card, .service-card, .testimonial-card');
animatedElements.forEach(element => {
    element.style.opacity = '0';
    element.style.transform = 'translateY(20px)';
    element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
});

// Funcionalidades para usuários finais

// Visualização de detalhes do salão
document.querySelectorAll('.salon-card .btn-secondary').forEach(button => {
    button.addEventListener('click', (e) => {
        e.preventDefault();
        const salonId = e.target.getAttribute('href').split('=')[1];
        viewSalonDetails(salonId);
    });
});

function viewSalonDetails(salonId) {
    // Simulação de carregamento de detalhes do salão
    showLoadingMessage('Carregando detalhes do salão...');
    
    // Simular chamada de API
    setTimeout(() => {
        hideLoadingMessage();
        // Aqui você implementaria a lógica para exibir os detalhes do salão
        // Por exemplo, abrindo um modal ou redirecionando para uma página de detalhes
        console.log(`Visualizando detalhes do salão ${salonId}`);
    }, 1000);
}

// Agendamento de serviços
document.querySelectorAll('.service-card').forEach(card => {
    card.addEventListener('click', () => {
        const serviceName = card.querySelector('h3').textContent;
        openBookingModal(serviceName);
    });
});

function openBookingModal(serviceName) {
    // Criar modal de agendamento
    const modal = document.createElement('div');
    modal.className = 'booking-modal';
    modal.innerHTML = `
        <div class="modal-content">
            <div class="modal-header">
                <h3>Agendar ${serviceName}</h3>
                <button class="close-modal">
                    <span class="material-icons-sharp">close</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="booking-form">
                    <div class="form-group">
                        <label for="booking-date">Data</label>
                        <input type="date" id="booking-date" required>
                    </div>
                    <div class="form-group">
                        <label for="booking-time">Horário</label>
                        <input type="time" id="booking-time" required>
                    </div>
                    <div class="form-group">
                        <label for="booking-salon">Salão</label>
                        <select id="booking-salon" required>
                            <option value="">Selecione um salão</option>
                            <option value="1">Salão Elegance</option>
                            <option value="2">Salão Beauty</option>
                            <option value="3">Salão Glamour</option>
                            <option value="4">Salão Premium</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="booking-notes">Observações</label>
                        <textarea id="booking-notes" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Confirmar Agendamento</button>
                </form>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Adicionar estilos para o modal
    const modalStyle = document.createElement('style');
    modalStyle.textContent = `
        .booking-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }
        
        .modal-content {
            background-color: var(--white);
            border-radius: var(--radius);
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: var(--shadow-lg);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .modal-header h3 {
            margin: 0;
        }
        
        .close-modal {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-secondary);
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        #booking-form .form-group {
            margin-bottom: 1rem;
        }
        
        #booking-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        #booking-form input,
        #booking-form select,
        #booking-form textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            font-size: 1rem;
        }
        
        #booking-form button {
            width: 100%;
            margin-top: 1rem;
        }
    `;
    document.head.appendChild(modalStyle);
    
    // Fechar modal
    modal.querySelector('.close-modal').addEventListener('click', () => {
        modal.remove();
    });
    
    // Fechar modal ao clicar fora
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.remove();
        }
    });
    
    // Processar formulário de agendamento
    modal.querySelector('#booking-form').addEventListener('submit', (e) => {
        e.preventDefault();
        
        const date = document.getElementById('booking-date').value;
        const time = document.getElementById('booking-time').value;
        const salon = document.getElementById('booking-salon').value;
        const notes = document.getElementById('booking-notes').value;
        
        // Simular envio do agendamento
        showLoadingMessage('Processando seu agendamento...');
        
        setTimeout(() => {
            hideLoadingMessage();
            showSuccessMessage('Agendamento realizado com sucesso!');
            modal.remove();
        }, 1500);
    });
}

// Sistema de avaliação
function initializeRatingSystem() {
    // Adicionar estrelas de avaliação aos salões
    document.querySelectorAll('.salon-card').forEach(card => {
        const ratingElement = card.querySelector('.salon-rating');
        if (ratingElement) {
            const ratingValue = parseFloat(ratingElement.querySelector('span:last-child').textContent);
            const starsContainer = document.createElement('div');
            starsContainer.className = 'rating-stars';
            
            for (let i = 1; i <= 5; i++) {
                const star = document.createElement('span');
                star.className = 'material-icons-sharp';
                star.textContent = i <= ratingValue ? 'star' : 'star_border';
                star.style.color = i <= ratingValue ? '#FFD700' : '#ccc';
                starsContainer.appendChild(star);
            }
            
            ratingElement.appendChild(starsContainer);
        }
    });
}

// Mensagens de feedback
function showLoadingMessage(message) {
    const loadingDiv = document.createElement('div');
    loadingDiv.className = 'loading-message';
    loadingDiv.innerHTML = `
        <div class="spinner"></div>
        <p>${message}</p>
    `;
    document.body.appendChild(loadingDiv);
    
    // Adicionar estilos
    const loadingStyle = document.createElement('style');
    loadingStyle.textContent = `
        .loading-message {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: var(--white);
            padding: 2rem;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2000;
        }
        
        .loading-message .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid var(--border-color);
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(loadingStyle);
}

function hideLoadingMessage() {
    const loadingMessage = document.querySelector('.loading-message');
    if (loadingMessage) {
        loadingMessage.remove();
    }
}

function showSuccessMessage(message) {
    const successDiv = document.createElement('div');
    successDiv.className = 'success-message';
    successDiv.innerHTML = `
        <span class="material-icons-sharp">check_circle</span>
        <p>${message}</p>
    `;
    document.body.appendChild(successDiv);
    
    // Adicionar estilos
    const successStyle = document.createElement('style');
    successStyle.textContent = `
        .success-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: var(--success-color);
            color: var(--white);
            padding: 1rem;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: var(--shadow);
            z-index: 2000;
            animation: slideIn 0.3s ease, fadeOut 0.3s ease 2.7s forwards;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    `;
    document.head.appendChild(successStyle);
    
    // Remover mensagem após 3 segundos
    setTimeout(() => {
        successDiv.remove();
    }, 3000);
}

// Inicializar funcionalidades para usuários finais
document.addEventListener('DOMContentLoaded', () => {
    initializeRatingSystem();
    
    // Adicionar botão de favorito aos salões
    document.querySelectorAll('.salon-card').forEach(card => {
        const favoriteBtn = document.createElement('button');
        favoriteBtn.className = 'favorite-btn';
        favoriteBtn.innerHTML = '<span class="material-icons-sharp">favorite_border</span>';
        favoriteBtn.setAttribute('data-tooltip', 'Adicionar aos favoritos');
        
        favoriteBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const icon = favoriteBtn.querySelector('.material-icons-sharp');
            if (icon.textContent === 'favorite_border') {
                icon.textContent = 'favorite';
                icon.style.color = '#ff4757';
                showSuccessMessage('Salão adicionado aos favoritos!');
            } else {
                icon.textContent = 'favorite_border';
                icon.style.color = '';
                showSuccessMessage('Salão removido dos favoritos');
            }
        });
        
        card.querySelector('.salon-image').appendChild(favoriteBtn);
    });
    
    // Adicionar estilos para o botão de favorito
    const favoriteStyle = document.createElement('style');
    favoriteStyle.textContent = `
        .favorite-btn {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: var(--white);
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: var(--transition);
            z-index: 10;
        }
        
        .favorite-btn:hover {
            transform: scale(1.1);
        }
        
        .favorite-btn .material-icons-sharp {
            font-size: 20px;
            transition: var(--transition);
        }
    `;
}); 