<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once '../config/auth.php';

require_once '../config/conexao.php';
require_once '../config/jwt_helper.php';

$MAX_TENTATIVAS_LOGIN = 3;
$TEMPO_BLOQUEIO_LOGIN = 15 * 60;

if (!isset($_SESSION['login_tentativas']) || !is_numeric($_SESSION['login_tentativas'])) {
    $_SESSION['login_tentativas'] = 0;
}
if (!isset($_SESSION['login_bloqueado_ate'])) {
    $_SESSION['login_bloqueado_ate'] = null;
}

if ($_SESSION['login_bloqueado_ate'] !== null
    && (int) $_SESSION['login_bloqueado_ate'] <= time()
) {
    $_SESSION['login_tentativas'] = 0;
    $_SESSION['login_bloqueado_ate'] = null;
}

if (!isset($_SESSION['login_csrf']) || !is_string($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}
$loginCsrf = $_SESSION['login_csrf'];

$bloqueado = $_SESSION['login_bloqueado_ate'] !== null
    && (int) $_SESSION['login_bloqueado_ate'] > time();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfInformado = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';

    if (!hash_equals($loginCsrf, $csrfInformado)) {
        $erro = "Sua sessão expirou ou a requisição não é válida. Atualize a página e tente novamente.";
    } elseif ($bloqueado) {
        $erro = "Muitas tentativas incorretas. Aguarde antes de tentar novamente.";
    } else {
        $saram = trim($_POST['saram'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($saram) || empty($password)) {
            $erro = "Por favor, preencha todos os campos.";
        } else {
            try {
            // ETAPA 1: Autenticação no banco "efetivo"
            $stmt = $pdo_efetivo->prepare("SELECT id, password, saram FROM users WHERE saram = :saram LIMIT 1");
            $stmt->execute([':saram' => $saram]);
            $user_efetivo_data = $stmt->fetch(PDO::FETCH_ASSOC);

            // Nota: Idealmente use password_verify se a senha estiver em hash (ex: bcrypt)
            // Se for texto puro (não recomendado por segurança), use: $password === $user_efetivo_data['password']
            if ($user_efetivo_data && password_verify($password, $user_efetivo_data['password'])) {
                
                $id_usuario = $user_efetivo_data['saram']; // saram retornado da tabela users

                // ETAPA 2: Verificação no banco "equipamento_ti"
                $stmt_ti = $pdo_ti->prepare(
                    "SELECT u.id_usuario, u.nome_guerra, p.permissao
                     FROM Usuario u
                     LEFT JOIN Permissao p ON p.id_permissao = u.id_permissao
                     WHERE u.id_usuario = :id_usuario
                     LIMIT 1"
                );
								
                $stmt_ti->execute([':id_usuario' => $id_usuario]);
                $user_ti_data = $stmt_ti->fetch(PDO::FETCH_ASSOC);

                if ($user_ti_data) {
                    $perfil = normalizar_perfil($user_ti_data['permissao']);

                    if ($perfil === null) {
                        $erro = "O usuário não possui um perfil de acesso válido.";
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['usuario_logado'] = true;
                        $_SESSION['usuario_id'] = $id_usuario;
                        $_SESSION['usuario_saram'] = $saram;
                        $_SESSION['usuario_nome'] = $user_ti_data['nome_guerra'];
                        $_SESSION['usuario_permissao'] = $user_ti_data['permissao'];
                        $_SESSION['usuario_perfil'] = $perfil;
                        $_SESSION['login_tentativas'] = 0;
                        $_SESSION['login_bloqueado_ate'] = null;
                        $_SESSION['login_csrf'] = bin2hex(random_bytes(32));

                        try {
                            registrar_log_sistema(
                                $pdo_ti,
                                $id_usuario,
                                $user_ti_data['nome_guerra'],
                                'login',
                                'autenticacao',
                                'sucesso',
                                200,
                                $id_usuario
                            );
                        } catch (PDOException $erroAuditoria) {
                            error_log('Auditoria: falha ao registrar login: ' . $erroAuditoria->getMessage());
                        }

                        header("Location: ../public/equipamentos.php");
                        exit;
                    }
                } else {
                    $erro = "O usuário não está cadastrado no sistema de Equipamentos de TI.";
                }

            } else {
                $erro = "SARAM ou Senha incorretos.";
            }

            } catch (PDOException $e) {
                error_log('Falha durante a autenticação: ' . $e->getMessage());
                $erro = "Não foi possível concluir o acesso. Tente novamente mais tarde.";
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($erro)) {
    $tentativaInvalida = isset($csrfInformado)
        && hash_equals($loginCsrf, $csrfInformado)
        && !$bloqueado;

    if ($tentativaInvalida) {
        $_SESSION['login_tentativas'] = (int) $_SESSION['login_tentativas'] + 1;

        if ((int) $_SESSION['login_tentativas'] >= $MAX_TENTATIVAS_LOGIN) {
            $_SESSION['login_bloqueado_ate'] = time() + $TEMPO_BLOQUEIO_LOGIN;
            $bloqueado = true;
            $erro = "Muitas tentativas incorretas. Aguarde 15 minutos antes de tentar novamente.";
        }
    }

    try {
        registrar_log_sistema(
            $pdo_ti,
            null,
            null,
            'login',
            'autenticacao',
            'falha',
            401,
            isset($saram) ? substr($saram, 0, 64) : null
        );
    } catch (PDOException $erroAuditoria) {
        error_log('Auditoria: falha ao registrar tentativa de login: ' . $erroAuditoria->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10263f">
    <title>Entrar | Sistema de Ativos</title>
    <style>
        :root {
            color-scheme: light;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #172b43;
            background: #10263f;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 28px 18px;
            background:
                radial-gradient(circle at 15% 15%, rgba(52, 152, 219, .28), transparent 34%),
                radial-gradient(circle at 90% 85%, rgba(46, 204, 113, .16), transparent 30%),
                linear-gradient(135deg, #10263f 0%, #173b5b 55%, #10263f 100%);
        }

        .login-card {
            width: min(100%, 440px);
            padding: 38px;
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 18px;
            background: rgba(255, 255, 255, .98);
            box-shadow: 0 24px 70px rgba(3, 15, 29, .3);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 32px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: #e8f3fb;
            font-size: 25px;
        }

        .brand-name {
            margin: 0;
            color: #21415f;
            font-size: 15px;
            font-weight: 750;
            letter-spacing: .04em;
        }

        .brand-caption {
            margin: 4px 0 0;
            color: #718198;
            font-size: 12px;
        }

        h1 {
            margin: 0;
            color: #142a42;
            font-size: clamp(25px, 5vw, 30px);
            letter-spacing: -.03em;
        }

        .intro {
            margin: 9px 0 25px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.55;
        }

        .login-error {
            margin: 0 0 20px;
            padding: 12px 14px;
            border: 1px solid #f3c7c7;
            border-radius: 9px;
            background: #fff3f2;
            color: #a52a2a;
            font-size: 13px;
            line-height: 1.45;
        }

        .field { margin-bottom: 18px; }

        label {
            display: block;
            margin-bottom: 7px;
            color: #31465f;
            font-size: 13px;
            font-weight: 650;
        }

        input {
            width: 100%;
            min-height: 48px;
            padding: 12px 13px;
            border: 1px solid #d5deea;
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: #162a41;
            font: inherit;
            font-size: 15px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        input::placeholder { color: #9aa8b8; }

        input:focus {
            border-color: #2782bd;
            box-shadow: 0 0 0 3px rgba(39, 130, 189, .15);
        }

        .password-wrap { position: relative; }
        .password-wrap input { padding-right: 72px; }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            padding: 5px;
            border: 0;
            background: transparent;
            color: #276b9a;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .toggle-password:focus-visible {
            outline: 2px solid #2782bd;
            outline-offset: 2px;
            border-radius: 3px;
        }

        .submit-button {
            width: 100%;
            min-height: 49px;
            margin-top: 5px;
            border: 0;
            border-radius: 9px;
            background: #176b9b;
            color: #fff;
            font: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s ease, transform .15s ease;
        }

        .submit-button:hover { background: #12577f; }
        .submit-button:active { transform: translateY(1px); }
        .submit-button:focus-visible { outline: 3px solid #8cc9ec; outline-offset: 3px; }
        .submit-button:disabled {
            background: #8290a2;
            cursor: not-allowed;
        }

        .security-note {
            margin: 22px 0 0;
            color: #8290a2;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-card { padding: 28px 23px; border-radius: 14px; }
            .brand { margin-bottom: 27px; }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="brand">
            <div class="brand-icon" aria-hidden="true">🛡️</div>
            <div>
                <p class="brand-name">SISTEMA DE ATIVOS</p>
                <p class="brand-caption">Gestão de equipamentos de TI</p>
            </div>
        </div>

        <h1>Acesse sua conta</h1>
        <p class="intro">Entre com suas credenciais para continuar.</p>

        <?php if (isset($erro)): ?>
            <div class="login-error" id="login-error" role="alert">
                <?php echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($loginCsrf, ENT_QUOTES, 'UTF-8'); ?>">
            <div class="field">
                <label for="saram">SARAM</label>
                <input
                    type="text"
                    id="saram"
                    name="saram"
                    inputmode="numeric"
                    autocomplete="username"
                    autocapitalize="off"
                    spellcheck="false"
                    aria-describedby="<?php echo isset($erro) ? 'login-error' : ''; ?>"
                    required
                    autofocus>
            </div>

            <div class="field">
                <label for="password">Senha</label>
                <div class="password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required>
                    <button class="toggle-password" type="button" id="togglePassword" aria-controls="password" aria-pressed="false">
                        Mostrar
                    </button>
                </div>
            </div>

            <button class="submit-button" type="submit" <?php echo $bloqueado ? 'disabled' : ''; ?>>
                <?php echo $bloqueado ? 'Acesso temporariamente bloqueado' : 'Entrar'; ?>
            </button>
        </form>

        <p class="security-note">Acesso restrito a usuários autorizados.</p>
    </main>
    <script>
        const senha = document.getElementById('password');
        const alternarSenha = document.getElementById('togglePassword');
        alternarSenha.addEventListener('click', () => {
            const mostrar = senha.type === 'password';
            senha.type = mostrar ? 'text' : 'password';
            alternarSenha.textContent = mostrar ? 'Ocultar' : 'Mostrar';
            alternarSenha.setAttribute('aria-pressed', String(mostrar));
        });
    </script>
</body>
</html>


