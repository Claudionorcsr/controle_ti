<?php require_once '../config/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios</title>
    <link rel="stylesheet" href="css/menu.css">
    <script src="js/menu.js?v=6" defer></script>
    <style>
        body { margin: 0; padding: 20px; background: #f4f6f9; color: #333; font-family: Arial, sans-serif; }
        .container { max-width: 1400px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        h1, h2 { color: #2c3e50; }
        .toolbar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin: 10px 0 16px; }
        .toolbar button { padding: 9px 14px; border: 0; border-radius: 4px; background: #2980b9; color: #fff; cursor: pointer; }
        .toolbar button.secondary { background: #64748b; }
        .toolbar input { padding: 8px; border: 1px solid #bdc3c7; border-radius: 4px; }
        .report { margin-top: 28px; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 9px 8px; border: 1px solid #dfe3e8; text-align: left; }
        th { background: #eef2f7; }
        .mensagem { color: #b42318; min-height: 18px; }
        @media print {
            body { background: #fff; padding: 0; }
            .sidebar, .toolbar, .mensagem { display: none !important; }
            .container { max-width: none; box-shadow: none; padding: 0; }
            .report { break-before: page; }
            .report:first-of-type { break-before: auto; }
            table { font-size: 10px; }
        }
    </style>
</head>
<body data-perfil="<?php echo htmlspecialchars($_SESSION['usuario_perfil'], ENT_QUOTES, 'UTF-8'); ?>"
      data-usuario-logado="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <main class="container">
        <h1>Relatórios</h1>
        <p id="mensagem" class="mensagem"></p>

        <section class="report" id="relatorioEquipamentos">
            <h2>Equipamentos</h2>
            <div class="toolbar">
                <button type="button" data-print>Imprimir / PDF</button>
                <button type="button" class="secondary" data-csv="equipamentos">Exportar CSV</button>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>BMP</th><th>Número de Série</th><th>Descrição</th><th>Localização</th></tr></thead>
                    <tbody id="corpoEquipamentos"><tr><td colspan="4">Carregando...</td></tr></tbody>
                </table>
            </div>
        </section>

        <section class="report" id="relatorioDescartes">
            <h2>Descartes</h2>
            <div class="toolbar">
                <label>De <input type="date" id="descarteInicio"></label>
                <label>Até <input type="date" id="descarteFim"></label>
                <button type="button" data-print>Imprimir / PDF</button>
                <button type="button" class="secondary" data-csv="descartes">Exportar CSV</button>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Data</th><th>BMP</th><th>Número de Série</th><th>Tipo</th><th>Sanitização</th><th>Destino</th><th>Documento</th></tr></thead>
                    <tbody id="corpoDescartes"><tr><td colspan="7">Carregando...</td></tr></tbody>
                </table>
            </div>
        </section>

        <section class="report" id="relatorioManutencoes">
            <h2>Manutenções</h2>
            <div class="toolbar">
                <label>De <input type="date" id="manutencaoInicio"></label>
                <label>Até <input type="date" id="manutencaoFim"></label>
                <button type="button" data-print>Imprimir / PDF</button>
                <button type="button" class="secondary" data-csv="manutencoes">Exportar CSV</button>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Nº Registro</th><th>BMP</th><th>Número de Série</th><th>Entrada</th><th>Devolução</th><th>Problema</th><th>Serviço realizado</th><th>Garantia</th></tr></thead>
                    <tbody id="corpoManutencoes"><tr><td colspan="8">Carregando...</td></tr></tbody>
                </table>
            </div>
        </section>

        <?php if (isset($_SESSION['usuario_perfil']) && $_SESSION['usuario_perfil'] === 'administrador'): ?>
        <section class="report" id="relatorioAuditoria">
            <h2>Auditoria</h2>
            <div class="toolbar">
                <label>De <input type="date" id="auditoriaInicio"></label>
                <label>Até <input type="date" id="auditoriaFim"></label>
                <button type="button" data-print>Imprimir / PDF</button>
                <button type="button" class="secondary" data-csv="auditoria">Exportar CSV</button>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Data/Hora</th><th>Usuário</th><th>ID Usuário</th><th>Ação</th><th>Recurso</th><th>Registro</th><th>Resultado</th><th>HTTP</th><th>IP</th></tr></thead>
                    <tbody id="corpoAuditoria"><tr><td colspan="9">Carregando...</td></tr></tbody>
                </table>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <script>
        const perfil = document.body.dataset.perfil;
        const dadosRelatorios = {};

        function formatarData(valor) {
            if (!valor) return '-';
            const data = String(valor).slice(0, 10);
            const partes = data.split('-');
            return partes.length === 3 ? `${partes[2]}/${partes[1]}/${partes[0]}` : valor;
        }

        function formatarDataHora(valor) {
            if (!valor) return '-';
            const data = new Date(String(valor).replace(' ', 'T'));
            return Number.isNaN(data.getTime()) ? valor : data.toLocaleString('pt-BR');
        }

        function linhaVazia(tbody, colunas, texto) {
            tbody.innerHTML = `<tr><td colspan="${colunas}" style="text-align:center;color:#64748b">${texto}</td></tr>`;
        }

        function preencherTabela(tbody, linhas) {
            tbody.replaceChildren();
            linhas.forEach((valores) => {
                const linha = document.createElement('tr');
                valores.forEach((valor) => {
                    const celula = document.createElement('td');
                    celula.textContent = valor === null || valor === undefined || valor === '' ? '-' : String(valor);
                    linha.appendChild(celula);
                });
                tbody.appendChild(linha);
            });
        }

        async function requisicao(url) {
            const resposta = await fetch(url);
            const dados = await resposta.json();
            if (!resposta.ok) throw new Error(dados.erro || dados.mensagem || 'Não foi possível carregar o relatório.');
            return dados;
        }

        function dentroDoPeriodo(valor, inicioId, fimId) {
            const inicio = document.getElementById(inicioId)?.value;
            const fim = document.getElementById(fimId)?.value;
            const data = String(valor || '').slice(0, 10);
            return (!inicio || data >= inicio) && (!fim || data <= fim);
        }

        async function carregarEquipamentos() {
            const dados = await requisicao('../api/equipamentos.php');
            dadosRelatorios.equipamentos = dados.map((item) => ({
                bmp: item.bmp,
                sn: item.sn,
                descricao: item.descricao || '-',
                localizacao: item.localizacao || '-'
            }));
            preencherTabela(document.getElementById('corpoEquipamentos'), dadosRelatorios.equipamentos.map((item) =>
                [item.bmp, item.sn, item.descricao, item.localizacao]
            ));
        }

        async function carregarDescartes() {
            const dados = await requisicao('../api/descartes.php');
            dadosRelatorios.descartes = dados.map((item) => ({
                data: item.data_descarte,
                bmp: item.bmp,
                sn: item.sn,
                tipo: item.tipo_descarte || '-',
                sanitizacao: item.sanitizacao || '-',
                destino: item.destino_descarte || '-',
                documento: item.documento || '-'
            }));
            mostrarDescartes();
        }

        function mostrarDescartes() {
            const filtrados = (dadosRelatorios.descartes || []).filter((item) =>
                dentroDoPeriodo(item.data, 'descarteInicio', 'descarteFim')
            );
            const tbody = document.getElementById('corpoDescartes');
            if (filtrados.length === 0) {
                linhaVazia(tbody, 7, 'Nenhum descarte encontrado.');
                return;
            }
            preencherTabela(tbody, filtrados.map((item) =>
                [formatarData(item.data), item.bmp, item.sn, item.tipo, item.sanitizacao, item.destino, item.documento]
            ));
        }

        async function carregarManutencoes() {
            const dados = await requisicao('../api/manutencoes.php');
            dadosRelatorios.manutencoes = dados.map((item) => ({
                id: item.id_manutencao,
                bmp: item.bmp,
                sn: item.sn,
                entrada: item.data_recebido,
                devolucao: item.data_devolucao,
                problema: item.descricao_problema || '-',
                servico: item.servico_realizado || '-',
                garantia: Number(item.acionado_garantia) === 1 ? 'Sim' : 'Não'
            }));
            mostrarManutencoes();
        }

        function mostrarManutencoes() {
            const filtrados = (dadosRelatorios.manutencoes || []).filter((item) =>
                dentroDoPeriodo(item.entrada, 'manutencaoInicio', 'manutencaoFim')
            );
            const tbody = document.getElementById('corpoManutencoes');
            if (filtrados.length === 0) {
                linhaVazia(tbody, 8, 'Nenhuma manutenção encontrada.');
                return;
            }
            preencherTabela(tbody, filtrados.map((item) =>
                [item.id, item.bmp, item.sn, formatarData(item.entrada), formatarData(item.devolucao), item.problema, item.servico, item.garantia]
            ));
        }

        async function carregarAuditoria() {
            if (perfil !== 'administrador') return;
            const dados = await requisicao('../api/logs.php');
            dadosRelatorios.auditoria = dados.map((item) => ({
                data: item.criado_em,
                usuario: item.nome_guerra || 'Não identificado',
                usuarioId: item.usuario_id || '-',
                acao: item.acao,
                recurso: item.recurso,
                registro: item.registro_id || '-',
                resultado: item.resultado,
                http: item.codigo_http || '-',
                ip: item.ip || '-'
            }));
            mostrarAuditoria();
        }

        function mostrarAuditoria() {
            const filtrados = (dadosRelatorios.auditoria || []).filter((item) =>
                dentroDoPeriodo(item.data, 'auditoriaInicio', 'auditoriaFim')
            );
            const tbody = document.getElementById('corpoAuditoria');
            if (!tbody) return;
            if (filtrados.length === 0) {
                linhaVazia(tbody, 9, 'Nenhuma atividade encontrada.');
                return;
            }
            preencherTabela(tbody, filtrados.map((item) =>
                [formatarDataHora(item.data), item.usuario, item.usuarioId, item.acao, item.recurso, item.registro, item.resultado, item.http, item.ip]
            ));
        }

        function exportarCsv(tipo) {
            let cabecalho = [];
            let linhas = [];

            if (tipo === 'equipamentos') {
                cabecalho = ['BMP', 'Numero de serie', 'Descricao', 'Localizacao'];
                linhas = dadosRelatorios.equipamentos.map((item) => [item.bmp, item.sn, item.descricao, item.localizacao]);
            } else if (tipo === 'descartes') {
                cabecalho = ['Data', 'BMP', 'Numero de serie', 'Tipo', 'Sanitizacao', 'Destino', 'Documento'];
                linhas = (dadosRelatorios.descartes || []).filter((item) =>
                    dentroDoPeriodo(item.data, 'descarteInicio', 'descarteFim')
                ).map((item) => [formatarData(item.data), item.bmp, item.sn, item.tipo, item.sanitizacao, item.destino, item.documento]);
            } else if (tipo === 'manutencoes') {
                cabecalho = ['N Registro', 'BMP', 'Numero de serie', 'Entrada', 'Devolucao', 'Problema', 'Servico realizado', 'Garantia'];
                linhas = (dadosRelatorios.manutencoes || []).filter((item) =>
                    dentroDoPeriodo(item.entrada, 'manutencaoInicio', 'manutencaoFim')
                ).map((item) => [item.id, item.bmp, item.sn, formatarData(item.entrada), formatarData(item.devolucao), item.problema, item.servico, item.garantia]);
            } else if (tipo === 'auditoria') {
                cabecalho = ['Data Hora', 'Usuario', 'ID Usuario', 'Acao', 'Recurso', 'Registro', 'Resultado', 'HTTP', 'IP'];
                linhas = (dadosRelatorios.auditoria || []).filter((item) =>
                    dentroDoPeriodo(item.data, 'auditoriaInicio', 'auditoriaFim')
                ).map((item) => [formatarDataHora(item.data), item.usuario, item.usuarioId, item.acao, item.recurso, item.registro, item.resultado, item.http, item.ip]);
            }

            const csv = [cabecalho, ...linhas].map((linha) =>
                linha.map((campo) => `"${String(campo ?? '').replace(/"/g, '""')}"`).join(';')
            ).join('\r\n');
            const blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `relatorio_${tipo}_${new Date().toISOString().slice(0, 10)}.csv`;
            link.click();
            URL.revokeObjectURL(url);
        }

        document.querySelectorAll('[data-print]').forEach((botao) => {
            botao.addEventListener('click', window.print);
        });
        document.querySelectorAll('[data-csv]').forEach((botao) => {
            botao.addEventListener('click', () => exportarCsv(botao.dataset.csv));
        });
        ['descarteInicio', 'descarteFim'].forEach((id) =>
            document.getElementById(id).addEventListener('change', mostrarDescartes)
        );
        ['manutencaoInicio', 'manutencaoFim'].forEach((id) =>
            document.getElementById(id).addEventListener('change', mostrarManutencoes)
        );
        if (document.getElementById('auditoriaInicio')) {
            ['auditoriaInicio', 'auditoriaFim'].forEach((id) =>
                document.getElementById(id).addEventListener('change', mostrarAuditoria)
            );
        }

        Promise.allSettled([carregarEquipamentos(), carregarDescartes(), carregarManutencoes(), carregarAuditoria()])
            .then((resultados) => {
                const falha = resultados.find((resultado) => resultado.status === 'rejected');
                if (falha) document.getElementById('mensagem').textContent = falha.reason.message || 'Erro ao carregar um relatório.';
            });
    </script>
</body>
</html>
