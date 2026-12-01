
<?php

require_once "proteger.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";
$ehSupervisor = $tipoAcesso === "Supervisor";

$duvidas = [
    [
        "pergunta" => "Por que nenhum registro aparece na página Planilhas?",
        "causas" => [
            "Nenhuma planilha foi importada para o sistema.",
            "A pesquisa está utilizando um termo que não corresponde aos registros.",
            "A importação pode não ter sido concluída corretamente.",
            "A consulta ao banco de dados pode não estar retornando informações."
        ],
        "solucao" => [
            "Verifique se existem registros cadastrados na página Planilhas.",
            "Apague o conteúdo do campo de pesquisa e tente novamente.",
            "Pesquise utilizando apenas parte do nome do produto ou do setor.",
            "Se o problema continuar, solicite ao administrador que verifique a conexão com o banco de dados."
        ]
    ],
    [
        "pergunta" => "Por que a pesquisa não encontra o produto que estou procurando?",
        "causas" => [
            "O nome digitado pode estar diferente do nome registrado.",
            "O produto pode não estar cadastrado nas planilhas importadas.",
            "O campo de pesquisa pode não incluir todas as colunas da tabela.",
            "Pode existir algum problema na consulta responsável pela pesquisa."
        ],
        "solucao" => [
            "Tente pesquisar utilizando apenas uma parte do nome do produto.",
            "Confira se o produto aparece na planilha original.",
            "Verifique se a planilha foi importada corretamente.",
            "Se outros produtos aparecem normalmente, mas esse não, confira os dados importados e os campos utilizados na pesquisa."
        ]
    ],
    [
        "pergunta" => "Por que as informações aparecem incompletas na tabela?",
        "causas" => [
            "A planilha original pode possuir células vazias.",
            "Algumas colunas podem não ter sido preenchidas durante a importação.",
            "Os nomes das colunas da planilha podem não corresponder aos campos esperados pelo sistema.",
            "Os dados podem ter sido importados com valores vazios."
        ],
        "solucao" => [
            "Confira a planilha original e verifique se os campos possuem informações.",
            "Compare os dados da planilha original com os registros apresentados no sistema.",
            "Se necessário, corrija a planilha e realize uma nova importação.",
            "Solicite ao administrador que confira o mapeamento das colunas no processo de importação."
        ]
    ],
    [
        "pergunta" => "Por que a quantidade apresentada está diferente da planilha original?",
        "causas" => [
            "O valor pode ter sido preenchido incorretamente na planilha.",
            "Pode existir mais de um registro para o mesmo produto.",
            "A quantidade pode ter sido interpretada incorretamente durante a importação.",
            "Pode haver diferença entre a quantidade de um registro e a soma apresentada em outras páginas."
        ],
        "solucao" => [
            "Compare a quantidade apresentada com o valor da planilha original.",
            "Confira se existem registros repetidos para o mesmo produto.",
            "Verifique se os valores foram importados corretamente para o banco de dados.",
            "Considere que a página Estoque pode apresentar a soma de vários registros, enquanto Planilhas pode apresentar cada registro individualmente."
        ]
    ],
    [
        "pergunta" => "Por que a planilha foi importada, mas não aparece na consulta?",
        "causas" => [
            "A importação pode não ter sido finalizada corretamente.",
            "Pode ter ocorrido um erro durante a gravação dos registros no banco de dados.",
            "O campo de pesquisa pode estar filtrando os resultados.",
            "Os registros podem ter sido gravados com informações diferentes das esperadas."
        ],
        "solucao" => [
            "Limpe o campo de pesquisa e consulte novamente.",
            "Confira se a página Produção apresentou uma mensagem de importação concluída.",
            "Verifique se os registros foram realmente inseridos na tabela planilhas.",
            "Se a importação informou sucesso, mas os dados não aparecem, solicite ao administrador que verifique o banco de dados."
        ]
    ],
    [
        "pergunta" => "Por que a página Planilhas apresenta erro ou não carrega?",
        "causas" => [
            "Pode existir um problema na conexão com o banco de dados.",
            "A consulta SQL pode conter algum erro.",
            "A tabela planilhas ou alguma coluna utilizada pela página pode estar ausente.",
            "Pode ter ocorrido um erro no código PHP."
        ],
        "solucao" => [
            "Confira se o Apache e o MySQL estão iniciados no XAMPP.",
            "Verifique se o arquivo connection.php está configurado corretamente.",
            "Confira se a tabela planilhas possui as colunas utilizadas pela página.",
            "Consulte a mensagem de erro do PHP e os registros de erro do Apache para identificar a origem do problema."
        ]
    ],
    [
        "pergunta" => "Por que existem registros duplicados?",
        "causas" => [
            "A mesma planilha pode ter sido importada mais de uma vez.",
            "A planilha original pode conter linhas repetidas.",
            "O processo de importação pode não possuir uma validação para evitar duplicidades."
        ],
        "solucao" => [
            "Compare os registros e confira se eles realmente possuem os mesmos dados.",
            "Verifique se a planilha foi importada mais de uma vez.",
            "Confira se existem linhas repetidas no arquivo original.",
            "Antes de excluir qualquer registro, solicite ao administrador que verifique os dados e seus vínculos."
        ]
    ],
    [
        "pergunta" => "Por que a pesquisa não funciona ou não atualiza os resultados?",
        "causas" => [
            "O formulário pode não estar enviando o termo de pesquisa corretamente.",
            "O código PHP pode não estar recebendo o parâmetro esperado.",
            "A consulta SQL pode não estar utilizando o termo pesquisado.",
            "Pode existir algum problema no carregamento da página."
        ],
        "solucao" => [
            "Atualize a página e tente pesquisar novamente.",
            "Confira se o formulário está enviando o parâmetro de pesquisa utilizado pelo PHP.",
            "Verifique se a consulta SQL utiliza corretamente o termo recebido.",
            "Se o problema continuar, solicite ao administrador que confira o formulário e a consulta da página."
        ]
    ],
    [
        "pergunta" => "Por que os dados das Planilhas estão diferentes dos dados do Estoque?",
        "causas" => [
            "A página Planilhas pode apresentar registros individualmente.",
            "A página Estoque pode agrupar registros do mesmo produto, setor e unidade de medida.",
            "Podem existir vários registros para o mesmo produto.",
            "Os dados podem ter sido atualizados em momentos diferentes."
        ],
        "solucao" => [
            "Confira se está comparando o mesmo produto, setor e unidade de medida.",
            "Verifique se o Estoque está apresentando uma quantidade total agrupada.",
            "Compare todos os registros relacionados ao produto antes de concluir que existe uma divergência.",
            "Se os valores continuarem diferentes, solicite a verificação das consultas SQL das duas páginas."
        ]
    ]
];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajuda - Planilhas | SIGEP-EPI</title>
    <link rel="stylesheet" href="suporte.css?v=5">

    <style>
        .voltar-suporte {
            margin: 20px 0;
        }

        .voltar-suporte a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: #eff6ff;
            color: #1e3a5f;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .voltar-suporte a:hover {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
        }

        .campo-pesquisa-duvidas {
            margin-bottom: 20px;
        }

        .campo-pesquisa-duvidas input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: 0.2s ease;
        }

        .campo-pesquisa-duvidas input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        #listaDuvidas {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
        }

        #listaDuvidas .item-duvida {
            display: flex;
            align-items: flex-start;
        }

        .item-duvida .card-informacoes {
            min-width: 0;
            flex: 1;
        }

        .item-duvida .resposta-duvida {
            margin-top: 14px;
        }

        .item-duvida .resposta-duvida strong {
            display: block;
            margin: 15px 0 8px;
            color: #1e3a5f;
        }

        .item-duvida .resposta-duvida ul,
        .item-duvida .resposta-duvida ol {
            padding-left: 22px;
            margin-bottom: 14px;
        }

        .item-duvida .resposta-duvida li {
            margin-bottom: 8px;
            line-height: 1.6;
        }

        #semResultado {
            padding: 20px;
            color: #64748b;
            text-align: center;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        @media (max-width: 600px) {
            .voltar-suporte a {
                width: 100%;
                justify-content: center;
            }

            #listaDuvidas .item-duvida {
                flex-direction: column;
            }
        }
    </style>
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
                    <h2>Ajuda - Planilhas</h2>
                </div>

                <div class="usuario-logado">
                    <div class="usuario-icone">
                        <?= htmlspecialchars(strtoupper(substr($nomeUsuario, 0, 1))) ?>
                    </div>

                    <div class="usuario-informacoes">
                        <strong class="usuario-nome">
                            <?= htmlspecialchars($nomeUsuario) ?>
                        </strong>

                        <span class="usuario-tipo">
                            <?= htmlspecialchars($tipoAcesso) ?>
                        </span>
                    </div>
                </div>

            </header>

            <div class="voltar-suporte">
                <a href="suporte.php">
                    ← Voltar para a Central de Suporte
                </a>
            </div>

            <section class="boas-vindas">

                <div class="boas-vindas-icone">▦</div>

                <div>
                    <h2>Como utilizar as Planilhas?</h2>

                    <p>
                        Aprenda a consultar os registros importados,
                        pesquisar informações, entender os dados
                        e resolver problemas comuns da página.
                    </p>
                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">1. Para que serve a página Planilhas?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            A página Planilhas reúne os registros importados
                            para o sistema, permitindo consultar informações
                            sobre produtos, equipamentos, colaboradores,
                            setores e quantidades.
                        </p>

                        <p>
                            Os dados ficam organizados em uma tabela,
                            facilitando a visualização e a pesquisa
                            das informações.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">2. Como pesquisar registros?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">
                        <div class="card-icone">1</div>

                        <div class="card-informacoes">
                            <h3>Acesse Planilhas</h3>

                            <p>
                                Selecione a opção Planilhas no menu lateral
                                do sistema.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">2</div>

                        <div class="card-informacoes">
                            <h3>Localize a pesquisa</h3>

                            <p>
                                Utilize o campo de pesquisa disponível
                                na página.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">3</div>

                        <div class="card-informacoes">
                            <h3>Digite uma informação</h3>

                            <p>
                                Informe um termo relacionado ao registro
                                que deseja localizar.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">4</div>

                        <div class="card-informacoes">
                            <h3>Confira os resultados</h3>

                            <p>
                                Consulte os registros apresentados
                                conforme a pesquisa realizada.
                            </p>
                        </div>
                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">3. Informações disponíveis</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            A tabela pode apresentar informações como:
                        </p>

                        <div class="tabela-ajuda">

                            <table>
                                <thead>
                                    <tr>
                                        <th>Campo</th>
                                        <th>Descrição</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>Nome da planilha</td>
                                        <td>Identificação da planilha importada.</td>
                                    </tr>

                                    <tr>
                                        <td>Produto</td>
                                        <td>Nome do produto ou equipamento.</td>
                                    </tr>

                                    <tr>
                                        <td>Descrição</td>
                                        <td>Detalhes do produto.</td>
                                    </tr>

                                    <tr>
                                        <td>Tipo</td>
                                        <td>Categoria do equipamento.</td>
                                    </tr>

                                    <tr>
                                        <td>Unidade de medida</td>
                                        <td>Unidade utilizada no registro.</td>
                                    </tr>

                                    <tr>
                                        <td>Colaborador</td>
                                        <td>Nome do colaborador relacionado.</td>
                                    </tr>

                                    <tr>
                                        <td>Setor</td>
                                        <td>Setor relacionado ao registro.</td>
                                    </tr>

                                    <tr>
                                        <td>Quantidade</td>
                                        <td>Quantidade registrada.</td>
                                    </tr>

                                    <tr>
                                        <td>Entrada</td>
                                        <td>Informação de entrada, quando disponível.</td>
                                    </tr>

                                    <tr>
                                        <td>Saída</td>
                                        <td>Informação de saída, quando disponível.</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">4. Como entender os registros?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">
                        <div class="card-icone">▤</div>

                        <div class="card-informacoes">
                            <h3>Produtos</h3>

                            <p>
                                Identifique os equipamentos e produtos
                                presentes nos registros.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">♙</div>

                        <div class="card-informacoes">
                            <h3>Colaboradores</h3>

                            <p>
                                Consulte os colaboradores relacionados
                                às informações registradas.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">⌂</div>

                        <div class="card-informacoes">
                            <h3>Setores</h3>

                            <p>
                                Identifique a qual setor cada registro
                                está relacionado.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">#</div>

                        <div class="card-informacoes">
                            <h3>Quantidades</h3>

                            <p>
                                Observe os valores registrados para cada
                                produto ou equipamento.
                            </p>
                        </div>
                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">5. Relação com outras páginas</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            Os registros das planilhas também podem ser
                            utilizados em outras áreas do SIGEP-EPI:
                        </p>

                        <ul>
                            <li>
                                <strong>Análises:</strong>
                                utilização dos dados para gerar indicadores
                                e gráficos.
                            </li>

                            <li>
                                <strong>Relatórios:</strong>
                                consulta e armazenamento de informações
                                para acompanhamento.
                            </li>

                            <li>
                                <strong>Estoque:</strong>
                                acompanhamento das quantidades dos produtos.
                            </li>
                        </ul>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">6. Dúvidas e problemas: como resolver?</h3>

                <div class="campo-pesquisa-duvidas">

                    <input
                        type="search"
                        id="pesquisaDuvida"
                        placeholder="Pesquise sua dúvida ou descreva o problema..."
                        autocomplete="off"
                    >

                </div>

                <div id="listaDuvidas">

                    <?php foreach ($duvidas as $duvida): ?>

                        <article
                            class="card-suporte item-duvida"
                            data-pesquisa="<?= htmlspecialchars(
                                strtolower(
                                    $duvida["pergunta"] . " " .
                                    implode(" ", $duvida["causas"]) . " " .
                                    implode(" ", $duvida["solucao"])
                                ),
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                        >

                            <div class="card-icone">?</div>

                            <div class="card-informacoes">

                                <h3>
                                    <?= htmlspecialchars($duvida["pergunta"]) ?>
                                </h3>

                                <div class="resposta-duvida">

                                    <strong>Possíveis causas:</strong>

                                    <ul>
                                        <?php foreach ($duvida["causas"] as $causa): ?>
                                            <li>
                                                <?= htmlspecialchars($causa) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>

                                    <strong>Como resolver:</strong>

                                    <ol>
                                        <?php foreach ($duvida["solucao"] as $solucao): ?>
                                            <li>
                                                <?= htmlspecialchars($solucao) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ol>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <p id="semResultado" style="display: none;">
                    Nenhuma dúvida encontrada. Tente pesquisar utilizando
                    outras palavras.
                </p>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">7. Quando o problema precisa do administrador?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            Alguns problemas podem estar relacionados ao código
                            PHP, ao banco de dados ou à configuração do servidor.
                            Nesses casos, o usuário pode não conseguir resolver
                            a situação diretamente pela página.
                        </p>

                        <p>
                            Entre em contato com o administrador quando:
                        </p>

                        <ul>
                            <li>A página apresentar mensagens de erro do PHP.</li>
                            <li>Os registros continuarem incorretos após conferir os dados.</li>
                            <li>A página não carregar ou apresentar falhas repetidamente.</li>
                            <li>O sistema não conseguir consultar os dados do banco.</li>
                        </ul>

                        <p>
                            Sempre que possível, informe qual ação estava realizando
                            e copie a mensagem de erro apresentada. Isso facilita
                            a identificação da causa do problema.
                        </p>

                    </div>

                </div>

            </section>

            <section class="contato-suporte">

                <div class="contato-icone">✉</div>

                <div class="contato-informacoes">

                    <h3>Não conseguiu resolver?</h3>

                    <p>
                        Entre em contato com o administrador do sistema,
                        informando o problema e a mensagem de erro apresentada.
                    </p>

                    <a href="mailto:admin@sigep.com?subject=Suporte%20SIGEP-EPI%20-%20Planilhas">
                        admin@sigep.com
                    </a>

                </div>

            </section>

            <footer class="rodape">
                SIGEP-EPI - Sistema de Gestão de Equipamentos de Proteção Individual
            </footer>

        </main>

    </div>

    <script>
        const pesquisaDuvida = document.getElementById("pesquisaDuvida");
        const itensDuvida = document.querySelectorAll(".item-duvida");
        const semResultado = document.getElementById("semResultado");

        function normalizarTexto(texto) {
            return texto
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "");
        }

        pesquisaDuvida.addEventListener("input", function () {

            const termo = normalizarTexto(this.value.trim());
            let encontrados = 0;

            itensDuvida.forEach(function (item) {

                const conteudo = normalizarTexto(item.dataset.pesquisa);
                const corresponde = conteudo.includes(termo);

                item.style.display = corresponde ? "flex" : "none";

                if (corresponde) {
                    encontrados++;
                }

            });

            semResultado.style.display = encontrados === 0 ? "block" : "none";

        });
    </script>

</body>

</html>
