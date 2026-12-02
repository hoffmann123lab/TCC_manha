
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!empty($_SESSION["id_fun"])) {
    header("Location: dashboard.php");
    exit;
}

$erro = "";
$mensagem = "";

if (isset($_GET["cadastro"]) && $_GET["cadastro"] === "sucesso") {
    $mensagem = "Cadastro realizado com sucesso!";
}

if (isset($_GET["erro"])) {
    $erro = $_GET["erro"];
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SIGEP-EPI</title>

    <link rel="stylesheet" href="logar.css?v=8">

    <style>
        .senha-container {
            position: relative;
        }

        .senha-container input {
            padding-right: 48px;
        }

        .botao-visualizar {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: none;
            background: transparent;
            color: #4263d5;
            cursor: pointer;
            padding: 3px;
            z-index: 2;
        }

        .botao-visualizar:hover {
            color: #172b68;
        }

        .botao-visualizar svg {
            display: block;
            width: 21px;
            height: 21px;
            stroke: currentColor;
        }

        .botao-visualizar:focus-visible {
            outline: 2px solid #7890ed;
            outline-offset: 2px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="painel-esquerdo">

            <div class="logo">

                <div class="icone-logo">
                    ⚙
                </div>

                <h1>SIGEP-EPI</h1>

                <p>
                    Sistema Inteligente de Gestão e Análise de EPI's
                </p>

                <span class="selo">
                    Sistema de Gestão de Produção
                </span>

            </div>

        </div>

        <div class="painel-direito">

            <div class="formulario">

                <span class="subtitulo">
                    ACESSO AO SISTEMA
                </span>

                <h2>Bem-vindo!</h2>

                <p class="descricao">
                    Entre com seus dados para acessar sua conta.
                </p>

                <?php if ($mensagem !== ""): ?>
                    <div class="mensagem-sucesso">
                        <?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?>
                    </div>
                <?php endif; ?>

                <?php if ($erro !== ""): ?>
                    <div class="mensagem-erro">
                        <?= htmlspecialchars($erro, ENT_QUOTES, "UTF-8") ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">

                    <div class="campo">

                        <label for="email">E-mail</label>

                        <div class="input-container">

                            <span class="campo-icone">✉</span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Digite seu e-mail"
                                autocomplete="username"
                                required
                            >

                        </div>

                    </div>

                    <div class="campo">

                        <label for="senha">Senha</label>

                        <div class="input-container senha-container">

                            <span class="campo-icone">♢</span>

                            <input
                                type="password"
                                id="senha"
                                name="senha"
                                placeholder="Digite sua senha"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="botao-visualizar"
                                id="visualizarSenha"
                                aria-label="Mostrar senha"
                                aria-pressed="false"
                                title="Mostrar senha"
                            >

                                <svg
                                    id="iconeSenha"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                </svg>

                            </button>

                        </div>

                    </div>

                    <button type="submit" class="botao-entrar">
                        Entrar no sistema
                        <span>→</span>
                    </button>

                </form>

                <div class="link-cadastro">

                    <p>
                        Não possui uma conta?
                        <a href="cadastro.php">Cadastre-se</a>
                    </p>

                </div>

                <a href="index.php" class="botao-voltar">
                    ← Voltar para a página inicial
                </a>

                <div class="rodape">
                    SIGEP-EPI © <?= date("Y") ?> - Sistema de Gestão
                </div>

            </div>

        </div>

    </div>

    <script>
        const campoSenha = document.getElementById("senha");
        const botaoVisualizar = document.getElementById("visualizarSenha");
        const iconeSenha = document.getElementById("iconeSenha");

        botaoVisualizar.addEventListener("click", function() {

            const senhaVisivel = campoSenha.type === "text";

            campoSenha.type = senhaVisivel ? "password" : "text";

            botaoVisualizar.setAttribute(
                "aria-pressed",
                String(!senhaVisivel)
            );

            botaoVisualizar.setAttribute(
                "aria-label",
                senhaVisivel ? "Mostrar senha" : "Ocultar senha"
            );

            botaoVisualizar.title = senhaVisivel
                ? "Mostrar senha"
                : "Ocultar senha";

            if (senhaVisivel) {

                iconeSenha.innerHTML = `
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                `;

            } else {

                iconeSenha.innerHTML = `
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 0 1 7.5-2"/>
                `;

            }

        });
    </script>

</body>

</html>
