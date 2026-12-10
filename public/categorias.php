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
    <title>Cadastro de Categorias</title>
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
        button { background-color: #16a085; color: white; border: none; padding: 12px 25px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #11ddaf; }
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
    <h2>Cadastrar Categoria de Equipamento</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formCategoria">
        <div class="form-grid">
            <div class="form-control" style="flex: 1;">
                <label for="id_categoria">Código ID</label>
                <input type="number" id="id_categoria" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=categorias" data-proximo-id-campo="id_categoria">
            </div>
            <div class="form-control" style="flex: 3;">
                <label for="nome_cat">Nome da Categoria</label>
                <input type="text" id="nome_cat" required placeholder="Ex: Informática, Armamento, rádio">
            </div>
        </div>
        <div class="form-grid" style="grid-template-columns: 1fr;">
            <div class="form-control">
                <label for="descricao_cat">Descrição da Categoria</label>
                <input type="text" id="descricao_cat" placeholder="Ex: Computadores, notebooks, monitores e periféricos">
            </div>
        </div>
        <div class="btn-container">
            <button type="submit">Salvar Categoria</button>
        </div>
    </form>

    <h2>Categorias Cadastradas</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">ID</th>
                <th style="width: 40%;">Nome da Categoria</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="tabelaCorpo">
            <tr>
                <td colspan="3" style="text-align: center; color: #95a5a6;">Carregando dados...</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- JANELA FLUTUANTE (MODAL) PARA ALTERAR REGISTRO -->
<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar Categoria</h3>
        <form id="formEditarCategoria">
            <div class="form-control" style="margin-bottom: 15px;">
                <label>ID (Não alterável)</label>
                <input type="number" id="edit_id" readonly style="background: #eee;">
            </div>
            <div class="form-control" style="margin-bottom: 15px;">
                <label>Nome da Categoria</label>
                <input type="text" id="edit_nome" required>
            </div>
			<div class="form-control" style="margin-bottom: 15px;">
                <label>Descrição da Categoria</label>
                <input type="text" id="edit_descricao">
            </div>
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                <button type="submit">Atualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
     const API_URL = '../api/categorias.php';

    // 1. LISTAR REGISTROS (GET) 
    async function carregarCategorias() {
        try {
            const resposta = await fetch(API_URL);
            const categorias = await resposta.json();
            const tbody = document.getElementById('tabelaCorpo');
            tbody.innerHTML = '';

            categorias.forEach(c => {
                const tr = document.createElement('tr');
                const id = document.createElement('td');
                id.textContent = c.id_categoria;
                const nome = document.createElement('td');
                const nomeEmNegrito = document.createElement('b');
                nomeEmNegrito.textContent = c.nome_cat;
                nome.appendChild(nomeEmNegrito);
                const acoes = document.createElement('td');
                const editar = document.createElement('button');
                editar.type = 'button';
                editar.className = 'btn-edit';
                editar.textContent = 'Alterar';
                editar.addEventListener('click', () => abrirModalEditar(c));
                const excluir = document.createElement('button');
                excluir.type = 'button';
                excluir.className = 'btn-delete';
                excluir.textContent = 'Excluir';
                excluir.addEventListener('click', () => excluirCategoria(c.id_categoria));
                acoes.append(editar, excluir);
                tr.append(id, nome, acoes);
                tbody.appendChild(tr);
            });
        } catch (erro) { console.error(erro); }
    }

    // 2. CADASTRAR REGISTRO (POST)
    document.getElementById('formCategoria').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_categoria: document.getElementById('id_categoria').value,
            nome_cat: document.getElementById('nome_cat').value,
            descricao_cat: document.getElementById('descricao_cat').value			
        };
        const resposta = await fetch(API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (resposta.ok) {
            document.getElementById('formCategoria').reset();
            carregarCategorias();
        }
    });

    // 3. EXCLUIR REGISTRO (DELETE)
    async function excluirCategoria(id) {
        if (confirm(`Tem certeza que deseja excluir a categoria ID ${id}?`)) {
            try {
                const resposta = await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' });
                const resultado = await resposta.json();
                
                if(resposta.ok) {
                    exibirMensagem(resultado.mensagem, 'success');
                    carregarCategorias();
                } else {
                    exibirMensagem(resultado.mensagem || resultado.erro, 'danger');
                }
            } catch (e) { exibirMensagem('Erro de conexão.', 'danger'); }
        }
    }

    // 4. FUNÇÕES DO MODAL (PUT)
    function abrirModalEditar(categoria) {
        document.getElementById('edit_id').value = categoria.id_categoria;
        document.getElementById('edit_nome').value = categoria.nome_cat || '';
		document.getElementById('edit_descricao').value = categoria.descricao_cat || '';
        abrirModal('modalEditar');
    }

    document.getElementById('formEditarCategoria').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_categoria: document.getElementById('edit_id').value,
            nome_cat: document.getElementById('edit_nome').value,
			descricao_cat: document.getElementById('edit_descricao').value	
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
            carregarCategorias();
        } else {
            exibirMensagem(resultado.erro, 'danger');
        }
    });


    function exibirMensagem(texto, tipo) {
        const msgDiv = document.getElementById('mensagem');
        msgDiv.innerText = texto;
        msgDiv.className = `alert ${tipo}`;
        msgDiv.style.display = 'block';
        setTimeout(() => msgDiv.style.display = 'none', 4000);
    }
	
	carregarCategorias();
</script>
</body>
</html>
