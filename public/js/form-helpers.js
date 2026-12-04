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

async function carregarProximoId(campo) {
    campo.readOnly = true;
    campo.setAttribute('aria-readonly', 'true');
    campo.style.backgroundColor = '#eee';
    campo.style.cursor = 'not-allowed';

    try {
        const resposta = await fetch(campo.dataset.proximoIdApi);
        const registros = await resposta.json();
        if (!resposta.ok || !Array.isArray(registros)) {
            throw new Error('A API não retornou uma lista válida.');
        }

        const ids = registros
            .map((registro) => Number(registro[campo.dataset.proximoIdCampo]))
            .filter((id) => Number.isSafeInteger(id) && id >= 0);
        const maiorId = ids.reduce((maior, id) => Math.max(maior, id), 0);
        campo.value = String(maiorId + 1);
        campo.removeAttribute('aria-invalid');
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
    document.querySelectorAll('[data-proximo-id-api][data-proximo-id-campo]').forEach((campo) => {
        carregarProximoId(campo);
    });
});
