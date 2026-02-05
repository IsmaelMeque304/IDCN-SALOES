// Função para atualizar o contador de comodidades
function updateComodidadesCounter(comodidadesContainer, comodidades) {
    // Contar o total de comodidades disponíveis
    let totalComodidades = 0;
    comodidades.forEach(categoria => {
        if (categoria.items && Array.isArray(categoria.items)) {
            totalComodidades += categoria.items.length;
        }
    });

    // Contar quantas comodidades o salão oferece
    let comodidadesSelecionadas = 0;
    comodidades.forEach(categoria => {
        if (categoria.items && Array.isArray(categoria.items)) {
            categoria.items.forEach(item => {
                if (item.selected) {
                    comodidadesSelecionadas++;
                }
            });
        }
    });

    // Atualizar o indicador de comodidades
    const comodidadesHeader = comodidadesContainer.querySelector('h3');
    if (comodidadesHeader) {
        comodidadesHeader.innerHTML = `
            <div class="d-flex align-items-center">
                <span class="material-icons-sharp">star</span>
                Comodidades
            </div>
            <div class="comodidades-counter">
                <span class="counter-item">
                    <span class="counter-value">${comodidadesSelecionadas}</span>
                    <span class="counter-label">Oferecidas</span>
                </span>
                <span class="counter-separator">/</span>
                <span class="counter-item">
                    <span class="counter-value">${totalComodidades}</span>
                    <span class="counter-label">Total</span>
                </span>
            </div>
        `;
    }
} 