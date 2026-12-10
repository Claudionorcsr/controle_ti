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
    <title>Cadastro de Departamentos</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 850px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .form-control { display: flex; flex-direction: column; }
        .form-control label { font-size: 14px; font-weight: 600; margin-bottom: 5px; color: #7f8c8d; }
        input, select { padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 14px; background: white; }
        input:focus, select:focus { border-color: #3498db; outline: none; }
        .btn-container { text-align: right; }
        button { background-color: #9b59b6; color: white; border: none; padding: 12px 25px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #8e44ad; }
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
    <h2>Cadastrar Departamento</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formDepartamento">
        <div class="form-grid">
            <div class="form-control" style="flex: 1;">
                <label for="id_depart">Código ID</label>
                <input type="number" id="id_depart" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=departamentos" data-proximo-id-campo="id_depart">
            </div>
            <div class="form-control" style="flex: 2;">
                <label for="nome">Nome do Departamento</label>
                <input type="text" id="nome" required placeholder="Ex: Divisão de Logística">
            </div>
            <div class="form-control" style="flex: 2;">
                <label for="id_om">OM Vinculada</label>
                <select id="id_om" required>
                    <option value="">Selecione a OM...</option>
                </select>
            </div>
        </div>
        <div class="btn-container">
            <button type="submit">Salvar Departamento</button>
        </div>
    </form>

    <h2>Departamentos Ativos</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">ID</th>
                <th style="width: 45%;">Departamento</th>
                <th style="width: 40%;">Organização Militar (OM)</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="tabelaDeptCorpo">
            <tr>
                <td colspan="4" style="text-align: center; color: #95a5a6;">Carregando dados...</td>
            </tr>
        </tbody>
    </table>
</div>

<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar Departamento</h3>
        <form id="formEditarDepartamento">
            <div class="form-control">
                <label for="edit_id_depart">ID (não alterável)</label>
                <input type="number" id="edit_id_depart" readonly>
            </div>
            <div class="form-control">
                <label for="edit_nome_depart">Nome do Departamento</label>
                <input type="text" id="edit_nome_depart" required>
            </div>
            <div class="form-control">
                <label for="edit_id_om">OM vinculada</label>
                <select id="edit_id_om" required><option value="">Selecione a OM...</option></select>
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
        await carregarOMs();
        await carregarDepartamentos();
    });

    // Puxa as OMs do back-end para preencher o select
    async function carregarOMs() {
        try {
            const resposta = await fetch('../api/oms.php');
            const oms = await resposta.json();
            const select = document.getElementById('id_om');
            const selectEdicao = document.getElementById('edit_id_om');
            
            oms.forEach(om => {
                const opt = document.createElement('option');
                opt.value = om.id_om;
                opt.textContent = om.nome;
                select.appendChild(opt.cloneNode(true));
                selectEdicao.appendChild(opt);
            });
        } catch (e) {
            console.error("Erro ao carregar lista de OMs.");
        }
    }

    // Puxa a lista de departamentos para alimentar a tabela
    async function carregarDepartamentos() {
        try {
            const resposta = await fetch('../api/departamentos.php');
            const departamentos = await resposta.json();
            if (!resposta.ok || !Array.isArray(departamentos)) {
                throw new Error(departamentos.erro || 'Não foi possível carregar os departamentos.');
            }
            const tbody = document.getElementById('tabelaDeptCorpo');
            tbody.innerHTML = '';

            if (departamentos.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: #95a5a6;">Nenhum departamento cadastrado.</td></tr>';
                return;
            }

            departamentos.forEach(d => {
                const tr = document.createElement('tr');
                const id = document.createElement('td');
                id.textContent = d.id_depart;
                const nome = document.createElement('td');
                const nomeEmNegrito = document.createElement('b');
                nomeEmNegrito.textContent = d.nome;
                nome.appendChild(nomeEmNegrito);
                const om = document.createElement('td');
                om.textContent = d.nome_om || 'Sem OM';
                const acoes = document.createElement('td');
                const editar = document.createElement('button');
                editar.type = 'button';
                editar.className = 'btn-edit';
                editar.textContent = 'Alterar';
                editar.addEventListener('click', () => abrirModalEditar(d));
                acoes.appendChild(editar);
                tr.append(id, nome, om, acoes);
                tbody.appendChild(tr);
            });
        } catch (erro) {
            exibirMensagem('Erro ao carregar grid de departamentos.', 'danger');
        }
    }

    function abrirModalEditar(departamento) {
        document.getElementById('edit_id_depart').value = departamento.id_depart;
        document.getElementById('edit_nome_depart').value = departamento.nome || '';
        document.getElementById('edit_id_om').value = departamento.id_om || '';
        abrirModal('modalEditar');
    }

    document.getElementById('formEditarDepartamento').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_depart: document.getElementById('edit_id_depart').value,
            nome: document.getElementById('edit_nome_depart').value,
            id_om: document.getElementById('edit_id_om').value
        };

        try {
            const resposta = await fetch('../api/departamentos.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao atualizar departamento.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            fecharModal();
            await carregarDepartamentos();
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro ao atualizar departamento.', 'danger');
        }
    });

    // Gerencia o envio via POST para salvar um novo registro
    document.getElementById('formDepartamento').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_depart: document.getElementById('id_depart').value,
            nome: document.getElementById('nome').value,
            id_om: document.getElementById('id_om').value
        };

        try {
            const resposta = await fetch('../api/departamentos.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao cadastrar departamento.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            document.getElementById('formDepartamento').reset();
            await carregarDepartamentos();
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro de comunicação com o servidor.', 'danger');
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
