
<?php

require_once "proteger.php";

if (($_SESSION["tipo"] ?? "") !== "Operador") {
    header("Location: dashboard.php");
    exit;
}

require "connection.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";

$mensagem = "";
$erros = [];
$dadosVerificados = false;
$token = "";

$colunasEsperadas = [
    "produto",
    "descricao",
    "tipo",
    "cor",
    "tamanho",
    "unidade",
    "quantidade",
    "setor",
    "colaborador"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";

    if ($acao === "verificar") {
        unset($_SESSION["importacao_csv"]);

        $conteudoCsv = $_POST["conteudo_csv"] ?? "";
        $nomeArquivo = basename($_POST["nome_arquivo"] ?? "");
        $extensao = strtolower(pathinfo($nomeArquivo, PATHINFO_EXTENSION));

        if ($extensao !== "xlsx") {
            $erros[] = "Formato não aceito. Selecione somente um arquivo Excel (.xlsx).";
        } elseif ($conteudoCsv === "" || $nomeArquivo === "") {
            $erros[] = "Selecione um arquivo Excel válido.";
        } elseif (strlen($conteudoCsv) > 10 * 1024 * 1024) {
            $erros[] = "O conteúdo convertido ultrapassa o limite de 10 MB.";
        } else {
            $handle = fopen("php://temp", "r+");

            if (!$handle) {
                $erros[] = "Não foi possível ler os dados da planilha.";
            } else {
                fwrite($handle, $conteudoCsv);
                rewind($handle);

                $primeiraLinha = fgets($handle);
                rewind($handle);

                $separador = substr_count((string) $primeiraLinha, ";") >= substr_count((string) $primeiraLinha, ",") ? ";" : ",";

                $cabecalho = fgetcsv($handle, 0, $separador, '"', "\\");

                if (!$cabecalho) {
                    $erros[] = "A planilha está vazia.";
                } else {
                    $cabecalho[0] = preg_replace('/^\xEF\xBB\xBF/', '', $cabecalho[0]);
                    $cabecalho = array_map("trim", $cabecalho);

                    if ($cabecalho !== $colunasEsperadas) {
                        $erros[] = "Os campos da planilha estão incorretos ou fora da ordem esperada.";
                        $erros[] = "Cabeçalhos esperados: " . implode(", ", $colunasEsperadas);
                    }
                }

                $linhasValidas = [];
                $numeroLinha = 1;

                if (empty($erros)) {
                    while (($linha = fgetcsv($handle, 0, $separador, '"', "\\")) !== false) {
                        $numeroLinha++;

                        if ($linha === [null] || $linha === []) {
                            continue;
                        }

                        if (count(array_filter($linha, function ($valor) {
                            return trim((string) $valor) !== "";
                        })) === 0) {
                            continue;
                        }

                        if (count($linha) !== count($colunasEsperadas)) {
                            $erros[] = "Linha $numeroLinha: quantidade de colunas incorreta.";
                            continue;
                        }

                        $linha = array_map(function ($valor) {
                            return trim((string) $valor);
                        }, $linha);

                        $registro = array_combine($colunasEsperadas, $linha);

                        $camposObrigatorios = [
                            "produto",
                            "descricao",
                            "tipo",
                            "unidade",
                            "quantidade",
                            "setor",
                            "colaborador"
                        ];

                        foreach ($camposObrigatorios as $campo) {
                            if ($registro[$campo] === "") {
                                $erros[] = "Linha $numeroLinha: o campo '$campo' está vazio.";
                            }
                        }

                        if (
                            $registro["quantidade"] !== "" &&
                            !ctype_digit($registro["quantidade"])
                        ) {
                            $erros[] = "Linha $numeroLinha: a quantidade deve ser um número inteiro igual ou maior que zero.";
                        }

                        if (
                            $registro["quantidade"] !== "" &&
                            ctype_digit($registro["quantidade"]) &&
                            (int) $registro["quantidade"] > 2147483647
                        ) {
                            $erros[] = "Linha $numeroLinha: a quantidade ultrapassa o limite permitido.";
                        }

                        $linhasValidas[] = $registro;
                    }

                    if (empty($linhasValidas) && empty($erros)) {
                        $erros[] = "A planilha não possui registros para importar.";
                    }
                }

                fclose($handle);

                if (empty($erros)) {
                    $token = bin2hex(random_bytes(16));

                    $_SESSION["importacao_csv"] = [
                        "token" => $token,
                        "arquivo" => $nomeArquivo,
                        "linhas" => $linhasValidas
                    ];

                    $dadosVerificados = true;
                    $mensagem = "Verificação concluída! Todos os campos estão preenchidos corretamente.";
                }
            }
        }
    }

    if ($acao === "importar") {
        $tokenRecebido = $_POST["token"] ?? "";
        $importacao = $_SESSION["importacao_csv"] ?? null;

        if (
            !$importacao ||
            !isset($importacao["token"]) ||
            !is_string($tokenRecebido) ||
            !hash_equals($importacao["token"], $tokenRecebido)
        ) {
            $erros[] = "A verificação expirou. Selecione o arquivo novamente.";
            unset($_SESSION["importacao_csv"]);
        } else {
            $idFuncionario = (int) $_SESSION["id_fun"];
            $nomeArquivo = $importacao["arquivo"];
            $linhas = $importacao["linhas"];

            $caminhoCsv = "";
            $csvCriado = false;
            $transacaoIniciada = false;

            try {
                $pastaCsv = __DIR__ . DIRECTORY_SEPARATOR . "csv_exportados";

                if (!is_dir($pastaCsv)) {
                    if (!mkdir($pastaCsv, 0755, true) && !is_dir($pastaCsv)) {
                        throw new Exception("Não foi possível criar a pasta de arquivos CSV.");
                    }
                }

                $nomeCsv = "planilha_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . ".csv";
                $caminhoCsv = $pastaCsv . DIRECTORY_SEPARATOR . $nomeCsv;

                $arquivoCsv = fopen($caminhoCsv, "wb");

                if (!$arquivoCsv) {
                    throw new Exception("Não foi possível criar o arquivo CSV.");
                }

                fwrite($arquivoCsv, "\xEF\xBB\xBF");

                if (!fputcsv($arquivoCsv, $colunasEsperadas, ";", '"', "\\")) {
                    fclose($arquivoCsv);
                    throw new Exception("Não foi possível escrever os cabeçalhos do arquivo CSV.");
                }

                foreach ($linhas as $registro) {
                    $dadosCsv = [];

                    foreach ($colunasEsperadas as $coluna) {
                        $dadosCsv[] = $registro[$coluna] ?? "";
                    }

                    if (!fputcsv($arquivoCsv, $dadosCsv, ";", '"', "\\")) {
                        fclose($arquivoCsv);
                        throw new Exception("Não foi possível converter todos os registros para CSV.");
                    }
                }

                fclose($arquivoCsv);
                $csvCriado = true;

                $conn->begin_transaction();
                $transacaoIniciada = true;

                $sql = "INSERT INTO planilhas
                    (idFuncionario, descricao, tipo, uni_med, colaborador, setor, nome_plan, produto, cor, tamanho, quantidade, entrada)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

                $stmt = $conn->prepare($sql);

                if (!$stmt) {
                    throw new Exception("Erro ao preparar a importação.");
                }

                foreach ($linhas as $registro) {
                    $descricao = $registro["descricao"];
                    $tipo = $registro["tipo"];
                    $unidade = $registro["unidade"];
                    $colaborador = $registro["colaborador"];
                    $setor = $registro["setor"];
                    $produto = $registro["produto"];
                    $cor = $registro["cor"];
                    $tamanho = $registro["tamanho"];
                    $quantidade = (int) $registro["quantidade"];

                    $stmt->bind_param(
                        "isssssssssi",
                        $idFuncionario,
                        $descricao,
                        $tipo,
                        $unidade,
                        $colaborador,
                        $setor,
                        $nomeArquivo,
                        $produto,
                        $cor,
                        $tamanho,
                        $quantidade
                    );

                    if (!$stmt->execute()) {
                        throw new Exception("Erro ao importar um dos registros.");
                    }
                }

                $stmt->close();
                $conn->commit();
                $transacaoIniciada = false;

                unset($_SESSION["importacao_csv"]);

                $_SESSION["ultimo_csv"] = [
                    "arquivo" => $nomeCsv,
                    "url" => "csv_exportados/" . $nomeCsv
                ];

                $mensagem = count($linhas) . " registros foram importados com sucesso! O arquivo CSV também foi criado.";
            } catch (Exception $e) {
                if ($transacaoIniciada) {
                    $conn->rollback();
                }

                if ($csvCriado && $caminhoCsv !== "" && file_exists($caminhoCsv)) {
                    unlink($caminhoCsv);
                }

                $erros[] = "Erro ao concluir a importação: " . $e->getMessage();
            }
        }
    }
}

if (isset($_SESSION["importacao_csv"]) && $_SERVER["REQUEST_METHOD"] !== "POST") {
    unset($_SESSION["importacao_csv"]);
}

$idFuncionarioLogado = (int) $_SESSION["id_fun"];

$stmtPlanilhas = $conn->prepare(
    "SELECT * FROM planilhas WHERE idFuncionario = ? ORDER BY id_plan DESC"
);

$stmtPlanilhas->bind_param("i", $idFuncionarioLogado);
$stmtPlanilhas->execute();

$resultadoPlanilhas = $stmtPlanilhas->get_result();

function escapar($valor) {
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produção - SIGEP-EPI</title>

    <link rel="stylesheet" href="producao.css">

    <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>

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

        .aviso-powerbi {
            margin-top: 22px;
            padding: 18px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-left: 4px solid #2563eb;
            border-radius: 10px;
            color: #1e3a5f;
            line-height: 1.6;
        }

        .aviso-powerbi h3 {
            margin-bottom: 7px;
            font-size: 16px;
        }

        .aviso-powerbi p {
            margin: 0;
            font-size: 14px;
        }

        .download-csv {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            padding: 11px 16px;
            background: #2563eb;
            color: #ffffff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
        }

        .download-csv:hover {
            background: #1d4ed8;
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

            <a href="producao.php" class="ativo">
                <span class="icone-menu">▤</span>
                <span>Produção</span>
            </a>

            <a href="analises.php">
                <span class="icone-menu">▥</span>
                <span>Análises</span>
            </a>

            <a href="planilhas.php">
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

        <header class="cabecalho" style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap;">

            <div>
                <h1>Importação de produção</h1>
                <p>Selecione uma planilha Excel, verifique os dados e importe para o sistema.</p>
            </div>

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

        </header>

        <?php if ($mensagem !== ""): ?>

            <div class="mensagem sucesso">
                <?= escapar($mensagem) ?>
            </div>

        <?php endif; ?>

        <?php if (isset($_SESSION["ultimo_csv"])): ?>

            <div class="painel">

                <h2>Arquivo CSV gerado</h2>

                <p class="descricao">
                    A cópia convertida da planilha importada está pronta para baixar.
                </p>

                <p>
                    Arquivo:
                    <strong><?= escapar($_SESSION["ultimo_csv"]["arquivo"]) ?></strong>
                </p>

                <a
                    href="<?= escapar($_SESSION["ultimo_csv"]["url"]) ?>"
                    class="download-csv"
                    download
                >
                    ↓ Baixar arquivo CSV
                </a>

                <div class="aviso-powerbi">
                    <h3>Utilize também no Power BI</h3>
                    <p>
                        Se preferir, você pode baixar esse arquivo CSV e utilizá-lo no Power BI.
                        Basta importar o arquivo no programa para criar gráficos, indicadores e análises
                        com os dados da planilha.
                    </p>
                </div>

            </div>

        <?php endif; ?>

        <?php if (!empty($erros)): ?>

            <div class="mensagem erro">

                <strong>Não foi possível aprovar a planilha:</strong>

                <ul>

                    <?php foreach (array_slice($erros, 0, 30) as $erro): ?>

                        <li><?= escapar($erro) ?></li>

                    <?php endforeach; ?>

                </ul>

                <?php if (count($erros) > 30): ?>

                    <p>Existem mais <?= count($erros) - 30 ?> erros não exibidos.</p>

                <?php endif; ?>

            </div>

        <?php endif; ?>

        <section class="painel">

            <h2>Selecionar planilha</h2>

            <p class="descricao">
                São aceitos somente arquivos Excel (.xlsx).
                Depois da importação, o sistema cria automaticamente uma cópia convertida para CSV.
            </p>

            <form method="POST" class="formulario" id="formularioImportacao">

                <input type="hidden" name="acao" value="verificar">

                <input type="hidden" name="conteudo_csv" id="conteudoCsv">

                <input type="hidden" name="nome_arquivo" id="nomeArquivo">

                <label for="arquivo">Arquivo da planilha</label>

                <input
                    type="file"
                    id="arquivo"
                    accept=".xlsx"
                    required
                    <?= $dadosVerificados ? "disabled" : "" ?>
                >

                <p class="ajuda" id="ajudaArquivo">
                    Formato aceito: Excel (.xlsx). Tamanho máximo: 10 MB.
                    Arquivos CSV não são aceitos como entrada.
                </p>

                <button type="submit" id="botaoVerificar" <?= $dadosVerificados ? "disabled" : "" ?>>
                    Verificar planilha
                </button>

            </form>

            <div class="aviso-powerbi">
                <h3>Compatibilidade com Power BI</h3>
                <p>
                    Cada planilha Excel importada também gera um arquivo CSV automaticamente.
                    Se preferir, você pode baixar esse arquivo e utilizá-lo no Power BI para criar
                    gráficos, indicadores e relatórios.
                </p>
            </div>

            <div class="campos">

                <h3>Campos obrigatórios e opcionais</h3>

                <p>
                    <strong>Obrigatórios:</strong>
                    produto, descricao, tipo, unidade, quantidade, setor e colaborador.
                </p>

                <p>
                    <strong>Opcionais:</strong>
                    cor e tamanho.
                </p>

                <p>
                    Os cabeçalhos precisam estar escritos exatamente nessa ordem:
                </p>

                <div class="lista-campos">
                    produto, descricao, tipo, cor, tamanho, unidade, quantidade, setor, colaborador
                </div>

            </div>

        </section>

        <?php if ($dadosVerificados && isset($_SESSION["importacao_csv"])): ?>

            <section class="painel aprovado">

                <h2>Planilha aprovada</h2>

                <p>
                    <?= count($_SESSION["importacao_csv"]["linhas"]) ?> registros foram verificados.
                </p>

                <p>
                    Arquivo:
                    <strong><?= escapar($_SESSION["importacao_csv"]["arquivo"]) ?></strong>
                </p>

                <p>
                    Todos os campos obrigatórios foram encontrados e os dados passaram pela verificação.
                </p>

                <form method="POST">

                    <input type="hidden" name="acao" value="importar">

                    <input type="hidden" name="token" value="<?= escapar($token) ?>">

                    <button type="submit" class="botao-importar">
                        Importar planilha
                    </button>

                </form>

            </section>

        <?php endif; ?>

        <section class="painel">

            <h2>Meus registros cadastrados</h2>

            <div class="tabela-container">

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Produto</th>
                            <th>Descrição</th>
                            <th>Tipo</th>
                            <th>Cor</th>
                            <th>Tamanho</th>
                            <th>Unidade</th>
                            <th>Quantidade</th>
                            <th>Setor</th>
                            <th>Colaborador</th>
                            <th>Data de entrada</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($resultadoPlanilhas && $resultadoPlanilhas->num_rows > 0): ?>

                            <?php while ($registro = $resultadoPlanilhas->fetch_assoc()): ?>

                                <tr>

                                    <td><?= escapar($registro["id_plan"]) ?></td>
                                    <td><?= escapar($registro["produto"]) ?></td>
                                    <td><?= escapar($registro["descricao"]) ?></td>
                                    <td><?= escapar($registro["tipo"]) ?></td>
                                    <td><?= escapar($registro["cor"] ?? "") ?></td>
                                    <td><?= escapar($registro["tamanho"] ?? "") ?></td>
                                    <td><?= escapar($registro["uni_med"]) ?></td>
                                    <td><?= escapar($registro["quantidade"]) ?></td>
                                    <td><?= escapar($registro["setor"]) ?></td>
                                    <td><?= escapar($registro["colaborador"]) ?></td>
                                    <td><?= escapar($registro["entrada"]) ?></td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="11" class="vazio">
                                    Nenhum registro encontrado.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

<a href="suporte.php" class="botao-suporte" title="Central de Suporte">
    ?
</a>

<script>
const formularioImportacao = document.getElementById("formularioImportacao");
const campoArquivo = document.getElementById("arquivo");
const campoConteudoCsv = document.getElementById("conteudoCsv");
const campoNomeArquivo = document.getElementById("nomeArquivo");
const botaoVerificar = document.getElementById("botaoVerificar");
const ajudaArquivo = document.getElementById("ajudaArquivo");

formularioImportacao.addEventListener("submit", async function(evento) {
    evento.preventDefault();

    const arquivo = campoArquivo.files[0];

    if (!arquivo) {
        alert("Selecione uma planilha Excel para continuar.");
        return;
    }

    const extensao = arquivo.name.split(".").pop().toLowerCase();

    if (extensao !== "xlsx") {
        alert("Formato não aceito. O sistema permite somente arquivos Excel (.xlsx).");
        campoArquivo.value = "";
        return;
    }

    if (arquivo.size > 10 * 1024 * 1024) {
        alert("O arquivo não pode ultrapassar 10 MB.");
        return;
    }

    botaoVerificar.disabled = true;
    botaoVerificar.textContent = "Processando...";
    ajudaArquivo.textContent = "Lendo e preparando os dados da planilha...";

    try {
        if (typeof XLSX === "undefined") {
            throw new Error("Não foi possível carregar o conversor Excel. Verifique sua conexão com a internet e tente novamente.");
        }

        const dadosArquivo = await arquivo.arrayBuffer();
        const pastaTrabalho = XLSX.read(dadosArquivo, { type: "array" });
        const primeiraAba = pastaTrabalho.SheetNames[0];

        if (!primeiraAba) {
            throw new Error("O arquivo Excel não possui uma aba com dados.");
        }

        const planilha = pastaTrabalho.Sheets[primeiraAba];

        const conteudoCsv = XLSX.utils.sheet_to_csv(planilha, {
            FS: ";",
            RS: "\r\n"
        });

        if (!conteudoCsv.trim()) {
            throw new Error("A planilha está vazia.");
        }

        if (new Blob([conteudoCsv]).size > 10 * 1024 * 1024) {
            throw new Error("O conteúdo da planilha convertida ultrapassa 10 MB.");
        }

        campoConteudoCsv.value = conteudoCsv;
        campoNomeArquivo.value = arquivo.name;

        formularioImportacao.submit();

    } catch (erro) {
        alert(erro.message);

        botaoVerificar.disabled = false;
        botaoVerificar.textContent = "Verificar planilha";

        ajudaArquivo.textContent = "Formato aceito: Excel (.xlsx). Tamanho máximo: 10 MB.";
    }
});
</script>

</body>
</html>
