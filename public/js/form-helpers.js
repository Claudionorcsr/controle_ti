function normalizarTexto(texto) {
    return texto.toLocaleUpperCase('pt-BR');
}

document.addEventListener('input', (event) => {
    const campo = event.target;
    if (
        (campo instanceof HTMLInputElement && campo.type === 'text') ||
        campo instanceof HTMLTextAreaElement
    ) {
        const inicio = campo.selectionStart;
        const fim = campo.selectionEnd;
        campo.value = normalizarTexto(campo.value);
        if (inicio !== null && fim !== null) {
            campo.setSelectionRange(inicio, fim);
        }
    }
});

document.addEventListener('submit', (event) => {
    const formulario = event.target;
    if (!(formulario instanceof HTMLFormElement)) {
        return;
    }

    formulario.querySelectorAll('input[type="text"], textarea').forEach((campo) => {
        campo.value = normalizarTexto(campo.value);
    });
}, true);

document.addEventListener('reset', (event) => {
    if (document.body.classList.contains('somente-leitura')) {
        return;
    }

    const formulario = event.target;
    if (!(formulario instanceof HTMLFormElement)) {
        return;
    }

    const campos = formulario.querySelectorAll('[data-proximo-id-api][data-proximo-id-campo]');
    if (campos.length === 0) {
        return;
    }

    window.setTimeout(() => {
        campos.forEach((campo) => carregarProximoId(campo));
    }, 0);
});

async function carregarProximoId(campo) {
    campo.readOnly = true;
    campo.setAttribute('aria-readonly', 'true');
    campo.style.backgroundColor = '#eee';
    campo.style.cursor = 'not-allowed';

    try {
        const resposta = await fetch(campo.dataset.proximoIdApi, { cache: 'no-store' });
        const registros = await resposta.json();
        if (!resposta.ok || !Array.isArray(registros) || registros.length === 0) {
            throw new Error('A API não retornou um código válido.');
        }

        const id = Number(registros[0][campo.dataset.proximoIdCampo]);
        if (!Number.isSafeInteger(id) || id < 1) {
            throw new Error('A API retornou um código inválido.');
        }

        campo.value = String(id);
        campo.removeAttribute('aria-invalid');
        campo.parentElement.querySelectorAll('.erro-proximo-id').forEach((aviso) => aviso.remove());
    } catch (erro) {
        campo.value = '';
        campo.setAttribute('aria-invalid', 'true');

        const aviso = document.createElement('small');
        aviso.className = 'erro-proximo-id';
        aviso.setAttribute('role', 'alert');
        aviso.style.color = '#b42318';
        aviso.textContent = 'Não foi possível gerar o próximo código. Atualize a tela e tente novamente.';
        campo.insertAdjacentElement('afterend', aviso);
        console.error('Falha ao carregar o próximo ID:', erro);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.body.classList.contains('somente-leitura')) {
        return;
    }

    document.querySelectorAll('[data-proximo-id-api][data-proximo-id-campo]').forEach((campo) => {
        carregarProximoId(campo);
    });
});
