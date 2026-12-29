document.addEventListener("DOMContentLoaded", () => {
    // 1. Cria a estrutura do menu
    const sidebar = document.createElement("div");
    sidebar.className = "sidebar";
	
    const nomeUsuario = document.body.dataset.usuarioLogado;
    const perfilUsuario = document.body.dataset.perfil;
    const paginaAtual = window.location.pathname.split("/").pop();
    const permiteCadastroTecnico = perfilUsuario === "tecnico"
        && ["manutencoes.php", "descartes.php"].includes(paginaAtual);

    if (perfilUsuario !== "administrador" && !permiteCadastroTecnico) {
        document.body.classList.add("somente-leitura");
    }

    sidebar.innerHTML = `
        <div class="sidebar-header">
            🛡️ SISTEMA DE ATIVOS
        </div>
        <ul class="sidebar-menu">
          	<li><a href="equipamentos.php" id="nav-equipamentos">📦 Equipamentos</a></li>
			<li><a href="manutencoes.php" id="nav-manutencoes">🔧 Manutenções</a></li>
			<li><a href="historicos.php" id="nav-historicos">🕒 Histórico / Logs</a></li>
			<li><a href="descartes.php" id="nav-descartes">🗑️ Descartes / Baixas</a></li>
            <li><a href="relatorios.php" id="nav-relatorios">🖨️ Relatórios</a></li>
            <li><a href="categorias.php" id="nav-categorias">🏷️ Categorias</a></li>
            <li><a href="fornecedores.php" id="nav-fornecedores">🏢 Fornecedores</a></li>
			<li><a href="permissoes.php" id="nav-permissoes">🔑 Permissões</a></li>
            <li><a href="usuarios.php" id="nav-usuarios">👥 Usuários</a></li>
            <li><a href="subdepartamentos.php" id="nav-subdepartamentos">🌿 SubDepartamentos</a></li>
            <li><a href="departamentos.php" id="nav-departamentos">🏢 Departamentos</a></li>
            <li><a href="oms.php" id="nav-oms">🏰 Organizações (OM)</a></li>
            <li><a href="regionais.php" id="nav-regionais">🗺️ Regionais</a></li>
            <li id="nav-logs-item" hidden><a href="logs.php" id="nav-logs">📋 Auditoria do Sistema</a></li>
			<li><a href="../api/logout.php" id="nav-logout"> 🗺️ Sair </a></li>
			<li></li>
			<li></li>
			<li><p>Olá, <strong id="nomeUsuario"></strong>!</p></li>

        </ul>
    `;

    // 2. Insere o menu como primeiro elemento dentro do <body> de qualquer página
    document.body.insertBefore(sidebar, document.body.firstChild);

    const itemAuditoria = sidebar.querySelector("#nav-logs-item");
    itemAuditoria.hidden = perfilUsuario !== "administrador";

    const elementoDestino = sidebar.querySelector("#nomeUsuario");
    if (elementoDestino) {
        elementoDestino.textContent = nomeUsuario || "Carregando...";

        if (!nomeUsuario) {
            fetch("../api/usuarios.php?atual=1")
                .then(async (resposta) => {
                    const dados = await resposta.json();
                    if (!resposta.ok || !dados.nome_guerra) {
                        throw new Error(dados.erro || "Não foi possível carregar o nome do usuário.");
                    }
                    return dados.nome_guerra;
                })
                .then((nomeGuerra) => {
                    elementoDestino.textContent = nomeGuerra;
                })
                .catch((erro) => {
                    elementoDestino.textContent = "Usuário";
                    console.error("Falha ao carregar o nome do usuário:", erro);
                });
        }
    }

    const linkSair = sidebar.querySelector("#nav-logout");
    linkSair.addEventListener("click", (evento) => {
        evento.preventDefault();
        fetch("../api/logs.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ evento: "logout" }),
                keepalive: true
        })
                .then((resposta) => {
                    if (!resposta.ok) {
                        throw new Error("Não foi possível registrar o logout.");
                    }
                })
                .catch((erro) => {
                    console.error("Falha ao registrar o logout:", erro);
                })
                .finally(() => {
                    window.location.href = linkSair.href;
                });
    });

    // 3. Identifica a página atual pela URL e marca o link como ativo
    if (paginaAtual) {
        const idMenu = "nav-" + paginaAtual.replace(".php", "");
        const linkAtivo = document.getElementById(idMenu);
        if (linkAtivo) {
            linkAtivo.classList.add("active");
        }
    }
});
