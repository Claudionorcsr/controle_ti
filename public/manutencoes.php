<?php require_once '../config/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Manutenções</title>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/modal.css">
    <script src="js/menu.js?v=6" defer></script>
    <script src="js/form-helpers.js" defer></script>
    <script src="js/modal.js" defer></script>
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #e67e22;
            --success: #2ecc71;
            --danger: #e74c3c;
            --bg-light: #f8f9fa;
            --border-color: #e2e8f0;
            --text-main: #334155;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
            color: var(--text-main);
            margin: 0;
            padding: 20px;
        }

        .main-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid var(--bg-light);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .section-header h2 {
            margin: 0;
            font-size: 22px;
            color: var(--primary);
            font-weight: 700;
        }

        .section-header .subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* Formulário Elegante */
        .form-section-title {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin: 20px 0 10px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-color);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .form-control {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-control label {
            font-size: 13px;
            font-weight: 600;
            color: var(--primary);
        }

        input, select, textarea {
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 14px;
            background-color: var(--bg-light);
            color: var(--text-main);
            transition: all 0.2s ease;
        }

        input:focus, select:focus, textarea:focus {
            background-color: #fff;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(230, 126, 34, 0.15);
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        /* Switch customizado para Garantia */
        .switch-container {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 48px;
            height: 24px;
        }

        .switch input { opacity: 0; width: 0; height: 0; }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1;
            transition: .3s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }

        input:checked + .slider { background-color: var(--accent); }
        input:checked + .slider:before { transform: translateX(24px); }

        .btn-container {
            text-align: right;
            margin-top: 25px;
        }

        button {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 12px 32px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(230, 126, 34, 0.2);
            transition: all 0.2s ease;
        }

        button:hover {
            background-color: #d35400;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(230, 126, 34, 0.3);
        }

        /* Tabela Estilo Painel Administrativo */
        .table-responsive {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: var(--bg-light);
            color: var(--primary);
            padding: 14px 16px;
            font-weight: 600;
            border-bottom: 2px solid var(--border-color);
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f8fafc; }

        /* Badges de Status Modernas */
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-active { background-color: #ffeeb3; color: #b7791f; border: 1px solid #fbd38d; }
        .badge-success { background-color: #d4edda; color: #155724; }
        .badge-danger { background-color: #fde8e8; color: #9b1c1c; }

        /* Notificações em Toast */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .success { background-color: #def7ec; color: #03543f; border: 1px solid #bcf0da; }
        .danger { background-color: #fde8e8; color: #9b1c1c; border: 1px solid #fcd2d2; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body data-perfil="<?php echo htmlspecialchars($_SESSION['usuario_perfil'], ENT_QUOTES, 'UTF-8'); ?>" data-usuario-logado="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

<div class="container">
    <!-- Bloco 1: Abertura de Ordem de Serviço -->
    <div class="main-card">
        <div class="section-header">
            <div>
                <h2 id="tituloFormulario">Registrar Manutenção</h2>
                <div class="subtitle">Abertura e controle de reparos de hardware ativos</div>
            </div>
        </div>
        
        <div id="mensagem" class="alert"></div>

        <form id="formManutencao">
            <div class="form-section-title">Informações Básicas</div>
            <div class="form-grid">
                <div class="form-control">
                    <label for="id_manutencao">Nº Registro Manutenção (ID)</label>
                    <input type="number" id="id_manutencao" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=manutencoes" data-proximo-id-campo="id_manutencao">
                </div>
                <div class="form-control">
                    <label for="id_equipamento">Equipamento Vinculado</label>
                    <select id="id_equipamento" required>
                        <option value="">Selecione o equipamento...</option>
                    </select>
                </div>
                <div class="form-control">
                    <label for="data_recebido">Data de Entrada</label>
                    <input type="date" id="data_recebido" required>
                </div>
                <div class="form-control">
                    <label for="data_devolucao">Data de Devolução</label>
                    <input type="date" id="data_devolucao">
                </div>
            </div>

            <div class="form-section-title">Diagnóstico Técnico</div>
            <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="form-control">
                    <label for="descricao_problema">Descrição do Problema Relatado</label>
                    <textarea id="descricao_problema" placeholder="Detalhe as falhas apresentadas no dispositivo..."></textarea>
                </div>
                <div class="form-control">
                    <label for="servico_realizado">Serviço Realizado / Solução</label>
                    <textarea id="servico_realizado" placeholder="Descreva as ações tomadas para a resolução do defeito..."></textarea>
                </div>
            </div>

            <div class="form-section-title">Garantia Comercial</div>
            <div class="form-grid" style="grid-template-columns: 240px 1fr; align-items: center;">
                <div class="switch-container">
                    <label class="switch">
                        <input type="checkbox" id="acionado_garantia">
                        <span class="slider"></span>
                    </label>
                    <span style="font-size: 14px; font-weight: 600;">Acionou Garantia de Fábrica?</span>
                </div>
                <div class="form-control" id="box_descricao_acionado" style="display: none;">
                    <label for="descricao_acionado">Protocolo / Detalhes do Acionamento</label>
                    <input type="text" id="descricao_acionado" placeholder="Ex: Autorizada acionada sob RMA nº 4892">
                </div>
            </div>

            <div class="btn-container">
                <button type="submit" id="btnSalvarManutencao">Salvar Manutenção</button>
            </div>
        </form>
    </div>

    <div class="main-card">
        <div class="section-header">
            <div>
                <h2>Manutenções Registradas</h2>
                <div class="subtitle">Histórico de equipamentos encaminhados para reparo</div>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nº Registro</th>
                        <th>Equipamento</th>
                        <th>Data de Entrada</th>
                        <th>Data de Devolução</th>
                        <th>Problema Relatado</th>
                        <th>Serviço Realizado</th>
                        <th>Garantia Acionada</th>
                        <th id="colunaAcoes">Ações</th>
                    </tr>
                </thead>
                <tbody id="tabelaManutencoesCorpo">
                    <tr>
                        <td colspan="8" style="text-align: center; color: #64748b;">Carregando manutenções...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL FLUTUANTE PARA ALTERAR MANUTENÇÃO -->
<div id="modalEditar" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="tituloModal">
        <h3 id="tituloModal">Alterar Manutenção</h3>
        <form id="formEditarManutencao">
            <div class="form-control">
                <label for="edit_id_manutencao">Nº Registro Manutenção (ID)</label>
                <input type="number" id="edit_id_manutencao" readonly style="background: #eee;">
            </div>
            <div class="form-control">
                <label for="edit_id_equipamento">Equipamento Vinculado</label>
                <select id="edit_id_equipamento" required>
                    <option value="">Selecione o equipamento...</option>
                </select>
            </div>
            <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="form-control">
                    <label for="edit_data_recebido">Data de Entrada</label>
                    <input type="date" id="edit_data_recebido" required>
                </div>
                <div class="form-control">
                    <label for="edit_data_devolucao">Data de Devolução</label>
                    <input type="date" id="edit_data_devolucao">
                </div>
            </div>
            <div class="form-control">
                <label for="edit_descricao_problema">Descrição do Problema Relatado</label>
                <textarea id="edit_descricao_problema" rows="3"></textarea>
            </div>
            <div class="form-control">
                <label for="edit_servico_realizado">Serviço Realizado / Solução</label>
                <textarea id="edit_servico_realizado" rows="3"></textarea>
            </div>
            <div class="switch-container" style="margin-top: 10px;">
                <label class="switch">
                    <input type="checkbox" id="edit_acionado_garantia">
                    <span class="slider"></span>
                </label>
                <span style="font-size: 14px; font-weight: 600;">Acionou Garantia de Fábrica?</span>
            </div>
            <div class="form-control" id="edit_box_descricao_acionado" style="display: none;">
                <label for="edit_descricao_acionado">Protocolo / Detalhes do Acionamento</label>
                <input type="text" id="edit_descricao_acionado">
            </div>
            <div class="modal-buttons">
                <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                <button type="submit" style="background-color:#2ecc71;">Atualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        document.getElementById('colunaAcoes').hidden = document.body.dataset.perfil !== 'administrador';
        document.getElementById('acionado_garantia').addEventListener('change', atualizarCampoGarantia);
        document.getElementById('edit_acionado_garantia').addEventListener('change', atualizarCampoGarantiaEdicao);
        atualizarCampoGarantia();
        await carregarEquipamentos();
        await carregarManutencoes();
    });

    async function requisicaoJson(url, opcoes) {
        const resposta = await fetch(url, opcoes);
        let dados;

        try {
            dados = await resposta.json();
        } catch (erro) {
            throw new Error('O servidor retornou uma resposta inválida.');
        }

        if (!resposta.ok) {
            throw new Error(dados.mensagem || dados.erro || 'Não foi possível concluir a operação.');
        }

        return dados;
    }

    async function carregarEquipamentos() {
        const select = document.getElementById('id_equipamento');
        const selectEdicao = document.getElementById('edit_id_equipamento');

        try {
            const equipamentos = await requisicaoJson('../api/equipamentos.php');
            if (!Array.isArray(equipamentos)) {
                throw new Error('A lista de equipamentos retornada pelo servidor é inválida.');
            }

            select.replaceChildren(new Option('Selecione o equipamento...', ''));
            selectEdicao.replaceChildren(new Option('Selecione o equipamento...', ''));
            if (equipamentos.length === 0) {
                select.options[0].textContent = 'Nenhum equipamento cadastrado.';
                selectEdicao.options[0].textContent = 'Nenhum equipamento cadastrado.';
                return;
            }

            equipamentos.forEach((equipamento) => {
                const opcao = new Option(
                    `BMP: ${equipamento.bmp} | S/N: ${equipamento.sn}`,
                    equipamento.id_equip
                );
                select.add(opcao);
                selectEdicao.add(new Option(
                    `BMP: ${equipamento.bmp} | S/N: ${equipamento.sn}`,
                    equipamento.id_equip
                ));
            });
        } catch (erro) {
            select.replaceChildren(new Option('Não foi possível carregar os equipamentos.', ''));
            selectEdicao.replaceChildren(new Option('Não foi possível carregar os equipamentos.', ''));
            exibirMensagem(`Erro ao carregar equipamentos: ${erro.message}`, 'danger');
        }
    }

    async function carregarManutencoes() {
        const tbody = document.getElementById('tabelaManutencoesCorpo');

        try {
            const manutencoes = await requisicaoJson('../api/manutencoes.php');
            if (!Array.isArray(manutencoes)) {
                throw new Error('A lista de manutenções retornada pelo servidor é inválida.');
            }

            tbody.replaceChildren();
            if (manutencoes.length === 0) {
                adicionarLinhaVazia(tbody, 'Nenhuma manutenção registrada.', 8);
                return;
            }

            manutencoes.forEach((manutencao) => {
                const linha = document.createElement('tr');
                const equipamento = `BMP: ${manutencao.bmp || '-'} | S/N: ${manutencao.sn || '-'}`;
                const garantia = Number(manutencao.acionado_garantia) === 1 ? 'Sim' : 'Não';

                [
                    manutencao.id_manutencao,
                    equipamento,
                    formatarData(manutencao.data_recebido),
                    formatarData(manutencao.data_devolucao),
                    manutencao.descricao_problema || '-',
                    manutencao.servico_realizado || '-',
                    garantia
                ].forEach((valor) => {
                    const celula = document.createElement('td');
                    celula.textContent = valor === null || valor === undefined ? '-' : String(valor);
                    linha.appendChild(celula);
                });

                if (document.body.dataset.perfil === 'administrador') {
                    const celulaAcoes = document.createElement('td');
                    const botaoEditar = document.createElement('button');
                    botaoEditar.type = 'button';
                    botaoEditar.className = 'btn-edit';
                    botaoEditar.textContent = 'Alterar';
                    botaoEditar.addEventListener('click', () => iniciarEdicao(manutencao));
                    celulaAcoes.appendChild(botaoEditar);
                    linha.appendChild(celulaAcoes);
                }

                tbody.appendChild(linha);
            });
        } catch (erro) {
            adicionarLinhaVazia(tbody, `Erro ao carregar manutenções: ${erro.message}`, 8);
            exibirMensagem(`Erro ao carregar manutenções: ${erro.message}`, 'danger');
        }
    }

    function iniciarEdicao(manutencao) {
        document.getElementById('edit_id_manutencao').value = manutencao.id_manutencao;
        document.getElementById('edit_id_equipamento').value = manutencao.id_equipamento;
        document.getElementById('edit_data_recebido').value = String(manutencao.data_recebido || '').slice(0, 10);
        document.getElementById('edit_data_devolucao').value = String(manutencao.data_devolucao || '').slice(0, 10);
        document.getElementById('edit_descricao_problema').value = manutencao.descricao_problema || '';
        document.getElementById('edit_servico_realizado').value = manutencao.servico_realizado || '';
        document.getElementById('edit_acionado_garantia').checked = Number(manutencao.acionado_garantia) === 1;
        document.getElementById('edit_descricao_acionado').value = manutencao.descricao_acionado || '';
        atualizarCampoGarantiaEdicao();
        abrirModal('modalEditar');
    }

    function adicionarLinhaVazia(tbody, texto, colunas) {
        const linha = document.createElement('tr');
        const celula = document.createElement('td');
        celula.colSpan = colunas;
        celula.style.textAlign = 'center';
        celula.style.color = '#64748b';
        celula.textContent = texto;
        linha.appendChild(celula);
        tbody.appendChild(linha);
    }

    function formatarData(data) {
        if (!data) {
            return '-';
        }

        const partes = String(data).slice(0, 10).split('-');
        return partes.length === 3 ? `${partes[2]}/${partes[1]}/${partes[0]}` : String(data);
    }

    function atualizarCampoGarantia() {
        const acionado = document.getElementById('acionado_garantia').checked;
        const campo = document.getElementById('box_descricao_acionado');
        campo.style.display = acionado ? 'flex' : 'none';
    }

    function atualizarCampoGarantiaEdicao() {
        const acionado = document.getElementById('edit_acionado_garantia').checked;
        const campo = document.getElementById('edit_box_descricao_acionado');
        campo.style.display = acionado ? 'flex' : 'none';
    }

    document.getElementById('formManutencao').addEventListener('submit', async (evento) => {
        evento.preventDefault();

        const formulario = evento.currentTarget;
        const botao = document.getElementById('btnSalvarManutencao');
        const payload = {
            id_manutencao: document.getElementById('id_manutencao').value,
            id_equipamento: document.getElementById('id_equipamento').value,
            data_recebido: document.getElementById('data_recebido').value,
            data_devolucao: document.getElementById('data_devolucao').value,
            descricao_problema: document.getElementById('descricao_problema').value,
            servico_realizado: document.getElementById('servico_realizado').value,
            acionado_garantia: document.getElementById('acionado_garantia').checked ? 1 : 0,
            descricao_acionado: document.getElementById('descricao_acionado').value
        };

        botao.disabled = true;
        try {
            const resultado = await requisicaoJson('../api/manutencoes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            exibirMensagem(resultado.mensagem || 'Manutenção salva com sucesso.', 'success');
            formulario.reset();
            document.getElementById('tituloFormulario').textContent = 'Registrar Manutenção';
            document.getElementById('btnSalvarManutencao').textContent = 'Salvar Manutenção';
            atualizarCampoGarantia();
            carregarProximoId(document.getElementById('id_manutencao'));
            await carregarManutencoes();
        } catch (erro) {
            exibirMensagem(`Erro ao salvar manutenção: ${erro.message}`, 'danger');
        } finally {
            botao.disabled = false;
        }
    });

    document.getElementById('formEditarManutencao').addEventListener('submit', async (evento) => {
        evento.preventDefault();

        const payload = {
            id_manutencao: document.getElementById('edit_id_manutencao').value,
            id_equipamento: document.getElementById('edit_id_equipamento').value,
            data_recebido: document.getElementById('edit_data_recebido').value,
            data_devolucao: document.getElementById('edit_data_devolucao').value,
            descricao_problema: document.getElementById('edit_descricao_problema').value,
            servico_realizado: document.getElementById('edit_servico_realizado').value,
            acionado_garantia: document.getElementById('edit_acionado_garantia').checked ? 1 : 0,
            descricao_acionado: document.getElementById('edit_descricao_acionado').value
        };

        try {
            const resultado = await requisicaoJson('../api/manutencoes.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            exibirMensagem(resultado.mensagem || 'Manutenção atualizada com sucesso.', 'success');
            fecharModal();
            await carregarManutencoes();
        } catch (erro) {
            exibirMensagem(`Erro ao atualizar manutenção: ${erro.message}`, 'danger');
        }
    });

    function exibirMensagem(texto, tipo) {
        const mensagem = document.getElementById('mensagem');
        mensagem.textContent = texto;
        mensagem.className = `alert ${tipo}`;
        mensagem.style.display = 'block';
    }
</script>
</body>
</html>
