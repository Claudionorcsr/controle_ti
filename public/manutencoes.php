<?php require_once '../config/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Manutenções</title>
    <link rel="stylesheet" href="css/menu.css">
    <script src="js/menu.js?v=6" defer></script>
    <script src="js/form-helpers.js" defer></script>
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
                <h2>Registrar Manutenção</h2>
                <div class="subtitle">Abertura e controle de reparos de hardware ativos</div>
            </div>
        </div>
        
        <div id="mensagem" class="alert"></div>

        <form id="formManutencao">
            <div class="form-section-title">Informações Básicas</div>
            <div class="form-grid">
                <div class="form-control">
                    <label for="id_manutencao">Nº Registro Manutenção (ID)</label>
                    <input type="number" id="id_manutencao" required readonly data-proximo-id-api="../api/manutencoes.php" data-proximo-id-campo="id_manutencao">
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
