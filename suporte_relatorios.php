
<?php

require_once "proteger.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";
$ehSupervisor = $tipoAcesso === "Supervisor";

$duvidas = [
    [
        "pergunta" => "Por que o relatório não aparece na página?",
        "causas" => [
            "O relatório ainda não foi armazenado.",
            "A geração do documento não foi concluída.",
            "A pesquisa utilizada não corresponde ao nome do registro."
        ],
        "solucao" => [
            "Confira se o processo de geração e armazenamento foi concluído.",
            "Verifique se o relatório aparece na listagem.",
            "Tente pesquisar utilizando parte do nome do relatório.",
            "Se continuar sem aparecer, solicite ao administrador que verifique o registro no banco de dados."
        ]
    ],
    [
        "pergunta" => "Por que o PDF não é gerado?",
        "causas" => [
            "O navegador pode ter bloqueado a abertura ou o download do arquivo.",
            "O processo de geração apresentou algum erro.",
            "As informações utilizadas para montar o documento podem estar incompletas."
        ],
        "solucao" => [
            "Verifique se o navegador bloqueou alguma janela ou download.",
            "Confira se os dados da análise estão carregados corretamente.",
            "Tente gerar o documento novamente.",
            "Se o erro persistir, informe ao administrador a mensagem apresentada pelo sistema."
        ]
    ],
    [
        "pergunta" => "Por que o relatório apresenta informações incorretas?",
        "causas" => [
            "Os dados de origem podem estar incorretos.",
            "Foram utilizados filtros diferentes dos desejados.",
            "As planilhas utilizadas possuem informações desatualizadas."
        ],
        "solucao" => [
            "Confira os dados na página Planilhas.",
            "Verifique os filtros utilizados na análise.",
            "Compare os indicadores com os registros de origem.",
            "Corrija os dados de origem antes de gerar um novo relatório."
        ]
    ],
    [
        "pergunta" => "Por que o relatório não é salvo?",
        "causas" => [
            "O processo de armazenamento não foi concluído.",
            "Ocorreu uma falha na comunicação com o banco de dados.",
            "Ocorreu algum erro durante o envio ou gravação do arquivo."
        ],
        "solucao" => [
            "Confira se o sistema apresentou uma mensagem de confirmação.",
            "Verifique se o relatório aparece na listagem após o armazenamento.",
            "Tente novamente apenas depois de verificar se o registro já foi salvo.",
            "Se o problema continuar, solicite ao administrador que verifique os erros do sistema."
        ]
    ],
    [
        "pergunta" => "Por que o relatório aparece vazio?",
        "causas" => [
            "Não existem registros correspondentes aos filtros utilizados.",
            "A análise foi realizada sem dados suficientes.",
            "As informações de origem não foram importadas corretamente."
        ],
        "solucao" => [
            "Confira se existem registros na página Planilhas.",
            "Revise os filtros selecionados.",
            "Verifique se os dados aparecem corretamente na página Análises.",
            "Se necessário, solicite a verificação da importação dos dados."
        ]
    ],
    [
        "pergunta" => "Por que os gráficos aparecem diferentes no PDF?",
        "causas" => [
            "O documento pode ter sido gerado com dados ou filtros diferentes.",
            "O tamanho da página pode ter alterado a disposição dos gráficos.",
            "O conteúdo pode não ter sido carregado completamente antes da geração."
        ],
        "solucao" => [
            "Confira os gráficos antes de gerar o documento.",
            "Aguarde o carregamento completo da página.",
            "Verifique a visualização do PDF antes de utilizá-lo.",
            "Se o problema continuar, informe ao administrador."
        ]
    ],
    [
        "pergunta" => "Por que a pesquisa não encontra um relatório?",
        "causas" => [
            "O termo pesquisado pode estar escrito de maneira diferente.",
            "O relatório pode não ter sido armazenado.",
            "A pesquisa pode estar considerando apenas determinados campos."
        ],
        "solucao" => [
            "Experimente pesquisar apenas uma parte do nome.",
            "Confira a escrita do termo utilizado.",
            "Verifique se o relatório aparece na listagem sem aplicar filtros.",
            "Confirme se o documento foi armazenado anteriormente."
        ]
    ],
    [
        "pergunta" => "Por que os dados do relatório estão desatualizados?",
        "causas" => [
            "O documento pode ter sido gerado antes de uma nova importação.",
            "Os dados utilizados na análise podem não ter sido atualizados.",
            "O relatório armazenado representa informações de um momento anterior."
        ],
        "solucao" => [
            "Confira os registros atuais na página Planilhas.",
            "Atualize a análise antes de gerar um novo documento.",
            "Gere e armazene uma nova versão do relatório, se necessário.",
            "Lembre-se de que um documento já armazenado pode representar um retrato anterior dos dados."
        ]
    ],
    [
        "pergunta" => "Por que a página Relatórios não abre?",
        "causas" => [
            "A sessão do usuário pode ter expirado.",
            "Ocorreu um erro no código PHP.",
            "Pode existir uma falha na conexão com o banco de dados."
        ],
        "solucao" => [
            "Entre novamente no sistema, caso sua sessão tenha expirado.",
            "Atualize a página e tente novamente.",
            "Se aparecer uma mensagem de erro, registre o texto apresentado.",
            "Solicite ao administrador que verifique os arquivos PHP e a conexão com o banco de dados."
        ]
    ]
];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajuda - Relatórios | SIGEP-EPI</title>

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

                <?php if (!$ehSupervisor): ?>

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

                <a href="relatorios.php">
                    <span class="icone-menu">▧</span>
                    <span>Relatórios</span>
                </a>

                <a href="estoque.php">
                    <span class="icone-menu">▣</span>
                    <span>Estoque</span>
                </a>

                <?php if ($ehSupervisor): ?>

                    <a href="usuarios.php">
                        <span class="icone-menu">♙</span>
                        <span>Funcionários</span>
                    </a>

                <?php endif; ?>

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

                    <h2>Ajuda - Relatórios</h2>

                    <p>
                        Orientações para consultar, gerar e armazenar relatórios.
                    </p>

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

                <div class="boas-vindas-icone">▧</div>

                <div>

                    <h2>Como utilizar os Relatórios?</h2>

                    <p>
                        Aprenda a consultar informações, organizar dados
                        e armazenar relatórios gerados pelo SIGEP-EPI.
                    </p>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">1. Para que serve a página Relatórios?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            A página Relatórios permite consultar informações
                            do sistema e organizar os resultados obtidos
                            a partir dos dados cadastrados.
                        </p>

                        <p>
                            Ela também pode ser utilizada para armazenar
                            registros de apresentações e análises em formato
                            PDF, facilitando a consulta posterior.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">2. Como consultar relatórios?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">1</div>

                        <div class="card-informacoes">

                            <h3>Acesse Relatórios</h3>

                            <p>
                                Selecione a opção Relatórios no menu lateral.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">2</div>

                        <div class="card-informacoes">

                            <h3>Consulte as informações</h3>

                            <p>
                                Visualize os registros e os relatórios
                                disponíveis na página.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">3</div>

                        <div class="card-informacoes">

                            <h3>Utilize a pesquisa</h3>

                            <p>
                                Caso disponível, utilize o campo de pesquisa
                                para localizar um registro.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">4</div>

                        <div class="card-informacoes">

                            <h3>Confira os resultados</h3>

                            <p>
                                Verifique as informações antes de utilizar
                                ou armazenar o relatório.
                            </p>

                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">3. Como armazenar um relatório em PDF?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">1</div>

                        <div class="card-informacoes">

                            <h3>Prepare a análise</h3>

                            <p>
                                Acesse a área de Análises e confira
                                os indicadores e gráficos.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">2</div>

                        <div class="card-informacoes">

                            <h3>Confira os resultados</h3>

                            <p>
                                Verifique se as informações apresentadas
                                correspondem ao que deseja registrar.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">3</div>

                        <div class="card-informacoes">

                            <h3>Gere o PDF</h3>

                            <p>
                                Utilize a funcionalidade de geração
                                ou armazenamento disponibilizada pelo sistema.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">4</div>

                        <div class="card-informacoes">

                            <h3>Consulte posteriormente</h3>

                            <p>
                                Acesse novamente a página Relatórios
                                para localizar os registros armazenados.
                            </p>

                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">4. Por que salvar os relatórios?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">▤</div>

                        <div class="card-informacoes">

                            <h3>Documentação</h3>

                            <p>
                                Permite manter registros das informações
                                analisadas em determinado momento.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">◷</div>

                        <div class="card-informacoes">

                            <h3>Histórico</h3>

                            <p>
                                Facilita a consulta de relatórios
                                armazenados anteriormente.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">▥</div>

                        <div class="card-informacoes">

                            <h3>Apresentações</h3>

                            <p>
                                Ajuda a organizar resultados para
                                apresentações e acompanhamento.
                            </p>

                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">5. Relação com outras páginas</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <ul>

                            <li>
                                <strong>Análises:</strong>
                                fornece indicadores e gráficos que podem
                                ser utilizados nos relatórios.
                            </li>

                            <li>
                                <strong>Planilhas:</strong>
                                disponibiliza os registros utilizados
                                nas consultas.
                            </li>

                            <li>
                                <strong>Estoque:</strong>
                                permite acompanhar as quantidades
                                dos produtos cadastrados.
                            </li>

                        </ul>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">6. Problemas comuns</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">

                            <h3>Relatório não encontrado</h3>

                            <p>
                                Confira os termos utilizados na pesquisa
                                e verifique se o relatório foi armazenado.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">

                            <h3>PDF não gerado</h3>

                            <p>
                                Confira se a geração foi concluída
                                e se o navegador permitiu o procedimento.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">

                            <h3>Informações incorretas</h3>

                            <p>
                                Confira os dados e filtros utilizados
                                na análise antes de gerar o relatório.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">

                            <h3>Relatório não aparece</h3>

                            <p>
                                Verifique se o processo de armazenamento
                                foi concluído corretamente.
                            </p>

                        </div>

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

                    <?php foreach ($duvidas as $duvida): ?>

                        <article
                            class="item-duvida"
                            data-pesquisa="<?= htmlspecialchars($duvida["pergunta"] . " " . implode(" ", $duvida["causas"]) . " " . implode(" ", $duvida["solucao"]), ENT_QUOTES, "UTF-8") ?>"
                        >

                            <div class="card-icone">?</div>

                            <div class="card-informacoes">

                                <h3>
                                    <?= htmlspecialchars($duvida["pergunta"], ENT_QUOTES, "UTF-8") ?>
                                </h3>

                                <p>
                                    <strong>Possíveis causas:</strong>
                                </p>

                                <ul>

                                    <?php foreach ($duvida["causas"] as $causa): ?>

                                        <li>
                                            <?= htmlspecialchars($causa, ENT_QUOTES, "UTF-8") ?>
                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                                <p>
                                    <strong>Como resolver:</strong>
                                </p>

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
                    .toLowerCase()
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
