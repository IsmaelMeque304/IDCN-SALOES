const sideMenu = document.querySelector('aside');
const menuBtn = document.getElementById('menu-btn');
const closeBtn = document.getElementById('close-btn');
const darkMode = document.querySelector('.dark-mode');

menuBtn.addEventListener('click', () => {
    sideMenu.style.display = 'block';
});

closeBtn.addEventListener('click', () => {
    sideMenu.style.display = 'none';
});

darkMode.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode-variables');
    darkMode.querySelector('span:nth-child(1)').classList.toggle('active');
    darkMode.querySelector('span:nth-child(2)').classList.toggle('active');
});

function approveCompany(id) {
    if (confirm('Tem certeza que deseja aprovar esta empresa?')) {
        fetch(`/superadmin/approve-company/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`tr[data-company-id="${id}"]`).remove();
                updatePendingCount();
                alert('Empresa aprovada com sucesso!');
            } else {
                alert('Erro ao aprovar empresa. Por favor, tente novamente.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao aprovar empresa. Por favor, tente novamente.');
        });
    }
}

function rejectCompany(id) {
    if (confirm('Tem certeza que deseja rejeitar esta empresa?')) {
        fetch(`/superadmin/reject-company/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`tr[data-company-id="${id}"]`).remove();
                updatePendingCount();
                alert('Empresa rejeitada com sucesso!');
            } else {
                alert('Erro ao rejeitar empresa. Por favor, tente novamente.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao rejeitar empresa. Por favor, tente novamente.');
        });
    }
}

function updatePendingCount() {
    const pendingCount = document.querySelectorAll('table tbody tr').length;
    const countElement = document.querySelector('.pending-count');
    if (countElement) {
        countElement.textContent = pendingCount;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    updatePendingCount();
}); 