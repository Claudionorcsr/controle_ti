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
    <title>Gestão de Fornecedores</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        .form-group { display: flex; gap: 15px; margin-bottom: 25px; align-items: flex-end; }
        .form-control { display: flex; flex-direction: column; }
        .form-control label { font-size: 14px; font-weight: 600; margin-bottom: 5px; color: #7f8c8d; }
        input { padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 14px; }
        input:focus { border-color: #3498db; outline: none; }
        button { background-color: #2ecc71; color: white; border: none; padding: 11px 20px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #27ae60; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eceff1; }
        th { background-color: #f8f9fa; color: #34495e; font-weight: 600; }
        tr:hover { background-color: #fcfcfc; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; display: none; font-size: 14px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body data-perfil="<?php echo htmlspecialchars($_SESSION['usuario_perfil'], ENT_QUOTES, 'UTF-8'); ?>" data-usuario-logado="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

   <p id="saudacao"></p>

    <!-- 1. Passa o valor do PHP para o JavaScript -->
    <script>
        const USUARIO_LOGADO = <?php echo json_encode($_SESSION['usuario_logado']); ?>;
    </script>

    <!-- 2. Carrega o seu arquivo JS externo -->
<div class="container">
    <h2>Cadastrar Fornecedor</h2>
	
		
    <div id="mensagem" class="alert"></div>

    <!-- Formulário de Cadastro -->
    <form id="formFornecedor" class="form-group">
        <div class="form-control" style="flex: 1;">
            <label for="id_fornecedor">ID do Fornecedor</label>
            <input type="number" id="id_fornecedor" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=fornecedores" data-proximo-id-campo="id_fornecedor">
        </div>
        <div class="form-control" style="flex: 3;">
            <label for="nome_fornecedor">Nome do Fornecedor</label>
            <input type="text" id="nome_fornecedor" required placeholder="Ex: Dell Computadores do Brasil">
        </div>
        <button type="submit">Salvar</button>
    </form>

    <h2>Fornecedores Cadastrados</h2>
    <!-- Tabela de Listagem -->
    <table>
        <thead>
            <tr>
                <th style="width: 20%;">ID</th>
                <th>Nome do Fornecedor</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="tabelaCorpo">
            <tr>
                <td colspan="3" style="text-align: center; color: #95a5a6;">Carregando fornecedores...</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- JANELA FLUTUANTE (MODAL) PARA ALTERAR REGISTRO -->
<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar Fornecedor</h3>
        <form id="formEditarFornecedor">
            <div class="form-control" style="margin-bottom: 15px;">
                <label>ID (Não alterável)</label>
                <input type="number" id="edit_id" readonly style="background: #eee;">
            </div>
            <div class="form-control" style="margin-bottom: 15px;">
                <label>Nome do Fornecedor</label>
                <input type="text" id="edit_nome" required>
            </div>
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                <button type="submit">Atualizar</button>
            </div>
        </form>
    </div>
</div>


<script>
    const API_URL = '../api/fornecedores.php';
    
    // 1. LISTAR REGISTROS (GET) 
    async function carregarFornecedores() {
        try {
            const resposta = await fetch(API_URL);
            const fornecedores = await resposta.json();
            const tbody = document.getElementById('tabelaCorpo');
            tbody.innerHTML = '';

            fornecedores.forEach(f => {
                const tr = document.createElement('tr');
                const id = document.createElement('td');
                id.textContent = f.id_fornecedor;
                const nome = document.createElement('td');
                const nomeEmNegrito = document.createElement('b');
                nomeEmNegrito.textContent = f.nome_fornecedor;
                nome.appendChild(nomeEmNegrito);
                const acoes = document.createElement('td');
                const editar = document.createElement('button');
                editar.type = 'button';
                editar.className = 'btn-edit';
                editar.textContent = 'Alterar';
                editar.addEventListener('click', () => abrirModalEditar(f));
                const excluir = document.createElement('button');
                excluir.type = 'button';
                excluir.className = 'btn-delete';
                excluir.textContent = 'Excluir';
                excluir.addEventListener('click', () => excluirFornecedor(f.id_fornecedor));
                acoes.append(editar, excluir);
                tr.append(id, nome, acoes);
                tbody.appendChild(tr);
            });
        } catch (erro) { console.error(erro); }
    }

    // 2. CADASTRAR REGISTRO (POST)
    document.getElementById('formFornecedor').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_fornecedor: document.getElementById('id_fornecedor').value,
            nome_fornecedor: document.getElementById('nome_fornecedor').value
        };
        const resposta = await fetch(API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (resposta.ok) {
            document.getElementById('formFornecedor').reset();
            carregarFornecedores();
        }
    });

    // 3. EXCLUIR REGISTRO (DELETE)
    async function excluirFornecedor(id) {
        if (confirm(`Tem certeza que deseja excluir o fornecedor ID ${id}?`)) {
            try {
                const resposta = await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' });
                const resultado = await resposta.json();
                
                if(resposta.ok) {
                    exibirMensagem(resultado.mensagem, 'success');
                    carregarFornecedores();
                } else {
                    exibirMensagem(resultado.mensagem || resultado.erro, 'danger');
                }
            } catch (e) { exibirMensagem('Erro de conexão.', 'danger'); }
        }
    }

    // 4. FUNÇÕES DO MODAL (PUT)
    function abrirModalEditar(fornecedor) {
        document.getElementById('edit_id').value = fornecedor.id_fornecedor;
        document.getElementById('edit_nome').value = fornecedor.nome_fornecedor || '';
        abrirModal('modalEditar');
    }

    document.getElementById('formEditarFornecedor').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_fornecedor: document.getElementById('edit_id').value,
            nome_fornecedor: document.getElementById('edit_nome').value
        };

        const resposta = await fetch(API_URL, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        
        const resultado = await resposta.json();
        if (resposta.ok) {
            exibirMensagem(resultado.mensagem, 'success');
            fecharModal();
            carregarFornecedores();
        } else {
            exibirMensagem(resultado.erro, 'danger');
        }
    });

    function exibirMensagem(texto, tipo) {
        const msgDiv = document.getElementById('mensagem');
        msgDiv.innerText = texto; msgDiv.className = `alert ${tipo}`; msgDiv.style.display = 'block';
        setTimeout(() => msgDiv.style.display = 'none', 4000);
    }

    carregarFornecedores();
</script>
</body>
</html>	
