window.abrirModal = function (id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');
    }
};

window.fecharModal = function () {
    document.querySelectorAll('.modal').forEach(modal => {
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
    });
};

document.addEventListener('click', event => {
    if (event.target.classList.contains('modal')) {
        window.fecharModal();
    }
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        window.fecharModal();
    }
});
