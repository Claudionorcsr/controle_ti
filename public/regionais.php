<?php require_once '../config/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
	<!-- Cole isto dentro da tag <head> de todas as suas telas -->
	<link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/modal.css">
	<script src="js/modal.js" defer></script>
	<script src="js/menu.js?v=6" defer></script>
    <script src="js/form-helpers.js" defer></script>
	
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Regionais</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 850px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .form-control { display: flex; flex-direction: column; }
        .form-control label { font-size: 14px; font-weight: 600; margin-bottom: 5px; color: #7f8c8d; }
        input { padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 14px; background: white; }
        input:focus { border-color: #3498db; outline: none; }
        .btn-container { text-align: right; }
        button { background-color: #34495e; color: white; border: none; padding: 12px 25px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eceff1; }
        th { background-color: #f8f9fa; color: #34495e; font-weight: 600; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; display: none; font-size: 14px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body data-perfil="<?php echo htmlspecialchars($_SESSION['usuario_perfil'], ENT_QUOTES, 'UTF-8'); ?>" data-usuario-logado="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

<div class="container">
    <h2>Cadastrar Divisão Regional</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formRegional">
        <div class="form-grid">
            <div class="form-control" style="flex: 1;">
                <label for="id_regional">Código ID</label>
                <input type="number" id="id_regional" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=regionais" data-proximo-id-campo="id_regional">
            </div>
            <div class="form-control" style="flex: 3;">
                <label for="nome">Nome da Regional</label>
                <input type="text" id="nome" required placeholder="Ex: Região Sudeste">
            </div>
        </div>
        <div class="form-grid" style="grid-template-columns: 1fr;">
            <div class="form-control">
                <label for="descricao">Descrição / Abrangência</label>
                <input type="text" id="descricao" placeholder="Ex: Cobertura dos estados de SP, RJ e MG">
            </div>
        </div>
        <div class="btn-container">
            <button type="submit">Salvar Regional</button>
        </div>
    </form>

    <h2>Regionais Cadastradas</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">ID</th>
                <th style="width: 40%;">Nome da Regional</th>
                <th style="width: 45%;">Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="tabelaRegionalCorpo">
            <tr>
                <td colspan="4" style="text-align: center; color: #95a5a6;">Carregando dados...</td>
            </tr>
        </tbody>
    </table>
</div>

<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar Regional</h3>
        <form id="formEditarRegional">
            <div class="form-control">
                <label for="edit_id_regional">ID (não alterável)</label>
                <input type="number" id="edit_id_regional" readonly>
            </div>
            <div class="form-control">
                <label for="edit_nome_regional">Nome da Regional</label>
                <input type="text" id="edit_nome_regional" required>
            </div>
            <div class="form-control">
                <label for="edit_descricao_regional">Descrição / Abrangência</label>
                <input type="text" id="edit_descricao_regional">
            </div>
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                <button type="submit">Atualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        carregarRegionais();
    });

    // Puxa a listagem do back-end para renderizar a tabela
    async function carregarRegionais() {
        try {
            const resposta = await fetch('../api/regionais.php');
            const regionais = await resposta.json();
            if (!resposta.ok || !Array.isArray(regionais)) {
                throw new Error(regionais.erro || 'Não foi possível carregar as regionais.');
            }
            const tbody = document.getElementById('tabelaRegionalCorpo');
            tbody.innerHTML = '';

            if (regionais.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: #95a5a6;">Nenhuma regional cadastrada.</td></tr>';
                return;
            }

            regionais.forEach(r => {
                const tr = document.createElement('tr');
                const id = document.createElement('td');
                id.textContent = r.id_regional;
                const nome = document.createElement('td');
                const nomeEmNegrito = document.createElement('b');
                nomeEmNegrito.textContent = r.nome;
                nome.appendChild(nomeEmNegrito);
                const descricao = document.createElement('td');
                descricao.textContent = r.descricao || '-';
                const acoes = document.createElement('td');
                const editar = document.createElement('button');
                editar.type = 'button';
                editar.className = 'btn-edit';
                editar.textContent = 'Alterar';
                editar.addEventListener('click', () => abrirModalEditar(r));
                acoes.appendChild(editar);
                tr.append(id, nome, descricao, acoes);
                tbody.appendChild(tr);
            });
        } catch (erro) {
            exibirMensagem('Erro ao carregar grid de regionais.', 'danger');
        }
    }

    function abrirModalEditar(regional) {
        document.getElementById('edit_id_regional').value = regional.id_regional;
        document.getElementById('edit_nome_regional').value = regional.nome || '';
        document.getElementById('edit_descricao_regional').value = regional.descricao || '';
        abrirModal('modalEditar');
    }

    document.getElementById('formEditarRegional').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_regional: document.getElementById('edit_id_regional').value,
            nome: document.getElementById('edit_nome_regional').value,
            descricao: document.getElementById('edit_descricao_regional').value
        };

        try {
            const resposta = await fetch('../api/regionais.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao atualizar regional.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            fecharModal();
            await carregarRegionais();
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro ao atualizar regional.', 'danger');
        }
    });

    // Processa a requisição POST ao submeter o formulário
    document.getElementById('formRegional').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_regional: document.getElementById('id_regional').value,
            nome: document.getElementById('nome').value,
            descricao: document.getElementById('descricao').value
        };

        try {
            const resposta = await fetch('../api/regionais.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao cadastrar regional.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            document.getElementById('formRegional').reset();
            await carregarRegionais();
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro de conexão com o servidor.', 'danger');
        }
    });

    function exibirMensagem(texto, tipo) {
        const msgDiv = document.getElementById('mensagem');
        msgDiv.innerText = texto;
        msgDiv.className = `alert ${tipo}`;
        msgDiv.style.display = 'block';
        setTimeout(() => msgDiv.style.display = 'none', 4000);
    }
</script>
</body>
</html>
