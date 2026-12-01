
<?php

require_once "proteger.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";
$ehSupervisor = $tipoAcesso === "Supervisor";

$duvidas = [
    [
        "pergunta" => "Por que o estoque aparece vazio?",
        "causas" => [
            "Não existem planilhas importadas no sistema.",
            "Os registros importados não possuem produtos cadastrados.",
            "Os produtos estão sem informações necessárias para serem agrupados."
        ],
        "solucao" => [
            "Acesse a página Planilhas e confira se existem registros cadastrados.",
            "Confira se os produtos possuem nome e quantidade preenchidos.",
            "Se os dados estiverem ausentes, solicite a correção da planilha e faça uma nova importação."
        ]
    ],
    [
        "pergunta" => "Por que a quantidade de um produto está incorreta?",
        "causas" => [
            "Existem registros duplicados nas planilhas importadas.",
            "A quantidade foi preenchida incorretamente durante a importação.",
            "O mesmo produto pode estar cadastrado em setores diferentes.",
            "Os registros podem utilizar unidades de medida diferentes."
        ],
        "solucao" => [
            "Consulte os registros na página Planilhas.",
            "Confira as quantidades informadas na planilha original.",
            "Verifique o setor e a unidade de medida utilizados no cadastro.",
            "Se encontrar informações incorretas, solicite a correção dos dados."
        ]
    ],
    [
        "pergunta" => "Por que um produto não aparece no estoque?",
        "causas" => [
            "O produto não foi importado para o sistema.",
            "O nome do produto está vazio ou preenchido incorretamente.",
            "A pesquisa pode estar utilizando um nome diferente do cadastro.",
            "O registro pode possuir informações incompletas."
        ],
        "solucao" => [
            "Acesse Planilhas e pesquise pelo produto.",
            "Confira se o produto foi importado corretamente.",
            "Verifique a escrita do nome utilizado na pesquisa.",
            "Se o produto não estiver cadastrado, confira a planilha de origem."
        ]
    ],
    [
        "pergunta" => "Por que o estoque baixo não está sendo identificado?",
        "causas" => [
            "A quantidade total do produto pode estar acima do limite de alerta.",
            "Os registros podem estar distribuídos entre setores diferentes.",
            "As quantidades importadas podem estar incorretas."
        ],
        "solucao" => [
            "Confira a quantidade total apresentada no estoque.",
            "Verifique o setor em que o produto está cadastrado.",
            "Consulte os registros na página Planilhas para conferir os valores.",
            "Confira os limites utilizados pelo sistema para identificar estoque baixo."
        ]
    ],
    [
        "pergunta" => "Por que o produto aparece com unidades de medida diferentes?",
        "causas" => [
            "O produto foi importado com unidades diferentes.",
            "A planilha original possui abreviações ou nomes diferentes para a mesma unidade.",
            "Os registros foram preenchidos sem padronização."
        ],
        "solucao" => [
            "Confira a coluna unidade da planilha original.",
            "Padronize as unidades de medida antes de realizar uma nova importação.",
            "Verifique os registros na página Planilhas.",
            "Se necessário, solicite a correção dos dados cadastrados."
        ]
    ],
    [
        "pergunta" => "Por que a pesquisa não encontra o produto?",
        "causas" => [
            "O nome digitado não corresponde ao cadastro.",
            "Existem espaços ou diferenças na escrita.",
            "O produto ainda não foi importado.",
            "O campo de pesquisa pode estar preenchido com informações incorretas."
        ],
        "solucao" => [
            "Digite apenas uma parte do nome do produto.",
            "Confira a grafia utilizada na planilha.",
            "Verifique se o produto aparece na página Planilhas.",
            "Limpe a pesquisa e tente novamente."
        ]
    ],
    [
        "pergunta" => "Por que os dados do estoque parecem desatualizados?",
        "causas" => [
            "Uma nova planilha ainda não foi importada.",
            "A importação anterior não foi concluída corretamente.",
            "Os dados consultados pertencem a registros anteriores."
        ],
        "solucao" => [
            "Atualize a página do navegador.",
            "Confira se a importação foi concluída com sucesso.",
            "Acesse Planilhas e verifique os registros cadastrados.",
            "Se a importação apresentou erro, confira a mensagem exibida na Produção."
        ]
    ],
    [
        "pergunta" => "Por que a página Estoque não abre?",
        "causas" => [
            "A conexão com o banco de dados pode estar indisponível.",
            "O servidor Apache ou MySQL pode estar parado.",
            "Pode existir um erro no código PHP.",
            "A sessão do usuário pode ter expirado."
        ],
        "solucao" => [
            "Confira se o usuário continua conectado ao sistema.",
            "Se necessário, faça login novamente.",
            "Verifique se o Apache e o MySQL estão ativos no XAMPP.",
            "Se a página apresentar uma mensagem de erro, copie o texto e encaminhe ao administrador."
        ]
    ]
];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajuda - Estoque | SIGEP-EPI</title>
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
                    <h2>Ajuda - Estoque</h2>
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

                <div class="boas-vindas-icone">▣</div>

                <div>
                    <h2>Como utilizar o Estoque?</h2>

                    <p>
                        Consulte os produtos cadastrados, acompanhe as quantidades
                        disponíveis, identifique níveis baixos de estoque e encontre
                        orientações para resolver problemas relacionados aos registros.
                    </p>
                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">1. Para que serve a página Estoque?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            A página Estoque apresenta os produtos registrados
                            nas planilhas importadas para o sistema.
                        </p>

                        <p>
                            As quantidades são organizadas por produto, setor
                            e unidade de medida, facilitando a consulta dos
                            materiais disponíveis.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">2. Como interpretar os indicadores?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">
                        <div class="card-icone">01</div>

                        <div class="card-informacoes">
                            <h3>Produtos cadastrados</h3>

                            <p>
                                Apresenta os produtos identificados nos registros
                                importados para o sistema.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">02</div>

                        <div class="card-informacoes">
                            <h3>Quantidade disponível</h3>

                            <p>
                                Permite acompanhar a soma das quantidades
                                registradas para cada produto.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">03</div>

                        <div class="card-informacoes">
                            <h3>Estoque baixo</h3>

                            <p>
                                Identifica produtos com quantidade igual
                                ou inferior a 5 unidades.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">04</div>

                        <div class="card-informacoes">
                            <h3>Estoque crítico</h3>

                            <p>
                                Identifica produtos com quantidade igual
                                ou inferior a 2 unidades.
                            </p>
                        </div>
                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">3. Como consultar os produtos?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            A consulta do estoque permite localizar produtos
                            e verificar as quantidades registradas no sistema.
                        </p>

                        <ul>
                            <li>
                                <strong>Produto:</strong>
                                identifica o material cadastrado.
                            </li>

                            <li>
                                <strong>Setor:</strong>
                                apresenta o setor relacionado ao produto.
                            </li>

                            <li>
                                <strong>Unidade de medida:</strong>
                                informa como a quantidade está registrada.
                            </li>

                            <li>
                                <strong>Quantidade:</strong>
                                apresenta o total registrado para o produto
                                naquele setor e unidade.
                            </li>
                        </ul>

                        <p>
                            Utilize a pesquisa para localizar o produto
                            desejado e conferir as informações apresentadas.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">4. Como funcionam os alertas de estoque?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">
                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Estoque crítico</h3>

                            <p>
                                Produtos com quantidade igual ou inferior
                                a 2 unidades precisam de atenção.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">⚠</div>

                        <div class="card-informacoes">
                            <h3>Estoque baixo</h3>

                            <p>
                                Produtos com quantidade igual ou inferior
                                a 5 unidades são identificados como estoque baixo.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            Os alertas ajudam a identificar produtos que
                            podem precisar de reposição. Confira sempre
                            a quantidade e o setor antes de tomar decisões.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">5. Dúvidas e problemas: como resolver?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            Encontre abaixo os problemas mais comuns da página
                            Estoque. Cada situação apresenta possíveis causas
                            e orientações para tentar resolver.
                        </p>

                        <label for="pesquisaDuvida">
                            Pesquisar uma dúvida ou problema
                        </label>

                        <input
                            type="search"
                            id="pesquisaDuvida"
                            placeholder="Ex.: estoque vazio, quantidade incorreta..."
                            style="width: 100%; padding: 13px; margin-top: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px;"
                        >

                    </div>

                </div>

                <div class="grade-suporte" id="listaDuvidas">

                    <?php foreach ($duvidas as $indice => $duvida): ?>

                        <div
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

                                <p>
                                    <strong>Por que isso pode acontecer?</strong>
                                </p>

                                <ul>
                                    <?php foreach ($duvida["causas"] as $causa): ?>
                                        <li><?= htmlspecialchars($causa) ?></li>
                                    <?php endforeach; ?>
                                </ul>

                                <p>
                                    <strong>Como resolver:</strong>
                                </p>

                                <ol>
                                    <?php foreach ($duvida["solucao"] as $passo): ?>
                                        <li><?= htmlspecialchars($passo) ?></li>
                                    <?php endforeach; ?>
                                </ol>

                            </div>

                        </div>

                    <?php endforeach; ?>

                    <p id="semResultado" style="display: none; grid-column: 1 / -1;">
                        Nenhuma dúvida encontrada. Tente pesquisar por outra palavra.
                    </p>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">6. Quando o problema precisa do administrador?</h3>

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
                            <li>As quantidades continuarem incorretas após conferir os registros.</li>
                            <li>Os produtos não aparecerem mesmo estando cadastrados.</li>
                            <li>O sistema não conseguir consultar os dados do banco.</li>
                            <li>A página não carregar ou apresentar falhas repetidamente.</li>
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

                    <a href="mailto:admin@sigep.com?subject=Suporte%20SIGEP-EPI%20-%20Estoque">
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

                if (conteudo.includes(termo)) {
                    item.style.display = "";
                    encontrados++;
                } else {
                    item.style.display = "none";
                }

            });

            semResultado.style.display = encontrados === 0 ? "block" : "none";

        });
    </script>

</body>

</html>
