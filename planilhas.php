
<?php

require_once "proteger.php";

require "connection.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";
$idFuncionario = (int) $_SESSION["id_fun"];
$pesquisa = trim($_GET["pesquisa"] ?? "");

$sql = "SELECT id_plan, nome_plan, produto, descricao, tipo, uni_med,
        colaborador, setor, quantidade, entrada, saida
        FROM planilhas";

if ($tipoAcesso !== "Supervisor") {
    $sql .= " WHERE idFuncionario = ?";
}

if ($pesquisa !== "") {
    if ($tipoAcesso !== "Supervisor") {
        $sql .= " AND (nome_plan LIKE ? OR produto LIKE ? OR descricao LIKE ? OR setor LIKE ?)";
    } else {
        $sql .= " WHERE nome_plan LIKE ? OR produto LIKE ? OR descricao LIKE ? OR setor LIKE ?";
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

$registros = [];

if ($resultado) {
    while ($linha = $resultado->fetch_assoc()) {
        $registros[] = $linha;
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

    <title>Planilhas - SIGEP-EPI</title>

    <link rel="stylesheet" href="planilhas.css">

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

        @media (max-width: 600px) {
            .usuario-logado {
                width: 100%;
                box-sizing: border-box;
            }
        }

        @media (max-width: 650px) {
            .botao-suporte {
                width: 52px;
                height: 52px;
                right: 18px;
                bottom: 18px;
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

                <a href="planilhas.php" class="ativo">
                    <span class="icone-menu">▦</span>
                    <span>Planilhas</span>
                </a>

                <a href="relatorios.php">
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
                    <span class="subtitulo">GERENCIAMENTO DE DADOS</span>
                    <h2>Planilhas</h2>
                    <p>Consulte e pesquise os registros armazenados no sistema.</p>
                </div>

                <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">

                    <?php if ($tipoAcesso !== "Supervisor"): ?>

                        <a href="producao.php" class="botao-novo">
                            <span class="mais">+</span>
                            Novo registro
                        </a>

                    <?php endif; ?>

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

            <section class="indicadores">

                <article class="indicador">
                    <div class="indicador-icone">▦</div>

                    <div>
                        <span>Registros encontrados</span>
                        <strong><?= count($registros) ?></strong>
                    </div>
                </article>

                <article class="indicador">
                    <div class="indicador-icone azul">⌕</div>

                    <div>
                        <span>Pesquisa atual</span>

                        <strong class="texto-pesquisa">
                            <?= $pesquisa !== "" ? "Filtrada" : "Todos os registros" ?>
                        </strong>
                    </div>
                </article>

            </section>

            <section class="painel">

                <div class="painel-topo">

                    <div>
                        <h3>Planilhas cadastradas</h3>

                        <p>
                            <?php if ($tipoAcesso === "Supervisor"): ?>
                                Visualize as planilhas cadastradas por todos os funcionários.
                            <?php else: ?>
                                Visualize as planilhas cadastradas por você.
                            <?php endif; ?>
                        </p>
                    </div>

                    <span class="contador">
                        <?= count($registros) ?>
                        <?= count($registros) === 1 ? "registro" : "registros" ?>
                    </span>

                </div>

                <form method="GET" action="planilhas.php" class="pesquisa">

                    <div class="campo-pesquisa">

                        <span class="icone-pesquisa">⌕</span>

                        <input
                            type="search"
                            name="pesquisa"
                            placeholder="Pesquisar nome, produto, descrição ou setor..."
                            value="<?= escapar($pesquisa) ?>"
                        >

                    </div>

                    <button type="submit">Pesquisar</button>

                    <?php if ($pesquisa !== ""): ?>

                        <a href="planilhas.php" class="limpar">Limpar</a>

                    <?php endif; ?>

                </form>

                <div class="tabela-container">

                    <table>

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Nome da planilha</th>
                                <th>Produto</th>
                                <th>Tipo</th>
                                <th>Quantidade</th>
                                <th>Unidade</th>
                                <th>Setor</th>
                                <th>Entrada</th>
                                <th>Saída</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (count($registros) > 0): ?>

                                <?php foreach ($registros as $linha): ?>

                                    <tr>

                                        <td>
                                            <span class="id-registro">
                                                #<?= (int) $linha["id_plan"] ?>
                                            </span>
                                        </td>

                                        <td class="nome-planilha">
                                            <?= escapar($linha["nome_plan"]) ?>
                                        </td>

                                        <td>
                                            <?= escapar($linha["produto"]) ?>
                                        </td>

                                        <td>

                                            <?php if (!empty($linha["tipo"])): ?>

                                                <span class="etiqueta">
                                                    <?= escapar($linha["tipo"]) ?>
                                                </span>

                                            <?php else: ?>

                                                <span class="sem-dado">—</span>

                                            <?php endif; ?>

                                        </td>

                                        <td class="quantidade">
                                            <?= escapar($linha["quantidade"]) ?>
                                        </td>

                                        <td>
                                            <?= escapar($linha["uni_med"]) ?>
                                        </td>

                                        <td>
                                            <?= escapar($linha["setor"]) ?>
                                        </td>

                                        <td>
                                            <?= escapar($linha["entrada"]) ?>
                                        </td>

                                        <td>
                                            <?= escapar($linha["saida"]) ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="9" class="vazio">

                                        <div class="vazio-icone">▦</div>

                                        <strong>Nenhum registro encontrado</strong>

                                        <p>
                                            <?php if ($pesquisa !== ""): ?>
                                                Tente pesquisar usando outro termo.
                                            <?php else: ?>
                                                Os registros cadastrados aparecerão aqui.
                                            <?php endif; ?>
                                        </p>

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <div class="rodape-tabela">

                    <span>
                        Exibindo <?= count($registros) ?>
                        <?= count($registros) === 1 ? "registro" : "registros" ?>
                    </span>

                    <span>SIGEP-EPI · Gestão de dados</span>

                </div>

            </section>

        </main>

    </div>

    <a href="suporte.php" class="botao-suporte" title="Central de Suporte">
        ?
    </a>

</body>

</html>
