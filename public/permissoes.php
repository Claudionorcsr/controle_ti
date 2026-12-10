<?php require_once '../config/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Permissões</title>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/modal.css">
    <script src="js/modal.js" defer></script>
    <script src="js/menu.js?v=6" defer></script>
    <script src="js/form-helpers.js" defer></script>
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
        button { background-color: #d35400; color: white; border: none; padding: 12px 25px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #ba4a00; }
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
    <h2>Cadastrar Nível de Permissão</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formPermissao">
        <div class="form-grid">
            <div class="form-control" style="flex: 1;">
                <label for="id_permissao">Código Nível (ID)</label>
                <input type="number" id="id_permissao" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=permissoes" data-proximo-id-campo="id_permissao">
            </div>
            <div class="form-control" style="flex: 3;">
                <label for="permissao">Nome do Perfil</label>
                <input type="text" id="permissao" required placeholder="Ex: Administrador, Operador, Consulta">
            </div>
        </div>
        <div class="form-grid" style="grid-template-columns: 1fr;">
            <div class="form-control">
                <label for="descricao">Descrição dos Acessos</label>
                <input type="text" id="descricao" placeholder="Ex: Acesso total ao sistema, cadastros e relatórios">
            </div>
        </div>
        <div class="btn-container">
            <button type="submit">Salvar Perfil</button>
        </div>
    </form>

    <h2>Perfis de Permissão Cadastrados</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Nível (ID)</th>
                <th style="width: 35%;">Perfil de Acesso</th>
                <th style="width: 50%;">Descrição de Direitos</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="tabelaPermissoesCorpo">
            <tr>
                <td colspan="4" style="text-align: center; color: #95a5a6;">Carregando dados...</td>
            </tr>
        </tbody>
    </table>
</div>

<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar Perfil de Permissão</h3>
        <form id="formEditarPermissao">
            <div class="form-control">
                <label for="edit_id_permissao">ID (não alterável)</label>
                <input type="number" id="edit_id_permissao" readonly>
            </div>
            <div class="form-control">
                <label for="edit_permissao">Nome do Perfil</label>
                <input type="text" id="edit_permissao" required>
            </div>
            <div class="form-control">
                <label for="edit_descricao_permissao">Descrição dos Acessos</label>
                <input type="text" id="edit_descricao_permissao">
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
        carregarPermissoes();
    });

    // Puxa a listagem das permissões do back-end
    async function carregarPermissoes() {
        try {
            const resposta = await fetch('../api/permissoes.php');
            const dados = await resposta.json();
            if (!resposta.ok || !Array.isArray(dados)) {
                throw new Error(dados.erro || 'Não foi possível carregar os perfis.');
            }
            const tbody = document.getElementById('tabelaPermissoesCorpo');
            tbody.innerHTML = '';

            if (dados.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: #95a5a6;">Nenhuma permissão cadastrada.</td></tr>';
                return;
            }

            dados.forEach(p => {
                const tr = document.createElement('tr');
                const id = document.createElement('td');
                id.textContent = p.id_permissao;
                const perfil = document.createElement('td');
                const perfilEmNegrito = document.createElement('b');
                perfilEmNegrito.textContent = p.permissao;
                perfil.appendChild(perfilEmNegrito);
                const descricao = document.createElement('td');
                descricao.textContent = p.descricao || '-';
                const acoes = document.createElement('td');
                const editar = document.createElement('button');
                editar.type = 'button';
                editar.className = 'btn-edit';
                editar.textContent = 'Alterar';
                editar.addEventListener('click', () => abrirModalEditar(p));
                acoes.appendChild(editar);
                tr.append(id, perfil, descricao, acoes);
                tbody.appendChild(tr);
            });
        } catch (erro) {
            exibirMensagem('Erro ao carregar a listagem do servidor.', 'danger');
        }
    }

    function abrirModalEditar(permissao) {
        document.getElementById('edit_id_permissao').value = permissao.id_permissao;
        document.getElementById('edit_permissao').value = permissao.permissao || '';
        document.getElementById('edit_descricao_permissao').value = permissao.descricao || '';
        abrirModal('modalEditar');
    }

    document.getElementById('formEditarPermissao').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_permissao: document.getElementById('edit_id_permissao').value,
            permissao: document.getElementById('edit_permissao').value,
            descricao: document.getElementById('edit_descricao_permissao').value
        };

        try {
            const resposta = await fetch('../api/permissoes.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao atualizar perfil.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            fecharModal();
            await carregarPermissoes();
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro ao atualizar perfil.', 'danger');
        }
    });

    // Gerencia o envio dos dados via POST
    document.getElementById('formPermissao').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_permissao: document.getElementById('id_permissao').value,
            permissao: document.getElementById('permissao').value,
            descricao: document.getElementById('descricao').value
        };

        try {
            const resposta = await fetch('../api/permissoes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao cadastrar perfil.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            document.getElementById('formPermissao').reset();
            await carregarPermissoes();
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
