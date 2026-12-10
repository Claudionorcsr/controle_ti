<?php
require_once '../config/auth.php'; 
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
    <title>Inventário de Equipamentos</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .form-control { display: flex; flex-direction: column; }
        .form-control label { font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #7f8c8d; }
        input, select, textarea { padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 14px; background: white; font-family: inherit; }
        input:focus, select:focus, textarea:focus { border-color: #2980b9; outline: none; }
        .btn-container { text-align: right; margin-top: 10px; }
        button { background-color: #2980b9; color: white; border: none; padding: 12px 30px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #1f618d; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; font-size: 14px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eceff1; }
        th { background-color: #f8f9fa; color: #34495e; font-weight: 600; }
        tr:hover { background-color: #f9f9f9; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; display: none; font-size: 14px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .btn-add-related { margin-top: 8px; padding: 8px 12px; background-color: #27ae60; font-size: 12px; }
        .btn-add-related:hover { background-color: #1e8449; }
    </style>
</head>
<body data-perfil="<?php echo htmlspecialchars($_SESSION['usuario_perfil'], ENT_QUOTES, 'UTF-8'); ?>" data-usuario-logado="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

<div class="container">
    <h2>Cadastrar Equipamento / Ativo</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formEquipamento">
        <div class="form-grid">
            <div class="form-control">
                <label for="id_equip">Código ID Único</label>
                <input type="number" id="id_equip" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=equipamentos" data-proximo-id-campo="id_equip">
            </div>
            <div class="form-control">
                <label for="bmp">Número de BMP (Patrimônio)</label>
                <input type="number" id="bmp" required placeholder="Ex: 88123456">
            </div>
            <div class="form-control">
                <label for="sn">Número de Série (S/N)</label>
                <input type="text" id="sn" required placeholder="Ex: SN-A102B93">
            </div>
            <div class="form-control">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" rows="3" placeholder="Descreva o equipamento"></textarea>
            </div>
            <div class="form-control">
                <label for="id_cat">Categoria</label>
                <select id="id_cat">
                    <option value="">Selecione...</option>
                </select>
                <button type="button" class="btn-add-related" onclick="abrirModal('modalNovaCategoria')">+ Cadastrar categoria</button>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-control">
                <label for="id_fornecedor">Fornecedor</label>
                <select id="id_fornecedor">
                    <option value="">Selecione...</option>
                </select>
                <button type="button" class="btn-add-related" onclick="abrirModal('modalNovoFornecedor')">+ Cadastrar fornecedor</button>
            </div>
            <div class="form-control">
                <label for="dt_recebimento">Data de Recebimento</label>
                <input type="date" id="dt_recebimento">
            </div>
            <div class="form-control">
                <label for="nr_gmm">Número do GMM</label>
                <input type="number" id="nr_gmm" placeholder="Ex: 405">
            </div>
            <div class="form-control">
                <label for="garantia">Término da Garantia</label>
                <input type="date" id="garantia">
            </div>
            <div class="form-control">
                <label for="valor">Valor de Aquisição (R$)</label>
                <input type="number" id="valor" step="0.01" placeholder="Ex: 2450.00">
            </div>
        </div>

        <div class="btn-container">
            <button type="submit">Patrimoniar Equipamento</button>
        </div>
    </form>

    <h2>Equipamentos em Inventário</h2>
    <table style="overflow-x: auto; display: block;">
        <thead>
            <tr>
                <th>ID</th>
                <th>BMP</th>
                <th>S/N</th>
                <th>Descrição</th>
                <th>Categoria</th>
                <th>Fornecedor</th>
                <th>Recebimento</th>
                <th>GMM</th>
                <th>Garantia</th>
                <th>Valor</th>
				<th>Ações</th>
            </tr>
        </thead>
        <tbody id="tabelaEquipCorpo">
            <tr>
                <td colspan="11" style="text-align: center; color: #95a5a6;">Carregando inventário...</td>
            </tr>
        </tbody>
    </table>
</div>

<div id="modalNovaCategoria" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloNovaCategoria">
        <h3 id="tituloNovaCategoria">Cadastrar categoria</h3>
        <form id="formNovaCategoria">
            <div class="form-control">
                <label for="nova_id_categoria">Código ID</label>
                <input type="number" id="nova_id_categoria" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=categorias" data-proximo-id-campo="id_categoria">
            </div>
            <div class="form-control">
                <label for="novo_nome_cat">Nome da categoria</label>
                <input type="text" id="novo_nome_cat" required>
            </div>
            <div class="form-control">
                <label for="nova_descricao_cat">Descrição</label>
                <input type="text" id="nova_descricao_cat">
            </div>
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                <button type="submit">Salvar categoria</button>
            </div>
        </form>
    </div>
</div>

<div id="modalNovoFornecedor" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloNovoFornecedor">
        <h3 id="tituloNovoFornecedor">Cadastrar fornecedor</h3>
        <form id="formNovoFornecedor">
            <div class="form-control">
                <label for="novo_id_fornecedor">Código ID</label>
                <input type="number" id="novo_id_fornecedor" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=fornecedores" data-proximo-id-campo="id_fornecedor">
            </div>
            <div class="form-control">
                <label for="novo_nome_fornecedor">Nome do fornecedor</label>
                <input type="text" id="novo_nome_fornecedor" required>
            </div>
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                <button type="submit">Salvar fornecedor</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL FLUTUANTE PARA ALTERAR EQUIPAMENTO -->
<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar Registro de Ativo</h3>
        <form id="formEditarEquipamento">
            <div class="form-grid">
                <div class="form-control"><label>ID (Fixo)</label><input type="number" id="edit_id" readonly style="background: #eee;"></div>
                <div class="form-control"><label>BMP (Patrimônio)</label><input type="number" id="edit_bmp" required></div>
                <div class="form-control"><label>Número de Série (S/N)</label><input type="text" id="edit_sn" required></div>
                <div class="form-control"><label for="edit_descricao">Descrição</label><textarea id="edit_descricao" rows="3"></textarea></div>
                <div class="form-control"><label>Categoria</label><select id="edit_id_cat"><option value="">Selecione...</option></select></div>
            </div>
            <div class="form-grid">
                <div class="form-control"><label>Fornecedor</label><select id="edit_id_fornecedor"><option value="">Selecione...</option></select></div>
                <div class="form-control"><label>Data Recebimento</label><input type="date" id="edit_dt_recebimento"></div>
                <div class="form-control"><label>Nº GMM</label><input type="number" id="edit_nr_gmm"></div>
                <div class="form-control"><label>Garantia</label><input type="date" id="edit_garantia"></div>
                <div class="form-control"><label>Valor (R$)</label><input type="number" id="edit_valor" step="0.01"></div>
            </div>
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                <button type="submit" style="background-color:#2ecc71;">Atualizar</button>
            </div>
        </form>
    </div>
</div>



<script>
    const API_URL = '../api/equipamentos.php';
    const CATEGORIAS_API_URL = '../api/categorias.php';
    const FORNECEDORES_API_URL = '../api/fornecedores.php';
    document.addEventListener('DOMContentLoaded', async () => {
        try {
            await Promise.all([
                carregarSelect(CATEGORIAS_API_URL, 'id_cat', 'id_categoria', 'nome_cat'),
                carregarSelect(CATEGORIAS_API_URL, 'edit_id_cat', 'id_categoria', 'nome_cat'),
                carregarSelect(FORNECEDORES_API_URL, 'id_fornecedor', 'id_fornecedor', 'nome_fornecedor'),
                carregarSelect(FORNECEDORES_API_URL, 'edit_id_fornecedor', 'id_fornecedor', 'nome_fornecedor')
            ]);
            await carregarEquipamentos();
        } catch (erro) {
            exibirMensagem(erro.message || 'Falha ao carregar os dados do formulário.', 'danger');
        }
    });

    async function carregarSelect(url, elementId, keyName, valueName) {
        const resposta = await fetch(url);
        const dados = await resposta.json();
        if (!resposta.ok || !Array.isArray(dados)) {
            throw new Error(dados.erro || 'Não foi possível carregar as opções do formulário.');
        }

        const select = document.getElementById(elementId);
        dados.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item[keyName];
            opt.textContent = item[valueName];
            select.appendChild(opt);
        });
    }

    function adicionarOpcaoSelect(selectId, value, label) {
        const select = document.getElementById(selectId);
        const existingOption = Array.from(select.options).find(option => option.value === String(value));
        if (!existingOption) {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = label;
            select.appendChild(option);
        }
        select.value = String(value);
    }

    document.getElementById('formNovaCategoria').addEventListener('submit', async (evt) => {
        evt.preventDefault();
        const payload = {
            id_categoria: document.getElementById('nova_id_categoria').value,
            nome_cat: document.getElementById('novo_nome_cat').value,
            descricao_cat: document.getElementById('nova_descricao_cat').value
        };

        try {
            const resposta = await fetch(CATEGORIAS_API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Não foi possível cadastrar a categoria.');
            }

            adicionarOpcaoSelect('id_cat', payload.id_categoria, payload.nome_cat);
            adicionarOpcaoSelect('edit_id_cat', payload.id_categoria, payload.nome_cat);
            document.getElementById('formNovaCategoria').reset();
            fecharModal();
            exibirMensagem(resultado.mensagem, 'success');
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro ao cadastrar categoria.', 'danger');
        }
    });

    document.getElementById('formNovoFornecedor').addEventListener('submit', async (evt) => {
        evt.preventDefault();
        const payload = {
            id_fornecedor: document.getElementById('novo_id_fornecedor').value,
            nome_fornecedor: document.getElementById('novo_nome_fornecedor').value
        };

        try {
            const resposta = await fetch(FORNECEDORES_API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Não foi possível cadastrar o fornecedor.');
            }

            adicionarOpcaoSelect('id_fornecedor', payload.id_fornecedor, payload.nome_fornecedor);
            adicionarOpcaoSelect('edit_id_fornecedor', payload.id_fornecedor, payload.nome_fornecedor);
            document.getElementById('formNovoFornecedor').reset();
            fecharModal();
            exibirMensagem(resultado.mensagem, 'success');
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro ao cadastrar fornecedor.', 'danger');
        }
    });

    function formatarData(dataIso) {
        if (!dataIso) return '-';
        const [ano, mes, dia] = String(dataIso).slice(0, 10).split('-');
        if (!ano || !mes || !dia) return '-';
        return `${dia}/${mes}/${ano}`;
    }

    async function carregarEquipamentos() {
        try {
            const resposta = await fetch('../api/equipamentos.php');
            const dados = await resposta.json();
            if (!resposta.ok || !Array.isArray(dados)) {
                throw new Error(dados.erro || 'Não foi possível carregar o inventário.');
            }

            const tbody = document.getElementById('tabelaEquipCorpo');
            tbody.innerHTML = '';

            if (dados.length === 0) {
                tbody.innerHTML = '<tr><td colspan="11" style="text-align: center; color: #95a5a6;">Nenhum equipamento em inventário.</td></tr>';
                return;
            }

            dados.forEach(e => {
                const valorNumerico = Number(e.valor);
                const valorFormatado = e.valor !== null && e.valor !== '' && Number.isFinite(valorNumerico)
                    ? valorNumerico.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
                    : '-';
                const tr = document.createElement('tr');
                const valores = [
                    e.id_equip,
                    e.bmp,
                    e.sn,
                    e.descricao || '-',
                    e.nome_cat || 'Sem categoria',
                    e.nome_fornecedor || 'Sem fornecedor',
                    formatarData(e.dt_recebimento),
                    e.nr_gmm || '-',
                    formatarData(e.garantia),
                    valorFormatado
                ];
                valores.forEach((valor, indice) => {
                    const celula = document.createElement('td');
                    celula.textContent = valor;
                    if (indice === 1) {
                        const negrito = document.createElement('b');
                        negrito.textContent = valor;
                        celula.textContent = '';
                        celula.appendChild(negrito);
                    }
                    tr.appendChild(celula);
                });

                const acoes = document.createElement('td');
                const editar = document.createElement('button');
                editar.type = 'button';
                editar.className = 'btn-edit';
                editar.textContent = 'Alterar';
                editar.addEventListener('click', () => abrirModalEditar(e));
                const excluir = document.createElement('button');
                excluir.type = 'button';
                excluir.className = 'btn-delete';
                excluir.textContent = 'Excluir';
                excluir.addEventListener('click', () => excluirEquipamento(e.id_equip));
                acoes.append(editar, excluir);
                tr.appendChild(acoes);
                tbody.appendChild(tr);
            });
        } catch (erro) {
            exibirMensagem(erro.message || 'Erro ao carregar a listagem do inventário.', 'danger');
        }
    }

    document.getElementById('formEquipamento').addEventListener('submit', async (evt) => {
        evt.preventDefault();
        const payload = obterDadosFormulario('');

        try {
            const resposta = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao cadastrar equipamento.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            document.getElementById('formEquipamento').reset();
            await carregarEquipamentos();
        } catch (erro) {
            exibirMensagem(erro.message || 'Falha de comunicação com o servidor.', 'danger');
        }
    });

    function obterDadosFormulario(prefixo) {
        const campo = id => {
            const campoId = prefixo
                ? (id === 'id_equip' ? 'edit_id' : `${prefixo}_${id}`)
                : id;
            return document.getElementById(campoId).value;
        };
        return {
            id_equip: campo('id_equip'),
            bmp: campo('bmp'),
            sn: campo('sn'),
            descricao: campo('descricao'),
            id_cat: campo('id_cat'),
            id_fornecedor: campo('id_fornecedor'),
            dt_recebimento: campo('dt_recebimento'),
            nr_gmm: campo('nr_gmm'),
            garantia: campo('garantia'),
            valor: campo('valor')
        };
    }

    function abrirModalEditar(equipamento) {
        document.getElementById('edit_id').value = equipamento.id_equip;
        ['bmp', 'sn', 'descricao', 'id_cat', 'id_fornecedor', 'dt_recebimento', 'nr_gmm', 'garantia', 'valor']
            .forEach(campo => {
                let valor = equipamento[campo];
                if (['dt_recebimento', 'garantia'].includes(campo) && valor) {
                    valor = String(valor).slice(0, 10);
                }
                document.getElementById(`edit_${campo}`).value = valor || '';
            });
        abrirModal('modalEditar');
    }

    document.getElementById('formEditarEquipamento').addEventListener('submit', async (evt) => {
        evt.preventDefault();
        const payload = obterDadosFormulario('edit');
        payload.id_equip = document.getElementById('edit_id').value;

        try {
            const resposta = await fetch(API_URL, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao atualizar equipamento.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            fecharModal();
            await carregarEquipamentos();
        } catch (erro) {
            exibirMensagem(erro.message || 'Falha ao atualizar equipamento.', 'danger');
        }
    });

    async function excluirEquipamento(id) {
        if (!confirm(`Remover definitivamente o equipamento ID ${id}?`)) {
            return;
        }

        try {
            const resposta = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, { method: 'DELETE' });
            const resultado = await resposta.json();
            if (!resposta.ok) {
                throw new Error(resultado.mensagem || resultado.erro || 'Erro ao excluir equipamento.');
            }
            exibirMensagem(resultado.mensagem, 'success');
            await carregarEquipamentos();
        } catch (erro) {
            exibirMensagem(erro.message || 'Falha ao excluir equipamento.', 'danger');
        }
    }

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
