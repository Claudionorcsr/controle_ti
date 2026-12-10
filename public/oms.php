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
    <title>Cadastro de Organizações Militares (OM)</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .form-control { display: flex; flex-direction: column; }
        .form-control label { font-size: 14px; font-weight: 600; margin-bottom: 5px; color: #7f8c8d; }
        input, select { padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 14px; background: white; }
        input:focus, select:focus { border-color: #3498db; outline: none; }
        .btn-container { text-align: right; }
        button { background-color: #27ae60; color: white; border: none; padding: 12px 25px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #1e8449; }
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
    <h2>Cadastrar Organização Militar (OM)</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formOM">
        <div class="form-grid">
            <div class="form-control">
                <label for="id_om">Código ID da OM</label>
                <input type="number" id="id_om" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=oms" data-proximo-id-campo="id_om">
            </div>
            <div class="form-control">
                <label for="nome">Nome da OM</label>
                <input type="text" id="nome" required placeholder="Ex: 1º Batalhão de Infantaria">
            </div>
            <div class="form-control">
                <label for="id_regional">Regional Vinculada</label>
                <select id="id_regional" required>
                    <option value="">Selecione a Regional...</option>
                </select>
            </div>
        </div>
        <div class="form-grid" style="grid-template-columns: 1fr;">
            <div class="form-control">
                <label for="descricao_om">Descrição / Observações da Unidade</label>
                <input type="text" id="descricao_om" placeholder="Ex: Comando de área ou Unidade de Fronteira">
            </div>
        </div>
        <div class="btn-container">
            <button type="submit">Salvar Unidade (OM)</button>
        </div>
    </form>

    <h2>Organizações Militares Ativas</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">ID</th>
                <th style="width: 35%;">Nome da OM</th>
                <th style="width: 25%;">Divisão Regional</th>
                <th style="width: 30%;">Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="tabelaOMCorpo">
            <tr>
                <td colspan="5" style="text-align: center; color: #95a5a6;">Carregando dados...</td>
            </tr>
        </tbody>
    </table>
</div>

<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar Organização Militar</h3>
        <form id="formEditarOM">
            <div class="form-control">
                <label for="edit_id_om">ID (não alterável)</label>
                <input type="number" id="edit_id_om" readonly>
            </div>
            <div class="form-control">
                <label for="edit_nome_om">Nome da OM</label>
                <input type="text" id="edit_nome_om" required>
            </div>
            <div class="form-control">
                <label for="edit_id_regional">Regional vinculada</label>
                <select id="edit_id_regional" required><option value="">Selecione a Regional...</option></select>
            </div>
            <div class="form-control">
                <label for="edit_descricao_om">Descrição / Observações</label>
                <input type="text" id="edit_descricao_om">
            </div>
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                <button type="submit">Atualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", async () => {
        await carregarRegionais();
        await carregarOMs();
    });

    // Carrega o select com as Regionais cadastradas no banco
    async function carregarRegionais() {
        try {
            const resposta = await fetch('../api/regionais.php');
            const regionais = await resposta.json();
            const select = document.getElementById('id_regional');
            const selectEdicao = document.getElementById('edit_id_regional');
            
            regionais.forEach(reg => {
                const opt = document.createElement('option');
                opt.value = reg.id_regional;
                opt.textContent = reg.nome;
                select.appendChild(opt.cloneNode(true));
                selectEdicao.appendChild(opt);
            });
        } catch (e) {
            console.error("Erro ao carregar lista de regionais.");
        }
    }

    // Carrega a listagem de OMs na tabela principal
    async function carregarOMs() {
        try {
            const resposta = await fetch('../api/oms.php');
            const oms = await resposta.json();
            if (!resposta.ok || !Array.isArray(oms)) {
                throw new Error(oms.erro || 'Não foi possível carregar as OMs.');
            }
            const tbody = document.getElementById('tabelaOMCorpo');
            tbody.innerHTML = '';

            if (oms.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: #95a5a6;">Nenhuma OM cadastrada.</td></tr>';
                return;
            }

            oms.forEach(om => {
                const tr = document.createElement('tr');
                const id = document.createElement('td');
                id.textContent = om.id_om;
                const nome = document.createElement('td');
                const nomeEmNegrito = document.createElement('b');
                nomeEmNegrito.textContent = om.nome;
                nome.appendChild(nomeEmNegrito);
                const regional = document.createElement('td');
                regional.textContent = om.nome_regional || 'Sem Regional';
                const descricao = document.createElement('td');
                descricao.textContent = om.descricao_om || '-';
                const acoes = document.createElement('td');
                const editar = document.createElement('button');
                editar.type = 'button';
                editar.className = 'btn-edit';
                editar.textContent = 'Alterar';
                editar.addEventListener('click', () => abrirModalEditar(om));
                acoes.appendChild(editar);
                tr.append(id, nome, regional, descricao, acoes);
                tbody.appendChild(tr);
            });
        } catch (erro) {
            exibirMensagem('Erro ao carregar grid de OMs.', 'danger');
        }
    }

    function abrirModalEditar(om) {
        document.getElementById('edit_id_om').value = om.id_om;
        document.getElementById('edit_nome_om').value = om.nome || '';
        document.getElementById('edit_id_regional').value = om.id_regional || '';
        document.getElementById('edit_descricao_om').value = om.descricao_om || '';
        abrirModal('modalEditar');
    }

    document.getElementById('formEditarOM').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_om: document.getElementById('edit_id_om').value,
            nome: document.getElementById('edit_nome_om').value,
            id_regional: document.getElementById('edit_id_regional').value,
            descricao_om: document.getElementById('edit_descricao_om').value
        };

        try {
            const resposta = await fetch('../api/oms.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao atualizar OM.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            fecharModal();
            await carregarOMs();
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro ao atualizar OM.', 'danger');
        }
    });

    // Processa a requisição POST para salvar a OM
    document.getElementById('formOM').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_om: document.getElementById('id_om').value,
            nome: document.getElementById('nome').value,
            id_regional: document.getElementById('id_regional').value,
            descricao_om: document.getElementById('descricao_om').value
        };

        try {
            const resposta = await fetch('../api/oms.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao cadastrar OM.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            document.getElementById('formOM').reset();
            await carregarOMs();
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro crítico de comunicação com o servidor.', 'danger');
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
