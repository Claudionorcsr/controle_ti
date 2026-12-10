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
    <title>Cadastro de SubDepartamentos</title>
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
        button { background-color: #e67e22; color: white; border: none; padding: 12px 25px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #d35400; }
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
    <h2>Cadastrar SubDepartamento</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formSubDepart">
        <div class="form-grid">
            <div class="form-control">
                <label for="id_subdepart">Código ID</label>
                <input type="number" id="id_subdepart" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=subdepartamentos" data-proximo-id-campo="id_subdepart">
            </div>
            <div class="form-control">
                <label for="nome">Nome do SubDepartamento</label>
                <input type="text" id="nome" required placeholder="Ex: Seção de TI">
            </div>
            <div class="form-control">
                <label for="id_depart">Departamento Pai</label>
                <select id="id_depart" required>
                    <option value="">Selecione...</option>
                </select>
            </div>
        </div>
        <div class="form-grid" style="grid-template-columns: 1fr;">
            <div class="form-control">
                <label for="descricao_subdepart">Descrição / Finalidade</label>
                <input type="text" id="descricao_subdepart" placeholder="Ex: Suporte técnico e redes local">
            </div>
        </div>
        <div class="btn-container">
            <button type="submit">Salvar Estrutura</button>
        </div>
    </form>

    <h2>SubDepartamentos Ativos</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">ID</th>
                <th>SubDepartamento</th>
                <th>Departamento</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="tabelaSubCorpo">
            <tr><td colspan="4" style="text-align: center; color: #95a5a6;">Carregando dados...</td></tr>
        </tbody>
    </table>
</div>
<!-- JANELA FLUTUANTE (MODAL) PARA ALTERAR REGISTRO -->
<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar SubDepartamento</h3>
        <form id="formEditarSubDepartamento">
            <div class="form-control" style="margin-bottom: 15px;">
                <label>ID (Não alterável)</label>
                <input type="number" id="edit_id" readonly style="background: #eee;">
            </div>
            <div class="form-control" style="margin-bottom: 15px;">
                <label>Nome do SubDepartamento</label>
                <input type="text" id="edit_nome" required>
            </div>
			<div class="form-control" style="margin-bottom: 15px;">
                <label>Descrição</label>
                <input type="text" id="edit_descricao">
            </div>
			<div class="form-control" style="margin-bottom: 15px;">
                <label>Departamento</label>
                <select id="edit_id_depart" required>
                    <option value="">Selecione...</option>
                </select>
            </div>
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                <button type="submit">Atualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
	const API_URL = '../api/subdepartamentos.php';
	
    document.addEventListener("DOMContentLoaded", async () => {
        await carregarDepartamentos();
        await carregarSubDepartamentos();
    });

    // Busca os departamentos para carregar o combo select
    async function carregarDepartamentos() {
        try {
            const resposta = await fetch('../api/departamentos.php');
            const dados = await resposta.json();
            if (!resposta.ok || !Array.isArray(dados)) {
                throw new Error(dados.erro || dados.mensagem || 'Não foi possível carregar os departamentos.');
            }
            const select = document.getElementById('id_depart');
            const selectEdicao = document.getElementById('edit_id_depart');
            
            dados.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id_depart;
                opt.textContent = item.nome;
                select.appendChild(opt.cloneNode(true));
                selectEdicao.appendChild(opt);
            });
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro ao carregar a lista de departamentos.', 'danger');
        }
    }

    // Busca a lista para popular a tabela do gerenciador
    async function carregarSubDepartamentos() {
        try {
            const resposta = await fetch('../api/subdepartamentos.php');
            const dados = await resposta.json();
            const tbody = document.getElementById('tabelaSubCorpo');

            if (!resposta.ok || !Array.isArray(dados)) {
                throw new Error(dados.erro || dados.mensagem || 'Não foi possível carregar os subdepartamentos.');
            }

            tbody.innerHTML = '';

            if (dados.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: #95a5a6;">Nenhum subdepartamento cadastrado.</td></tr>';
                return;
            }

            dados.forEach(s => {
                const tr = document.createElement('tr');
                const id = document.createElement('td');
                id.textContent = s.id_subdepart;

                const nome = document.createElement('td');
                const nomeEmNegrito = document.createElement('b');
                nomeEmNegrito.textContent = s.nome;
                nome.appendChild(nomeEmNegrito);

                const departamento = document.createElement('td');
                departamento.textContent = s.nome_departamento || '';

                const acoes = document.createElement('td');
                const botaoEditar = document.createElement('button');
                botaoEditar.type = 'button';
                botaoEditar.className = 'btn-edit';
                botaoEditar.textContent = 'Alterar';
                botaoEditar.addEventListener('click', () => abrirModalEditar(s));

                const botaoExcluir = document.createElement('button');
                botaoExcluir.type = 'button';
                botaoExcluir.className = 'btn-delete';
                botaoExcluir.textContent = 'Excluir';
                botaoExcluir.addEventListener('click', () => excluirSubdepart(s.id_subdepart));

                acoes.append(botaoEditar, botaoExcluir);
                tr.append(id, nome, departamento, acoes);
                tbody.appendChild(tr);
            });
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro ao carregar grid de subdepartamentos.', 'danger');
        }
    }

    // Processa o envio via POST
    document.getElementById('formSubDepart').addEventListener('submit', async (e) => {
        e.preventDefault();

        const payload = {
            id_subdepart: document.getElementById('id_subdepart').value,
            nome: document.getElementById('nome').value,
            id_depart: document.getElementById('id_depart').value,
            descricao_subdepart: document.getElementById('descricao_subdepart').value
        };

        try {
            const resposta = await fetch('../api/subdepartamentos.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const resultado = await resposta.json();

            if (resposta.ok) {
                exibirMensagem(resultado.mensagem, 'success');
                document.getElementById('formSubDepart').reset();
                carregarSubDepartamentos();
            } else {
                exibirMensagem(resultado.mensagem || resultado.erro, 'danger');
            }
        } catch (erro) {
            exibirMensagem('Erro crítico de comunicação com o servidor.', 'danger');
        }
    });
	 // 3. EXCLUIR REGISTRO (DELETE)
    async function excluirSubdepart(id) {
        if (confirm(`Tem certeza que deseja excluir o SubDepartamento ID ${id}?`)) {
            try {
                const resposta = await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' });
                const resultado = await resposta.json();
                
                if(resposta.ok) {
                    exibirMensagem(resultado.mensagem, 'success');
                    carregarSubDepartamentos();
                } else {
                    exibirMensagem(resultado.mensagem || resultado.erro, 'danger');
                }
            } catch (e) { exibirMensagem('Erro de conexão.', 'danger'); }
        }
    }

    // 4. FUNÇÕES DO MODAL (PUT)
    function abrirModalEditar(subdepartamento) {
        document.getElementById('edit_id').value = subdepartamento.id_subdepart;
        document.getElementById('edit_nome').value = subdepartamento.nome || '';
        document.getElementById('edit_descricao').value = subdepartamento.descricao_subdepart || '';
        document.getElementById('edit_id_depart').value = subdepartamento.id_depart;
        document.getElementById('modalEditar').style.display = 'flex';
    }

    document.getElementById('formEditarSubDepartamento').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_subdepart: document.getElementById('edit_id').value,
            nome: document.getElementById('edit_nome').value,
            descricao_subdepart: document.getElementById('edit_descricao').value,
            id_depart: document.getElementById('edit_id_depart').value
        };

        try {
            const resposta = await fetch(API_URL, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();

            if (resposta.ok) {
                exibirMensagem(resultado.mensagem, 'success');
                fecharModal();
                await carregarSubDepartamentos();
            } else {
                exibirMensagem(resultado.mensagem || resultado.erro, 'danger');
            }
        } catch (erro) {
            exibirMensagem('Erro de conexão ao atualizar o subdepartamento.', 'danger');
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
