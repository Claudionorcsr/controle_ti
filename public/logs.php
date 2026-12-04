<?php
require_once '../config/auth.php';
exigir_perfil(['administrador']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auditoria do Sistema</title>
    <link rel="stylesheet" href="css/menu.css">
    <script src="js/menu.js?v=6" defer></script>
    <style>
        body { margin: 0; padding: 20px; background: #f4f6f9; color: #333; font-family: Arial, sans-serif; }
        .container { max-width: 1400px; margin: 0 auto; padding: 24px; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        h1 { margin-top: 0; color: #2c3e50; }
        .toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        button { padding: 9px 14px; border: 0; border-radius: 4px; background: #2980b9; color: #fff; cursor: pointer; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 10px 8px; border-bottom: 1px solid #e5e7eb; text-align: left; white-space: nowrap; }
        th { background: #f1f5f9; }
        #mensagem { margin: 12px 0; color: #b42318; }
    </style>
</head>
<body
    data-perfil="<?php echo htmlspecialchars($_SESSION['usuario_perfil'], ENT_QUOTES, 'UTF-8'); ?>"
    data-usuario-logado="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <main class="container">
        <h1>Auditoria do Sistema</h1>
        <div class="toolbar">
            <span>Atividades recentes (até 500 registros)</span>
            <button type="button" id="atualizarLogs">Atualizar</button>
        </div>
        <p id="mensagem" role="status"></p>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Usuário</th>
                        <th>ID</th>
                        <th>Ação</th>
                        <th>Recurso</th>
                        <th>Registro</th>
                        <th>Resultado</th>
                        <th>HTTP</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody id="corpoLogs">
                    <tr><td colspan="9">Carregando logs...</td></tr>
                </tbody>
            </table>
        </div>
    </main>
    <script>
        const corpoLogs = document.getElementById('corpoLogs');
        const mensagem = document.getElementById('mensagem');

        async function carregarLogs() {
            mensagem.textContent = '';
            corpoLogs.innerHTML = '<tr><td colspan="9">Carregando logs...</td></tr>';

            try {
                const resposta = await fetch('../api/logs.php');
                const logs = await resposta.json();
                if (!resposta.ok || !Array.isArray(logs)) {
                    throw new Error(logs.erro || 'Não foi possível carregar os logs.');
                }

                corpoLogs.replaceChildren();
                if (logs.length === 0) {
                    corpoLogs.innerHTML = '<tr><td colspan="9">Nenhuma atividade registrada.</td></tr>';
                    return;
                }

                logs.forEach((log) => {
                    const linha = document.createElement('tr');
                    const acao = {
                        cadastro: 'insercao',
                        edicao: 'atualizacao'
                    }[log.acao] || log.acao;
                    const valores = [
                        new Date(log.criado_em.replace(' ', 'T')).toLocaleString('pt-BR'),
                        log.nome_guerra || 'Não identificado',
                        log.usuario_id || '-',
                        acao,
                        log.recurso,
                        log.registro_id || '-',
                        log.resultado,
                        log.codigo_http || '-',
                        log.ip || '-'
                    ];
                    valores.forEach((valor) => {
                        const celula = document.createElement('td');
                        celula.textContent = valor;
                        linha.appendChild(celula);
                    });
                    corpoLogs.appendChild(linha);
                });
            } catch (erro) {
                corpoLogs.replaceChildren();
                mensagem.textContent = erro.message || 'Erro ao carregar os logs.';
            }
        }

        document.getElementById('atualizarLogs').addEventListener('click', carregarLogs);
        carregarLogs();
    </script>
</body>
</html>
