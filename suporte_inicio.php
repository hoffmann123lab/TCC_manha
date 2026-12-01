
<?php

require_once "proteger.php";

$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";
$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$ehSupervisor = $tipoAcesso === "Supervisor";

$duvidas = [
    [
        "pergunta" => "Os indicadores aparecem zerados. Por que isso acontece?",
        "causas" => [
            "Ainda não existem registros cadastrados no sistema.",
            "As planilhas ainda não foram importadas.",
            "Os registros não possuem informações suficientes para os indicadores."
        ],
        "solucao" => [
            "Verifique se existem registros na página Planilhas.",
            "Se você for Operador, acesse Produção e confira se a importação foi realizada corretamente.",
            "Se os registros já existem e os indicadores continuam zerados, solicite ao administrador que verifique os dados."
        ]
    ],
    [
        "pergunta" => "As informações do painel parecem incorretas.",
        "causas" => [
            "Os dados registrados nas planilhas podem estar incorretos.",
            "Uma importação pode ter sido realizada com informações diferentes das esperadas.",
            "Os registros podem estar incompletos."
        ],
        "solucao" => [
            "Acesse Planilhas e confira os registros disponíveis.",
            "Compare as informações com a planilha original.",
            "Se encontrar informações incorretas no banco de dados, solicite ao administrador a verificação."
        ]
    ],
    [
        "pergunta" => "O total de funcionários não está correto.",
        "causas" => [
            "Existem usuários cadastrados que foram considerados na contagem.",
            "Algum cadastro pode estar incompleto.",
            "A consulta do painel pode não estar atualizando corretamente."
        ],
        "solucao" => [
            "Acesse Funcionários e confira os usuários cadastrados.",
            "Verifique se os perfis de Supervisor e Operador estão corretos.",
            "Se a quantidade continuar diferente, solicite ao administrador que confira os registros."
        ],
        "supervisor" => true
    ],
    [
        "pergunta" => "Os indicadores de estoque não correspondem às quantidades esperadas.",
        "causas" => [
            "As quantidades importadas podem estar incorretas.",
            "Existem registros duplicados ou lançamentos que precisam ser conferidos.",
            "Os produtos podem estar separados por setor, cor, tamanho ou unidade."
        ],
        "solucao" => [
            "Acesse Estoque e confira os produtos e suas quantidades.",
            "Consulte Planilhas para verificar os registros utilizados no cálculo.",
            "Compare os dados com a planilha original e solicite correção ao administrador se necessário."
        ]
    ],
    [
        "pergunta" => "Não consigo acessar uma funcionalidade do sistema.",
        "causas" => [
            "A funcionalidade pode estar disponível somente para determinado perfil.",
            "Sua sessão pode ter expirado.",
            "Pode existir um problema de carregamento da página."
        ],
        "solucao" => [
            "Confira se a funcionalidade está disponível para seu perfil de acesso.",
            "Se sua sessão expirou, entre novamente no sistema.",
            "Se o problema continuar, informe ao administrador qual página apresentou o erro."
        ]
    ],
    [
        "pergunta" => "O painel não atualiza depois de uma importação.",
        "causas" => [
            "A importação pode não ter sido concluída.",
            "A página pode estar exibindo informações antigas.",
            "Pode existir um erro na consulta dos registros."
        ],
        "solucao" => [
            "Acesse Planilhas e confira se os novos registros foram adicionados.",
            "Atualize a página utilizando Ctrl + F5.",
            "Se os registros estiverem disponíveis e o painel continuar desatualizado, solicite uma verificação ao administrador."
        ]
    ],
    [
        "pergunta" => "A página inicial apresenta erro ou não abre.",
        "causas" => [
            "A conexão com o banco de dados pode estar indisponível.",
            "O servidor Apache pode estar parado.",
            "Pode existir um erro no código PHP."
        ],
        "solucao" => [
            "Confira se o Apache e o MySQL estão iniciados no XAMPP.",
            "Verifique se o endereço utilizado para acessar o sistema está correto.",
            "Se aparecer uma mensagem de erro, copie o texto e encaminhe ao responsável pelo sistema."
        ]
    ]
];

if (!$ehSupervisor) {
    $duvidas = array_values(array_filter($duvidas, function ($duvida) {
        return empty($duvida["supervisor"]);
    }));
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajuda - Início | SIGEP-EPI</title>

    <link rel="stylesheet" href="suporte.css?v=5">

    <style>
        .voltar-suporte {
            margin-bottom: 22px;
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
            transition: 0.2s;
        }

        .voltar-suporte a:hover {
            background: #dbeafe;
            border-color: #2563eb;
        }

        .pesquisa-duvidas {
            width: 100%;
            max-width: 500px;
            padding: 13px 16px;
            margin: 20px 0;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
        }

        .pesquisa-duvidas:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
        }

        #listaDuvidas {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .item-duvida {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 22px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .item-duvida-icone {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 10px;
            font-size: 20px;
            font-weight: bold;
        }

        .item-duvida-conteudo {
            flex: 1;
            min-width: 0;
        }

        .item-duvida h3 {
            margin-bottom: 12px;
            color: #1e3a5f;
            font-size: 16px;
        }

        .item-duvida h4 {
            margin: 14px 0 7px;
            color: #334155;
            font-size: 14px;
        }

        .item-duvida ul {
            padding-left: 20px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .item-duvida li {
            margin-bottom: 4px;
        }

        .sem-duvidas {
            display: none;
            padding: 22px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            color: #64748b;
            text-align: center;
        }

        @media (max-width: 600px) {
            .item-duvida {
                padding: 16px;
                gap: 12px;
            }

            .item-duvida-icone {
                width: 36px;
                height: 36px;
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

            <header class="topo" style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap;">

                <div>

                    <span class="subtitulo">CENTRAL DE AJUDA</span>

                    <h2>Ajuda - Início</h2>

                    <p>
                        Conheça o painel principal e entenda as informações apresentadas.
                    </p>

                </div>

                <div class="usuario-logado">

                    <div class="usuario-icone">♙</div>

                    <div class="usuario-informacoes">

                        <span class="usuario-nome">
                            <?= htmlspecialchars($nomeUsuario, ENT_QUOTES, "UTF-8") ?>
                        </span>

                        <span class="usuario-tipo">
                            <?= htmlspecialchars($tipoAcesso, ENT_QUOTES, "UTF-8") ?>
                        </span>

                    </div>

                </div>

            </header>

            <div class="voltar-suporte">
                <a href="suporte.php">← Voltar para a Central de Suporte</a>
            </div>

            <section class="boas-vindas">

                <div class="boas-vindas-icone">⌂</div>

                <div>

                    <h2>Conhecendo o painel inicial</h2>

                    <p>
                        O painel inicial apresenta um resumo das informações
                        disponíveis no SIGEP-EPI. Ele permite acessar rapidamente
                        as funcionalidades e acompanhar os dados registrados no sistema.
                    </p>

                </div>

            </section>

            <section class="secao-suporte">

                <div class="titulo-secao">

                    <h2>Como funciona o painel?</h2>

                    <p>
                        As informações exibidas dependem do tipo de acesso do usuário.
                    </p>

                </div>

                <?php if ($ehSupervisor): ?>

                    <div class="grade-suporte">

                        <div class="card-suporte">

                            <div class="card-icone">♙</div>

                            <div class="card-informacoes">

                                <h3>Total de funcionários</h3>

                                <p>
                                    Apresenta a quantidade total de funcionários
                                    cadastrados no sistema.
                                </p>

                            </div>

                        </div>

                        <div class="card-suporte">

                            <div class="card-icone">★</div>

                            <div class="card-informacoes">

                                <h3>Supervisores</h3>

                                <p>
                                    Mostra quantos usuários possuem o perfil
                                    de Supervisor.
                                </p>

                            </div>

                        </div>

                        <div class="card-suporte">

                            <div class="card-icone">♙</div>

                            <div class="card-informacoes">

                                <h3>Operadores</h3>

                                <p>
                                    Apresenta a quantidade de usuários que possuem
                                    o perfil de Operador.
                                </p>

                            </div>

                        </div>

                        <div class="card-suporte">

                            <div class="card-icone">▦</div>

                            <div class="card-informacoes">

                                <h3>Planilhas importadas</h3>

                                <p>
                                    Mostra o total de importações registradas
                                    no sistema.
                                </p>

                            </div>

                        </div>

                    </div>

                <?php else: ?>

                    <div class="grade-suporte">

                        <div class="card-suporte">

                            <div class="card-icone">📦</div>

                            <div class="card-informacoes">

                                <h3>Total de unidades</h3>

                                <p>
                                    Apresenta a soma das quantidades dos produtos
                                    registrados pelo funcionário.
                                </p>

                            </div>

                        </div>

                        <div class="card-suporte">

                            <div class="card-icone">▤</div>

                            <div class="card-informacoes">

                                <h3>Produtos cadastrados</h3>

                                <p>
                                    Mostra a quantidade de combinações de produtos,
                                    cores, tamanhos e setores registradas.
                                </p>

                            </div>

                        </div>

                        <div class="card-suporte">

                            <div class="card-icone">⚠</div>

                            <div class="card-informacoes">

                                <h3>Estoque baixo</h3>

                                <p>
                                    Indica os produtos que possuem até cinco unidades
                                    disponíveis.
                                </p>

                            </div>

                        </div>

                        <div class="card-suporte">

                            <div class="card-icone">!</div>

                            <div class="card-informacoes">

                                <h3>Estoque crítico</h3>

                                <p>
                                    Indica os produtos que possuem até duas unidades
                                    disponíveis.
                                </p>

                            </div>

                        </div>

                    </div>

                <?php endif; ?>

            </section>

            <section class="secao-suporte">

                <div class="titulo-secao">

                    <h2>Acesso rápido</h2>

                    <p>
                        Utilize o menu lateral para acessar as funcionalidades do sistema.
                    </p>

                </div>

                <div class="grade-suporte">

                    <?php if ($ehSupervisor): ?>

                        <a href="usuarios.php" class="card-suporte">

                            <div class="card-icone">♙</div>

                            <div class="card-informacoes">

                                <h3>Funcionários</h3>

                                <p>
                                    Consulte os usuários cadastrados e gerencie
                                    suas permissões.
                                </p>

                            </div>

                            <div class="card-seta">→</div>

                        </a>

                    <?php else: ?>

                        <a href="producao.php" class="card-suporte">

                            <div class="card-icone">⇧</div>

                            <div class="card-informacoes">

                                <h3>Produção</h3>

                                <p>
                                    Acesse a área de importação de planilhas
                                    para registrar informações.
                                </p>

                            </div>

                            <div class="card-seta">→</div>

                        </a>

                    <?php endif; ?>

                    <a href="planilhas.php" class="card-suporte">

                        <div class="card-icone">▦</div>

                        <div class="card-informacoes">

                            <h3>Planilhas</h3>

                            <p>
                                Consulte os registros importados e suas informações.
                            </p>

                        </div>

                        <div class="card-seta">→</div>

                    </a>

                    <a href="analises.php" class="card-suporte">

                        <div class="card-icone">▥</div>

                        <div class="card-informacoes">

                            <h3>Análises</h3>

                            <p>
                                Consulte gráficos e indicadores disponíveis no sistema.
                            </p>

                        </div>

                        <div class="card-seta">→</div>

                    </a>

                    <a href="estoque.php" class="card-suporte">

                        <div class="card-icone">▣</div>

                        <div class="card-informacoes">

                            <h3>Estoque</h3>

                            <p>
                                Visualize as quantidades disponíveis dos produtos.
                            </p>

                        </div>

                        <div class="card-seta">→</div>

                    </a>

                </div>

            </section>

            <section class="secao-suporte">

                <div class="titulo-secao">

                    <h2>Dúvidas e problemas: como resolver?</h2>

                    <p>
                        Encontre possíveis problemas no painel inicial, entenda por que
                        acontecem e veja como solucioná-los.
                    </p>

                </div>

                <input
                    type="search"
                    id="pesquisaDuvida"
                    class="pesquisa-duvidas"
                    placeholder="Pesquisar uma dúvida..."
                    autocomplete="off"
                >

                <div id="listaDuvidas">

                    <?php foreach ($duvidas as $duvida): ?>

                        <article
                            class="item-duvida"
                            data-pesquisa="<?= htmlspecialchars(
                                $duvida["pergunta"] . " " .
                                implode(" ", $duvida["causas"]) . " " .
                                implode(" ", $duvida["solucao"]),
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                        >

                            <div class="item-duvida-icone">?</div>

                            <div class="item-duvida-conteudo">

                                <h3>
                                    <?= htmlspecialchars($duvida["pergunta"], ENT_QUOTES, "UTF-8") ?>
                                </h3>

                                <h4>Possíveis causas:</h4>

                                <ul>

                                    <?php foreach ($duvida["causas"] as $causa): ?>

                                        <li>
                                            <?= htmlspecialchars($causa, ENT_QUOTES, "UTF-8") ?>
                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                                <h4>Como resolver:</h4>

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

                </div>

                <div class="sem-duvidas" id="semDuvidas">
                    Nenhuma dúvida encontrada. Tente pesquisar com outros termos.
                </div>

            </section>

            <section class="contato-suporte">

                <div class="contato-icone">✉</div>

                <div class="contato-informacoes">

                    <h2>Precisa de mais ajuda?</h2>

                    <p>
                        Se tiver dúvidas sobre o funcionamento do painel,
                        entre em contato com o administrador do sistema.
                    </p>

                    <a href="mailto:admin@sigep.com?subject=Suporte%20SIGEP-EPI">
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
        const campoPesquisa = document.getElementById("pesquisaDuvida");
        const duvidas = document.querySelectorAll(".item-duvida");
        const mensagemVazia = document.getElementById("semDuvidas");

        function normalizarTexto(texto) {
            return texto
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "");
        }

        campoPesquisa.addEventListener("input", function () {
            const pesquisa = normalizarTexto(this.value);
            let encontradas = 0;

            duvidas.forEach(function (duvida) {
                const conteudo = normalizarTexto(
                    duvida.getAttribute("data-pesquisa")
                );

                const corresponde = conteudo.includes(pesquisa);

                duvida.style.display = corresponde ? "flex" : "none";

                if (corresponde) {
                    encontradas++;
                }
            });

            mensagemVazia.style.display =
                encontradas === 0 ? "block" : "none";
        });
    </script>

</body>

</html>
