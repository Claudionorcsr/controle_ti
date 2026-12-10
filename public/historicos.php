<?php require_once '../config/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Status de Ativos</title>
    <link rel="stylesheet" href="css/menu.css">
    <script src="js/menu.js?v=6" defer></script>
    <script src="js/form-helpers.js" defer></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 1150px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .form-control { display: flex; flex-direction: column; }
        .form-control label { font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #7f8c8d; }
        input, select { padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 14px; background: white; }
        input:focus, select:focus { border-color: #2980b9; outline: none; }
        .btn-container { text-align: right; }
        button { background-color: #2980b9; color: white; border: none; padding: 12px 30px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #1f618d; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; font-size: 13px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eceff1; }
        th { background-color: #f8f9fa; color: #34495e; font-weight: 600; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; display: none; font-size: 14px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .status-badge { background-color: #ebf5fb; color: #2e86c1; border: 1px solid #aed6f1; }
    </style>
</head>
<body data-perfil="<?php echo htmlspecialchars($_SESSION['usuario_perfil'], ENT_QUOTES, 'UTF-8'); ?>" data-usuario-logado="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

<div class="container">
    <h2>Registrar Alteração de Status (Auditoria)</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formHistorico">
        <div class="form-grid">
            <div class="form-control">
                <label for="id_historico">Nº Registro (ID)</label>
                <input type="number" id="id_historico" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=historicos" data-proximo-id-campo="id_historico">
            </div>
            <div class="form-control">
                <label for="id_equipamento">Equipamento alvo</label>
                <select id="id_equipamento" required>
                    <option value="">Selecione...</option>
                </select>
            </div>
            <div class="form-control">
                <label for="status_ant">Status Anterior (Opcional)</label>
                <select id="status_ant">
                    <option value="">Nenhum / Desconhecido</option>
                    <option value="Em Estoque">Em Estoque</option>
                    <option value="Em Uso">Em Uso</option>
                    <option value="Em Manutenção">Em Manutenção</option>
                    <option value="Para Descarte">Para Descarte</option>
                </select>
            </div>
            <div class="form-control">
                <label for="status_novo">Novo Status</label>
                <select id="status_novo" required>
                    <option value="">Selecione...</option>
                    <option value="Em Estoque">Em Estoque</option>
                    <option value="Em Uso">Em Uso</option>
                    <option value="Em Manutenção">Em Manutenção</option>
                    <option value="Para Descarte">Para Descarte</option>
                </select>
            </div>
            <div class="form-control">
                <label for="id_subdepart">Subdepartamento</label>
                <select id="id_subdepart" required>
                    <option value="">Selecione...</option>
                </select>
            </div>
        </div>

        <div class="form-grid" style="grid-template-columns: 1fr;">
            <div class="form-control">
                <label for="motivo_alter">Motivo da Mudança</label>
                <input type="text" id="motivo_alter" placeholder="Ex: Equipamento apresentou falhas e foi enviado para a TI">
            </div>
        </div>

        <div class="btn-container">
            <button type="submit">Gravar Movimentação</button>
        </div>
    </form>

    <h2>Histórico Completo de Movimentações</h2>
    <table style="overflow-x: auto; display: block;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Equipamento (BMP)</th>
                <th>S/N</th>
                <th>Status Ant.</th>
                <th>Status Novo</th>
                <th>Data Modificação</th>
                <th>Motivo / Justificativa</th>
                <th>Subdepartamento</th>
            </tr>
        </thead>
        <tbody id="tabelaHistCorpo">
            <tr>
                <td colspan="8" style="text-align: center; color: #95a5a6;">Carregando histórico de auditoria...</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        carregarEquipamentos();
        carregarSubdepartamentos();
        carregarHistorico();
    });

    async function carregarEquipamentos() {
        try {
            const resposta = await fetch('../api/equipamentos.php');
            const dados = await resposta.json();
            const select = document.getElementById('id_equipamento');
            dados.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id_equip;
                opt.textContent = `BMP: ${item.bmp} | S/N: ${item.sn}`;
                select.appendChild(opt);
            });
        } catch (e) { console.error("Erro nos equipamentos"); }
    }

    async function carregarSubdepartamentos() {
        try {
            const resposta = await fetch('../api/subdepartamentos.php');
            const dados = await resposta.json();
            const select = document.getElementById('id_subdepart');
            dados.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id_subdepart;
                opt.textContent = item.nome;
                select.appendChild(opt);
            });
        } catch (e) { console.error("Erro nos subdepartamentos"); }
    }

    function formatarTimestamp(ts) {
        if(!ts) return '-';
        const d = new Date(ts);
        return d.toLocaleString('pt-BR');
    }

    async function carregarHistorico() {
        try {
            const resposta = await fetch('../api/historicos.php');
            const dados = await resposta.json();
            const tbody = document.getElementById('tabelaHistCorpo');
            tbody.innerHTML = '';

            if (dados.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: #95a5a6;">Nenhuma movimentação registrada.</td></tr>';
                return;
            }

            dados.forEach(h => {
                const tr = document.createElement('tr');
                const valores = [
                    h.id_historico,
                    h.bmp || '-',
                    h.sn || '-',
                    h.status_ant || '-',
                    h.status_novo || '-',
                    formatarTimestamp(h.data_alter),
                    h.motivo_alter || '-',
                    h.nome || '-'
                ];

                valores.forEach((valor, indice) => {
                    const celula = document.createElement('td');
                    let conteudo = document.createElement('span');

                    if (indice === 1 || indice === 7) {
                        conteudo = document.createElement('b');
                    } else if (indice === 3 || indice === 4) {
                        conteudo.className = indice === 4 ? 'badge status-badge' : 'badge';
                        if (indice === 3) {
                            conteudo.style.backgroundColor = '#f2f4f4';
                            conteudo.style.color = '#7f8c8d';
                        }
                    }

                    conteudo.textContent = valor === null || valor === undefined ? '-' : String(valor);
                    celula.appendChild(conteudo);
                    tr.appendChild(celula);
                });
                tbody.appendChild(tr);
            });
        } catch (erro) { exibirMensagem('Erro ao carregar log de auditoria.', 'danger'); }
    }

    document.getElementById('formHistorico').addEventListener('submit', async (evt) => {
        evt.preventDefault();

        const payload = {
            id_historico: document.getElementById('id_historico').value,
            id_equipamento: document.getElementById('id_equipamento').value,
            status_ant: document.getElementById('status_ant').value,
            status_novo: document.getElementById('status_novo').value,
            motivo_alter: document.getElementById('motivo_alter').value,
            id_subdepart: document.getElementById('id_subdepart').value
        };

        try {
            const resposta = await fetch('../api/historicos.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const resultado = await resposta.json();

            if (resposta.ok) {
                exibirMensagem(resultado.mensagem, 'success');
                document.getElementById('formHistorico').reset();
                carregarHistorico();
            } else {
                exibirMensagem(resultado.mensagem || resultado.erro, 'danger');
            }
        } catch (erro) { exibirMensagem('Falha de conexão externa.', 'danger'); }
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
