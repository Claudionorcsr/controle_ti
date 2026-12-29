<?php require_once '../config/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baixa e Descarte de Ativos</title>
    <link rel="stylesheet" href="css/menu.css">
    <script src="js/menu.js?v=6" defer></script>
    <script src="js/form-helpers.js" defer></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 1100px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .form-control { display: flex; flex-direction: column; }
        .form-control label { font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #7f8c8d; }
        input, select { padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 14px; background: white; }
        input:focus, select:focus { border-color: #c0392b; outline: none; }
        .btn-container { text-align: right; }
        button { background-color: #c0392b; color: white; border: none; padding: 12px 30px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
        button:hover { background-color: #962d22; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; font-size: 13px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eceff1; }
        th { background-color: #f8f9fa; color: #34495e; font-weight: 600; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; display: none; font-size: 14px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body data-perfil="<?php echo htmlspecialchars($_SESSION['usuario_perfil'], ENT_QUOTES, 'UTF-8'); ?>" data-usuario-logado="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

<div class="container">
    <h2>Registrar Baixa Patrimonial / Descarte</h2>
    <div id="mensagem" class="alert"></div>

    <form id="formDescarte">
        <div class="form-grid">
            <div class="form-control">
                <label for="id_descarte">Nº Termo Descarte (ID)</label>
                <input type="number" id="id_descarte" required readonly data-proximo-id-api="../api/proximo_id.php?recurso=descartes" data-proximo-id-campo="id_descarte">
            </div>
            <div class="form-control">
                <label for="id_equipamento">Equipamento a Descartar</label>
                <select id="id_equipamento" required>
                    <option value="">Selecione...</option>
                </select>
            </div>
            <div class="form-control">
                <label for="data_descarte">Data do Descarte</label>
                <input type="date" id="data_descarte" required>
            </div>
            <div class="form-control">
                <label for="tipo_descarte">Tipo de Descarte</label>
                <select id="tipo_descarte">
                    <option value="">Selecione...</option>
                    <option value="Reciclagem Eletrônica">Reciclagem Eletrônica</option>
                    <option value="Leilão">Leilão</option>
                    <option value="Doação">Doação</option>
                    <option value="Lixo Eletrônico / Destruição">Lixo Eletrônico / Destruição</option>
                </select>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-control">
                <label for="sanitizacao">Sanitização / Limpeza de Dados (TI)</label>
                <input type="text" id="sanitizacao" placeholder="Ex: Desmagnetização e formatação física executadas">
            </div>
            <div class="form-control">
                <label for="destino_descarte">Destino / Empresa Coletora</label>
                <input type="text" id="destino_descarte" placeholder="Ex: Associação Green Reciclagem">
            </div>
            <div class="form-control">
                <label for="documento">Nº do Documento / Ofício de Baixa</label>
                <input type="text" id="documento" placeholder="Ex: Ofício nº 123/2026-LOG">
            </div>
        </div>

        <div class="btn-container">
            <button type="submit">Confirmar Baixa Definitiva</button>
        </div>
    </form>

    <h2>Equipamentos Descartados (Baixas)</h2>
    <table style="overflow-x: auto; display: block;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Equipamento (BMP)</th>
                <th>S/N</th>
                <th>Data Baixa</th>
                <th>Tipo</th>
                <th>Sanitização</th>
                <th>Destinatário / Destino</th>
                <th>Documentação / Ofício</th>
            </tr>
        </thead>
        <tbody id="tabelaDescarteCorpo">
            <tr>
                <td colspan="8" style="text-align: center; color: #95a5a6;">Carregando dados de baixa...</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        carregarEquipamentos();
        carregarDescartes();
    });

    async function carregarEquipamentos() {
        try {
            const resposta = await fetch('../api/equipamentos.php');
            const dados = await resposta.json();
            const select = document.getElementById('id_equipamento');
            select.innerHTML = '<option value="">Selecione...</option>';
            if (!resposta.ok) {
                throw new Error(dados.erro || 'Não foi possível carregar os equipamentos ativos.');
            }
            dados.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id_equip;
                opt.textContent = `BMP: ${item.bmp} | S/N: ${item.sn}`;
                select.appendChild(opt);
            });
        } catch (e) { console.error("Erro nos equipamentos"); }
    }

    function formatarData(dataIso) {
        if(!dataIso) return '-';
        const [ano, mes, dia] = dataIso.split('-');
        return `${dia}/${mes}/${ano}`;
    }

    async function carregarDescartes() {
        try {
            const resposta = await fetch('../api/descartes.php');
            const dados = await resposta.json();
            const tbody = document.getElementById('tabelaDescarteCorpo');
            tbody.innerHTML = '';

            if (dados.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: #95a5a6;">Nenhuma baixa registrada por enquanto.</td></tr>';
                return;
            }

            dados.forEach(d => {
                const tr = document.createElement('tr');
                const valores = [
                    d.id_descarte,
                    d.bmp || '-',
                    d.sn || '-',
                    formatarData(d.data_descarte),
                    d.tipo_descarte || '-',
                    d.sanitizacao || '-',
                    d.destino_descarte || '-',
                    d.documento || '-'
                ];

                valores.forEach((valor, indice) => {
                    const celula = document.createElement('td');
                    let conteudo = document.createElement('span');

                    if (indice === 1 || indice === 7) {
                        conteudo = document.createElement('b');
                    } else if (indice === 4) {
                        conteudo.style.color = '#c0392b';
                        conteudo.style.fontWeight = '600';
                    }

                    conteudo.textContent = valor === null || valor === undefined ? '-' : String(valor);
                    celula.appendChild(conteudo);
                    tr.appendChild(celula);
                });
                tbody.appendChild(tr);
            });
        } catch (erro) { exibirMensagem('Erro ao carregar log de descartes.', 'danger'); }
    }

    document.getElementById('formDescarte').addEventListener('submit', async (evt) => {
        evt.preventDefault();

        const payload = {
            id_descarte: document.getElementById('id_descarte').value,
            id_equipamento: document.getElementById('id_equipamento').value,
            data_descarte: document.getElementById('data_descarte').value,
            tipo_descarte: document.getElementById('tipo_descarte').value,
            sanitizacao: document.getElementById('sanitizacao').value,
            destino_descarte: document.getElementById('destino_descarte').value,
            documento: document.getElementById('documento').value
        };

        try {
            const resposta = await fetch('../api/descartes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const resultado = await resposta.json();

            if (resposta.ok) {
                exibirMensagem(resultado.mensagem, 'success');
                document.getElementById('formDescarte').reset();
                await carregarEquipamentos();
                carregarDescartes();
            } else {
                exibirMensagem(resultado.mensagem || resultado.erro, 'danger');
            }
        } catch (erro) { exibirMensagem('Falha de conexão com o servidor.', 'danger'); }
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
