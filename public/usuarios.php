<?php require_once '../config/auth.php'; 
      require_once '../config/conexao.php';

$sql = "SELECT id_permissao, permissao FROM permissao ORDER BY permissao ASC";
$stmt = $pdo_ti->query($sql);
$permi = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT id_subdepart, nome FROM SubDepartamento ORDER BY nome ASC";
$stmt1 = $pdo_ti->query($sql);
$subdeparta = $stmt1->fetchAll(PDO::FETCH_ASSOC);
?>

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
    <title>Cadastro de Usuários</title>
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
        button { background-color: #3498db; color: white; border: none; padding: 12px 25px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #2980b9; }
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
    <h2>Cadastrar Novo Usuário</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formUsuario">
        <div class="form-grid">
            <div class="form-control">
                <label for="id_usuario">Identidade / ID</label>
                <input type="number" id="id_usuario" required placeholder="Ex: 1024">
            </div>
            <div class="form-control">
                <label for="nome_guerra">Nome de Guerra</label>
                <input type="text" id="nome_guerra" required placeholder="Ex: silvabs">
            </div>
            <div class="form-control">
                <label for="id_subdepart">SubDepartamento</label>
                <!-- Ajustado id e label -->
                <select id="id_subdepart">
                    <option value="">Selecione...</option>

					 <?php foreach ($subdeparta as $item): ?>
					<option value="<?php echo $item['id_subdepart']; ?>">
                    <?php echo htmlspecialchars($item['nome']); ?>
                </option>
				<?php endforeach; ?>
					
                </select>
            </div>
            <div class="form-control">
                <label for="id_permissao">Permissão de Acesso</label>
                <select id="id_permissao">
                    <option value="">Selecione...</option>
					
				 <?php foreach ($permi as $item): ?>
					<option value="<?php echo $item['id_permissao']; ?>">
                    <?php echo htmlspecialchars($item['permissao']); ?>
                </option>
				<?php endforeach; ?>
				
                </select>
            </div>
        </div>
        <div class="btn-container">
            <button type="submit">Salvar Usuário</button>
        </div>
    </form>

    <h2>Usuários Cadastrados</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome de Guerra</th>
                <th>SubDepartamento</th>
                <th>Permissão</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="tabelaCorpo">
            <tr>
                <td colspan="5" style="text-align: center; color: #95a5a6;">Carregando usuários...</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- JANELA FLUTUANTE (MODAL) PARA ALTERAR REGISTRO -->
<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar Usuário</h3>
        <form id="formEditarUsuario">
            <div class="form-control" style="margin-bottom: 15px;">
                <label>ID (Não alterável)</label>
                <input type="number" id="edit_id" readonly style="background: #eee;">
            </div>
            <div class="form-control" style="margin-bottom: 15px;">
                <label>Nome de Guerra</label>
                <input type="text" id="edit_nome" required>
            </div>
            <div class="form-control" style="margin-bottom: 15px;">
                <label>SubDepartamento</label>
                <select id="edit_subdepart">
                    <option value="">Sem subdepartamento</option>
                    <?php foreach ($subdeparta as $item): ?>
                    <option value="<?php echo htmlspecialchars($item['id_subdepart'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($item['nome'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-control" style="margin-bottom: 15px;">
                <label>Permissão</label>
                <select id="edit_permissao">
                    <option value="">Sem permissão</option>
                    <?php foreach ($permi as $item): ?>
                    <option value="<?php echo htmlspecialchars($item['id_permissao'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($item['permissao'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                    <?php endforeach; ?>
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
    const API_URL = '../api/usuarios.php';
    
    // 1. LISTAR REGISTROS (GET) 
    async function carregarUsuarios() {
        try {
            const resposta = await fetch(API_URL);
            const usuarios = await resposta.json();
            if (!resposta.ok || !Array.isArray(usuarios)) {
                throw new Error(usuarios.erro || 'Não foi possível carregar os usuários.');
            }
            const tbody = document.getElementById('tabelaCorpo');
            tbody.innerHTML = '';

            usuarios.forEach(u => {
                const tr = document.createElement('tr');
                const id = document.createElement('td');
                id.textContent = u.id_usuario;
                const nome = document.createElement('td');
                const nomeEmNegrito = document.createElement('b');
                nomeEmNegrito.textContent = u.nome_guerra;
                nome.appendChild(nomeEmNegrito);
                const subdepartamento = document.createElement('td');
                subdepartamento.textContent = u.nome_subdepart || '-';
                const permissao = document.createElement('td');
                permissao.textContent = u.permissao || '-';
                const acoes = document.createElement('td');
                const editar = document.createElement('button');
                editar.type = 'button';
                editar.className = 'btn-edit';
                editar.textContent = 'Alterar';
                editar.addEventListener('click', () => abrirModalEditar(u));
                const excluir = document.createElement('button');
                excluir.type = 'button';
                excluir.className = 'btn-delete';
                excluir.textContent = 'Excluir';
                excluir.addEventListener('click', () => excluirUsuario(u.id_usuario));
                acoes.append(editar, excluir);
                tr.append(id, nome, subdepartamento, permissao, acoes);
                tbody.appendChild(tr);
            });
        } catch (erro) { console.error(erro); }
    }

    // 2. CADASTRAR REGISTRO (POST)
    document.getElementById('formUsuario').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_usuario: document.getElementById('id_usuario').value,
            nome_guerra: document.getElementById('nome_guerra').value,
            id_subdepart: document.getElementById('id_subdepart').value,
            id_permissao: document.getElementById('id_permissao').value			
        };
        const resposta = await fetch(API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (resposta.ok) {
            document.getElementById('formUsuario').reset();
            carregarUsuarios();
        }
    });

    // 3. EXCLUIR REGISTRO (DELETE)
    async function excluirUsuario(id) {
        if (confirm(`Tem certeza que deseja excluir o usuário ID ${id}?`)) {
            try {
                const resposta = await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' });
                const resultado = await resposta.json();
                
                if(resposta.ok) {
                    exibirMensagem(resultado.mensagem, 'success');
                    carregarUsuarios();
                } else {
                    exibirMensagem(resultado.mensagem || resultado.erro, 'danger');
                }
            } catch (e) { exibirMensagem('Erro de conexão.', 'danger'); }
        }
    }

    // 4. FUNÇÕES DO MODAL (PUT)
    function abrirModalEditar(usuario) {
        document.getElementById('edit_id').value = usuario.id_usuario;
        document.getElementById('edit_nome').value = usuario.nome_guerra || '';
		document.getElementById('edit_subdepart').value = usuario.id_subdepart || '';
		document.getElementById('edit_permissao').value = usuario.id_permissao || '';
        abrirModal('modalEditar');
    }

    document.getElementById('formEditarUsuario').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id_usuario: document.getElementById('edit_id').value,
            nome_guerra: document.getElementById('edit_nome').value,
            id_subdepart: document.getElementById('edit_subdepart').value,
            id_permissao: document.getElementById('edit_permissao').value			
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
            carregarUsuarios();
        } else {
            exibirMensagem(resultado.erro, 'danger');
        }
    });

    function exibirMensagem(texto, tipo) {
        const msgDiv = document.getElementById('mensagem');
        msgDiv.innerText = texto; msgDiv.className = `alert ${tipo}`; msgDiv.style.display = 'block';
        setTimeout(() => msgDiv.style.display = 'none', 4000);
    }

    carregarUsuarios();
</script>

</body>
</html>
