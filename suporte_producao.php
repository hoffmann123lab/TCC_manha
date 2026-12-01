
<?php

require_once "proteger.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";

if ($tipoAcesso === "Supervisor") {
    header("Location: suporte.php");
    exit;
}

$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";

$duvidas = [
    [
        "pergunta" => "Por que o arquivo não é aceito?",
        "causas" => [
            "O arquivo está em um formato diferente dos aceitos pelo sistema.",
            "O arquivo está danificado ou não foi salvo corretamente.",
            "A extensão do arquivo não corresponde ao seu formato real."
        ],
        "solucao" => [
            "Confira se o arquivo está no formato CSV ou XLSX.",
            "Abra o arquivo no Excel ou em outro editor de planilhas e salve novamente.",
            "Tente importar o arquivo novamente."
        ]
    ],
    [
        "pergunta" => "Por que aparece um erro de colunas incorretas?",
        "causas" => [
            "Um ou mais cabeçalhos obrigatórios estão ausentes.",
            "Os nomes das colunas foram escritos de maneira diferente do esperado.",
            "Existem espaços ou caracteres extras nos cabeçalhos."
        ],
        "solucao" => [
            "Confira os nove cabeçalhos obrigatórios apresentados nesta página.",
            "Utilize os nomes exatamente como estão indicados, por exemplo: produto, descricao e quantidade.",
            "Remova espaços extras e tente realizar a importação novamente."
        ]
    ],
    [
        "pergunta" => "Por que os dados não aparecem depois da importação?",
        "causas" => [
            "A importação não foi concluída.",
            "Existem erros nas informações das linhas da planilha.",
            "O sistema não conseguiu gravar os registros no banco de dados."
        ],
        "solucao" => [
            "Confira se o sistema apresentou uma mensagem de sucesso.",
            "Verifique se as linhas possuem informações válidas.",
            "Acesse Planilhas e procure pelos registros importados.",
            "Se o problema continuar, entre em contato com o administrador."
        ]
    ],
    [
        "pergunta" => "Por que a quantidade aparece incorreta?",
        "causas" => [
            "A coluna quantidade contém valores inválidos.",
            "Existem células vazias ou valores escritos como texto.",
            "A planilha contém números em um formato incompatível."
        ],
        "solucao" => [
            "Confira se as quantidades estão preenchidas com valores numéricos.",
            "Remova caracteres desnecessários das células.",
            "Corrija os valores na planilha original e faça uma nova importação, evitando duplicar registros."
        ]
    ],
    [
        "pergunta" => "Por que alguns produtos não aparecem no estoque?",
        "causas" => [
            "O registro não foi importado corretamente.",
            "O produto está com o nome diferente do esperado.",
            "Os dados estão associados a outro setor ou unidade de medida."
        ],
        "solucao" => [
            "Consulte primeiro a página Planilhas para confirmar se o registro foi importado.",
            "Confira o nome do produto, o setor e a unidade de medida.",
            "Verifique os filtros utilizados na página Estoque."
        ]
    ],
    [
        "pergunta" => "Por que o arquivo XLSX apresenta erro?",
        "causas" => [
            "O arquivo pode estar danificado.",
            "A planilha pode conter células mescladas ou uma estrutura incompatível.",
            "O arquivo pode não estar no formato XLSX verdadeiro."
        ],
        "solucao" => [
            "Abra o arquivo no Excel e salve novamente no formato Pasta de Trabalho do Excel (.xlsx).",
            "Confira se os cabeçalhos estão na primeira linha da planilha.",
            "Verifique se os dados estão organizados em uma tabela simples."
        ]
    ],
    [
        "pergunta" => "Por que a importação demora ou não termina?",
        "causas" => [
            "O arquivo contém muitos registros.",
            "O servidor está processando uma grande quantidade de informações.",
            "Ocorreu uma falha na comunicação com o banco de dados."
        ],
        "solucao" => [
            "Aguarde a conclusão do processamento antes de enviar outro arquivo.",
            "Se possível, organize os dados em arquivos menores.",
            "Se a página continuar travada, informe o administrador para verificar os registros e os erros do servidor."
        ]
    ],
    [
        "pergunta" => "Como evitar importar os mesmos dados duas vezes?",
        "causas" => [
            "O mesmo arquivo foi enviado mais de uma vez.",
            "A página foi atualizada ou o botão de importação foi acionado novamente."
        ],
        "solucao" => [
            "Antes de importar, consulte a página Planilhas para verificar se os registros já existem.",
            "Evite clicar repetidamente no botão de importação.",
            "Se os registros já foram duplicados, solicite ao administrador a verificação dos dados."
        ]
    ]
];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajuda - Produção | SIGEP-EPI</title>

    <link rel="stylesheet" href="suporte.css?v=5">

</head>

<body>

    <div class="dashboard">

        <aside class="menu">

            <div class="logo">

                <div class="icone-logo">⚙</div>

                <div>
                    <h1>SIGEP-EPI</h1>
                    <span>Sistema de Gestão</span>
                </div>

            </div>

            <nav>

                <a href="dashboard.php">
                    <span class="icone-menu">⌂</span>
                    <span>Início</span>
                </a>

                <a href="producao.php">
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
                    <span class="icone-menu">♙</span>
                    <span>Meu perfil</span>
                </a>

            </nav>

            <a href="sair.php" class="sair">
                <span class="icone-menu">↪</span>
                <span>Sair</span>
            </a>

        </aside>

        <main class="conteudo">

            <header class="topo">

                <div>
                    <span class="subtitulo">CENTRAL DE AJUDA</span>
                    <h2>Ajuda - Produção</h2>
                    <p>Orientações para importar planilhas corretamente.</p>
                </div>

                <div class="usuario-logado">

                    <div class="usuario-icone">
                        <?= htmlspecialchars(strtoupper(substr($nomeUsuario, 0, 1)), ENT_QUOTES, "UTF-8") ?>
                    </div>

                    <div class="usuario-informacoes">

                        <strong class="usuario-nome">
                            <?= htmlspecialchars($nomeUsuario, ENT_QUOTES, "UTF-8") ?>
                        </strong>

                        <span class="usuario-tipo">
                            <?= htmlspecialchars($tipoAcesso, ENT_QUOTES, "UTF-8") ?>
                        </span>

                    </div>

                </div>

            </header>

            <section class="boas-vindas">

                <div class="boas-vindas-icone">▤</div>

                <div>
                    <h2>Como utilizar a Produção?</h2>

                    <p>
                        Nesta seção você encontra orientações para importar
                        planilhas de produção e cadastrar os dados no sistema
                        SIGEP-EPI.
                    </p>
                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">1. Para que serve a página Produção?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            A página Produção permite importar arquivos com
                            informações sobre os equipamentos de proteção
                            individual (EPIs).
                        </p>

                        <p>
                            Depois da importação, os registros são armazenados
                            no banco de dados e podem ser consultados nas
                            páginas Planilhas, Análises, Relatórios e Estoque.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">2. Como importar uma planilha?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">1</div>

                        <div class="card-informacoes">
                            <h3>Acesse Produção</h3>

                            <p>
                                Entre na opção Produção pelo menu lateral
                                do sistema.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">2</div>

                        <div class="card-informacoes">
                            <h3>Selecione o arquivo</h3>

                            <p>
                                Escolha a planilha que contém os dados
                                dos equipamentos.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">3</div>

                        <div class="card-informacoes">
                            <h3>Confira os dados</h3>

                            <p>
                                Verifique se os cabeçalhos e as informações
                                estão organizados corretamente.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">4</div>

                        <div class="card-informacoes">
                            <h3>Importe a planilha</h3>

                            <p>
                                Clique no botão de importação e aguarde
                                a confirmação do sistema.
                            </p>
                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">3. Colunas obrigatórias</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            A planilha precisa apresentar os seguintes
                            cabeçalhos para que a importação seja realizada
                            corretamente:
                        </p>

                        <div class="tabela-ajuda">

                            <table>

                                <thead>
                                    <tr>
                                        <th>Coluna</th>
                                        <th>Informação</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                        <td>produto</td>
                                        <td>Nome do produto ou EPI.</td>
                                    </tr>

                                    <tr>
                                        <td>descricao</td>
                                        <td>Descrição do equipamento.</td>
                                    </tr>

                                    <tr>
                                        <td>tipo</td>
                                        <td>Categoria ou tipo do produto.</td>
                                    </tr>

                                    <tr>
                                        <td>cor</td>
                                        <td>Cor do equipamento.</td>
                                    </tr>

                                    <tr>
                                        <td>tamanho</td>
                                        <td>Tamanho do equipamento.</td>
                                    </tr>

                                    <tr>
                                        <td>unidade</td>
                                        <td>Unidade de medida.</td>
                                    </tr>

                                    <tr>
                                        <td>quantidade</td>
                                        <td>Quantidade registrada.</td>
                                    </tr>

                                    <tr>
                                        <td>setor</td>
                                        <td>Setor relacionado ao registro.</td>
                                    </tr>

                                    <tr>
                                        <td>colaborador</td>
                                        <td>Nome do colaborador relacionado.</td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">4. Formatos de arquivo</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">CSV</div>

                        <div class="card-informacoes">
                            <h3>Arquivo CSV</h3>

                            <p>
                                Formato de planilha utilizado para armazenar
                                dados separados por delimitadores.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">XLSX</div>

                        <div class="card-informacoes">
                            <h3>Arquivo Excel</h3>

                            <p>
                                Formato de arquivo do Microsoft Excel,
                                utilizado para organizar os registros
                                em tabelas.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            Utilize somente os formatos aceitos pela página
                            de importação do sistema.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">5. Problemas comuns</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Arquivo não aceito</h3>

                            <p>
                                Confira se o arquivo está em um dos formatos
                                permitidos pela página de Produção.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Colunas incorretas</h3>

                            <p>
                                Verifique se todos os cabeçalhos obrigatórios
                                estão presentes e escritos corretamente.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Dados não importados</h3>

                            <p>
                                Confira se as informações estão preenchidas
                                corretamente e se a planilha não possui
                                linhas ou valores incompatíveis.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Quantidade incorreta</h3>

                            <p>
                                Verifique se os valores da coluna quantidade
                                estão preenchidos corretamente.
                            </p>
                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">6. Depois da importação</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            Após importar a planilha, você pode acessar
                            outras áreas do sistema para consultar os dados:
                        </p>

                        <ul>
                            <li>
                                <strong>Planilhas:</strong>
                                consultar os registros importados.
                            </li>

                            <li>
                                <strong>Análises:</strong>
                                visualizar indicadores e gráficos.
                            </li>

                            <li>
                                <strong>Relatórios:</strong>
                                consultar os relatórios disponíveis.
                            </li>

                            <li>
                                <strong>Estoque:</strong>
                                acompanhar as quantidades dos produtos.
                            </li>
                        </ul>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <div class="titulo-secao">
                    <h3>Dúvidas frequentes</h3>

                    <p>
                        Pesquise um problema para encontrar suas possíveis
                        causas e como resolvê-lo.
                    </p>
                </div>

                <div class="campo-pesquisa-suporte">

                    <input
                        type="search"
                        id="pesquisaDuvida"
                        placeholder="Pesquisar dúvida ou problema..."
                        autocomplete="off"
                    >

                </div>

                <div id="listaDuvidas">

                    <?php foreach ($duvidas as $index => $duvida): ?>

                        <article
                            class="item-duvida"
                            data-pesquisa="<?= htmlspecialchars(strtolower($duvida["pergunta"] . " " . implode(" ", $duvida["causas"]) . " " . implode(" ", $duvida["solucao"])), ENT_QUOTES, "UTF-8") ?>"
                        >

                            <div class="card-icone">?</div>

                            <div class="card-informacoes">

                                <h3>
                                    <?= htmlspecialchars($duvida["pergunta"], ENT_QUOTES, "UTF-8") ?>
                                </h3>

                                <p><strong>Possíveis causas:</strong></p>

                                <ul>
                                    <?php foreach ($duvida["causas"] as $causa): ?>
                                        <li>
                                            <?= htmlspecialchars($causa, ENT_QUOTES, "UTF-8") ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <p><strong>Como resolver:</strong></p>

                                <ul>
                                    <?php foreach ($duvida["solucao"] as $solucao): ?>
                                        <li>
                                            <?= htmlspecialchars($solucao, ENT_QUOTES, "UTF-8") ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                            </div>

                        </article>

                    <?php endforeach; ?>

                    <p id="nenhumaDuvida" style="display: none;">
                        Nenhuma dúvida encontrada. Tente pesquisar com outras palavras.
                    </p>

                </div>

            </section>

            <section class="contato-suporte">

                <div class="contato-icone">✉</div>

                <div class="contato-informacoes">

                    <h3>Precisa de mais ajuda?</h3>

                    <p>
                        Entre em contato com o administrador do sistema
                        pelo e-mail:
                    </p>

                    <a href="mailto:admin@sigep.com?subject=Suporte%20SIGEP-EPI">
                        admin@sigep.com
                    </a>

                </div>

            </section>

            <div style="margin-top: 25px;">

                <a
                    href="suporte.php"
                    style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: #1e3a5f; color: #ffffff; border-radius: 8px; text-decoration: none; font-weight: 600;"
                >
                    ← Voltar para Central de Suporte
                </a>

            </div>

            <footer class="rodape">
                SIGEP-EPI - Sistema de Gestão de Equipamentos de Proteção Individual
            </footer>

        </main>

    </div>

    <script>

        const pesquisaDuvida = document.getElementById("pesquisaDuvida");
        const itensDuvida = document.querySelectorAll(".item-duvida");
        const nenhumaDuvida = document.getElementById("nenhumaDuvida");

        pesquisaDuvida.addEventListener("input", function () {

            const termo = this.value
                .toLowerCase()
                .trim()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "");

            let encontrados = 0;

            itensDuvida.forEach(function (item) {

                const conteudo = item.dataset.pesquisa
                    .normalize("NFD")
                    .replace(/[\u0300-\u036f]/g, "");

                const corresponde = conteudo.includes(termo);

                item.style.display = corresponde ? "flex" : "none";

                if (corresponde) {
                    encontrados++;
                }

            });

            nenhumaDuvida.style.display = encontrados === 0 ? "block" : "none";

        });

    </script>

</body>

</html>
