
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$confirmarSaida = $_SERVER["REQUEST_METHOD"] === "POST";

if ($confirmarSaida) {

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    header("Location: logar.php");
    exit;
}

$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar saída - SIGEP-EPI</title>
    <link rel="stylesheet" href="sair.css">
</head>

<body>

    <main class="container">
        <div class="icone">↪</div>

        <h1>Deseja realmente sair?</h1>

        <p>
            Olá, <?php echo htmlspecialchars($nomeUsuario); ?>.
            Tem certeza de que deseja encerrar sua sessão?
        </p>

        <div class="botoes">
            <a href="dashboard.php" class="botao-voltar">
                Não, voltar
            </a>

            <form method="POST" action="sair.php">
                <button type="submit" class="botao-sair">
                    Sim, sair
                </button>
            </form>
        </div>
    </main>

</body>
</html>
