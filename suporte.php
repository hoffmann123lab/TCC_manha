
<?php

require_once "proteger.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";
$ehSupervisor = $tipoAcesso === "Supervisor";

$inicial = strtoupper(substr($nomeUsuario, 0, 1));

$paginasSuporte = [
    [
        "titulo" => "Início",
        "descricao" => "Entenda o painel principal e seus indicadores.",
        "icone" => "⌂",
        "link" => "suporte_inicio.php"
    ],
    [
        "titulo" => "Análises",
        "descricao" => "Saiba como interpretar gráficos e indicadores.",
        "icone" => "▥",
        "link" => "suporte_analises.php"
    ],
    [
        "titulo" => "Planilhas",
        "descricao" => "Consulte informações sobre os registros importados.",
        "icone" => "▤",
        "link" => "suporte_planilhas.php"
    ],
    [
        "titulo" => "Relatórios",
        "descricao" => "Aprenda a consultar e organizar seus relatórios.",
        "icone" => "▧",
        "link" => "suporte_relatorios.php"
    ],
    [
        "titulo" => "Estoque",
        "descricao" => "Entenda os dados de quantidade e disponibilidade.",
        "icone" => "▣",
        "link" => "suporte_estoque.php"
    ],
    [
        "titulo" => "Meu perfil",
        "descricao" => "Saiba como consultar seus dados e alterar sua senha.",
        "icone" => "♙",
        "link" => "suporte_perfil.php"
    ]
];

if ($ehSupervisor) {
    $paginasSuporte[] = [
        "titulo" => "Funcionários",
        "descricao" => "Entenda o gerenciamento de usuários e permissões.",
        "icone" => "♧",
        "link" => "suporte_usuarios.php"
    ];
} else {
    $paginasSuporte[] = [
        "titulo" => "Produção",
        "descricao" => "Aprenda a importar planilhas para o sistema.",
        "icone" => "⇧",
        "link" => "suporte_producao.php"
    ];
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Suporte - SIGEP-EPI</title>

    <link rel="stylesheet" href="suporte.css?v=5">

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

                    <span class="subtitulo">CENTRAL DE ATENDIMENTO</span>

                    <h2>Central de Suporte</h2>

                    <p>
                        Encontre orientações para utilizar as funcionalidades do SIGEP-EPI.
                    </p>

                </div>

                <div class="usuario-logado">

                    <div class="usuario-icone">
                        ♙
                    </div>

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

            <section class="boas-vindas">

                <div class="boas-vindas-icone">?</div>

                <div>
                    <h2>Como podemos ajudar?</h2>

                    <p>
                        Selecione uma das funcionalidades abaixo para consultar
                        explicações, dúvidas frequentes e possíveis soluções.
                    </p>
                </div>

            </section>

            <section class="secao-suporte">

                <div class="titulo-secao">
                    <h2>Ajuda por funcionalidade</h2>
                    <p>Selecione a área sobre a qual deseja obter informações.</p>
                </div>

                <div class="grade-suporte">

                    <?php foreach ($paginasSuporte as $pagina): ?>

                        <a
                            href="<?= htmlspecialchars($pagina["link"], ENT_QUOTES, "UTF-8") ?>"
                            class="card-suporte"
                        >

                            <div class="card-icone">
                                <?= htmlspecialchars($pagina["icone"], ENT_QUOTES, "UTF-8") ?>
                            </div>

                            <div class="card-informacoes">

                                <h3>
                                    <?= htmlspecialchars($pagina["titulo"], ENT_QUOTES, "UTF-8") ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($pagina["descricao"], ENT_QUOTES, "UTF-8") ?>
                                </p>

                            </div>

                            <div class="card-seta">→</div>

                        </a>

                    <?php endforeach; ?>

                </div>

            </section>

            <section class="contato-suporte">

                <div class="contato-icone">✉</div>

                <div class="contato-informacoes">

                    <h2>Precisa de mais ajuda?</h2>

                    <p>
                        Se não encontrar uma solução para sua dúvida,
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

</body>

</html>
