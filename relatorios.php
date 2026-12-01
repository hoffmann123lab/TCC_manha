
<?php

require_once "proteger.php";

require "connection.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";
$idFuncionario = (int) $_SESSION["id_fun"];
$pesquisa = trim($_GET["pesquisa"] ?? "");

$sql = "SELECT id_plan, nome_plan, produto, descricao, tipo,
        uni_med, colaborador, setor, quantidade, entrada, saida
        FROM planilhas";

if ($tipoAcesso !== "Supervisor") {
    $sql .= " WHERE idFuncionario = ?";
}

if ($pesquisa !== "") {
    if ($tipoAcesso !== "Supervisor") {
        $sql .= " AND (produto LIKE ? OR descricao LIKE ? OR setor LIKE ? OR colaborador LIKE ?)";
    } else {
        $sql .= " WHERE produto LIKE ? OR descricao LIKE ? OR setor LIKE ? OR colaborador LIKE ?";
    }
}

$sql .= " ORDER BY id_plan DESC";

$stmt = $conn->prepare($sql);

if ($tipoAcesso !== "Supervisor" && $pesquisa !== "") {
    $termo = "%" . $pesquisa . "%";

    $stmt->bind_param(
        "issss",
        $idFuncionario,
        $termo,
        $termo,
        $termo,
        $termo
    );

} elseif ($tipoAcesso !== "Supervisor") {

    $stmt->bind_param("i", $idFuncionario);

} elseif ($pesquisa !== "") {

    $termo = "%" . $pesquisa . "%";

    $stmt->bind_param(
        "ssss",
        $termo,
        $termo,
        $termo,
        $termo
    );

}

$stmt->execute();
$resultado = $stmt->get_result();

$totalRegistros = 0;
$totalQuantidade = 0;
$registros = [];

if ($resultado) {
    while ($linha = $resultado->fetch_assoc()) {
        $registros[] = $linha;
        $totalRegistros++;
        $totalQuantidade += (int) ($linha["quantidade"] ?? 0);
    }
}

$stmt->close();

$conn->close();

function escapar($valor) {
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Relatórios - SIGEP-EPI</title>

    <link rel="stylesheet" href="relatorios.css">

    <style>
        .usuario-logado {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 16px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            flex-shrink: 0;
        }

        .usuario-icone {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 50%;
            font-size: 21px;
        }

        .usuario-informacoes {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .usuario-nome {
            color: #1e293b;
            font-size: 14px;
            font-weight: 700;
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .usuario-tipo {
            color: #64748b;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .usuario-logado {
                width: 100%;
                box-sizing: border-box;
            }
        }

        .botao-suporte {
            position: fixed;
            right: 25px;
            bottom: 25px;
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2563eb;
            color: #ffffff;
            border-radius: 50%;
            font-size: 28px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            z-index: 1000;
            transition: 0.2s;
        }

        .botao-suporte:hover {
            background: #1e3a8a;
            transform: translateY(-3px);
        }

        @media (max-width: 650px) {
            .botao-suporte {
                width: 52px;
                height: 52px;
                right: 18px;
                bottom: 18px;
            }
        }

        @media print {
            .usuario-logado,
            .botao-suporte {
                display: none;
            }
        }
    </style>

</head>

<body>

    <div class="dashboard">

        <aside class="menu">

            <div class="logo">

                <div class="icone-logo">⚙</div>

                <div class="logo-texto">
                    <h1>SIGEP-EPI</h1>
                    <span>Sistema de Gestão</span>
                </div>

            </div>

            <nav>

                <a href="dashboard.php">
                    <span class="icone-menu">⌂</span>
                    <span>Início</span>
                </a>

                <?php if ($tipoAcesso !== "Supervisor"): ?>

                    <a href="producao.php">
                        <span class="icone-menu">▤</span>
                        <span>Produção</span>
                    </a>

                <?php endif; ?>

                <a href="analises.php">
                    <span class="icone-menu">▥</span>
                    <span>Análises</span>
                </a>

                <a href="planilhas.php">
                    <span class="icone-menu">▦</span>
                    <span>Planilhas</span>
                </a>

                <a href="relatorios.php" class="ativo">
                    <span class="icone-menu">▧</span>
                    <span>Relatórios</span>
                </a>

                <a href="estoque.php">
                    <span class="icone-menu">▣</span>
                    <span>Estoque</span>
                </a>

                <?php if ($tipoAcesso === "Supervisor"): ?>

                    <a href="usuarios.php">
                        <span class="icone-menu">♙</span>
                        <span>Funcionários</span>
                    </a>

                <?php endif; ?>

                <a href="perfil.php">
                    <span class="icone-menu">⚙</span>
                    <span>Meu perfil</span>
                </a>

            </nav>

            <a href="sair.php" class="sair">
                <span class="icone-menu">↪</span>
                <span>Sair</span>
            </a>

        </aside>

        <main class="conteudo">

            <header class="topo" style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap;">

                <div>

                    <span class="subtitulo">CONSULTA E EXPORTAÇÃO</span>

                    <h2>Relatórios</h2>

                    <p>Consulte os registros e gere apresentações individuais dos produtos.</p>

                </div>

                <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">

                    <button
                        type="button"
                        class="botao-imprimir"
                        onclick="window.print()"
                    >
                        Imprimir relatório
                    </button>

                    <div class="usuario-logado">

                        <div class="usuario-icone">♙</div>

                        <div class="usuario-informacoes">

                            <span class="usuario-nome">
                                <?= escapar($nomeUsuario) ?>
                            </span>

                            <span class="usuario-tipo">
                                <?= escapar($tipoAcesso) ?>
                            </span>

                        </div>

                    </div>

                </div>

            </header>

            <section class="resumo">

                <article class="card">

                    <span>Total de registros</span>

                    <strong><?= $totalRegistros ?></strong>

                </article>

                <article class="card">

                    <span>Quantidade somada</span>

                    <strong><?= $totalQuantidade ?></strong>

                </article>

            </section>

            <section class="painel">

                <div class="titulo-painel">

                    <h3>Relatório de registros</h3>

                    <p>

                        <?php if ($tipoAcesso === "Supervisor"): ?>

                            Consulte os registros de todos os funcionários.

                        <?php else: ?>

                            Consulte os seus próprios registros.

                        <?php endif; ?>

                    </p>

                </div>

                <form method="GET" action="relatorios.php" class="pesquisa">

                    <input
                        type="search"
                        name="pesquisa"
                        placeholder="Pesquisar produto, setor ou colaborador..."
                        value="<?= escapar($pesquisa) ?>"
                    >

                    <button type="submit">Pesquisar</button>

                    <?php if ($pesquisa !== ""): ?>

                        <a href="relatorios.php">Limpar</a>

                    <?php endif; ?>

                </form>

                <div class="tabela-container">

                    <table>

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Planilha</th>
                                <th>Produto</th>
                                <th>Descrição</th>
                                <th>Tipo</th>
                                <th>Quantidade</th>
                                <th>Unidade</th>
                                <th>Colaborador</th>
                                <th>Setor</th>
                                <th>Entrada</th>
                                <th>Saída</th>
                                <th>Apresentação</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (count($registros) > 0): ?>

                                <?php foreach ($registros as $linha): ?>

                                    <tr>

                                        <td><?= (int) $linha["id_plan"] ?></td>

                                        <td><?= escapar($linha["nome_plan"]) ?></td>

                                        <td><?= escapar($linha["produto"]) ?></td>

                                        <td><?= escapar($linha["descricao"]) ?></td>

                                        <td><?= escapar($linha["tipo"]) ?></td>

                                        <td><?= (int) ($linha["quantidade"] ?? 0) ?></td>

                                        <td><?= escapar($linha["uni_med"]) ?></td>

                                        <td><?= escapar($linha["colaborador"]) ?></td>

                                        <td><?= escapar($linha["setor"]) ?></td>

                                        <td><?= escapar($linha["entrada"]) ?></td>

                                        <td><?= escapar($linha["saida"]) ?></td>

                                        <td>

                                            <a
                                                href="apresentacao.php?id=<?= (int) $linha["id_plan"] ?>"
                                                class="botao-apresentacao"
                                            >
                                                Ver apresentação
                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="12" class="vazio">
                                        Nenhum registro encontrado.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <p class="rodape-relatorio">
                    Relatório gerado pelo SIGEP-EPI.
                </p>

            </section>

        </main>

    </div>

    <a href="suporte.php" class="botao-suporte" title="Central de Suporte">
        ?
    </a>

</body>

</html>
