
<?php

require_once "proteger.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";

if ($tipoAcesso !== "Supervisor") {
    header("Location: suporte.php");
    exit;
}

$duvidas = [
    [
        "pergunta" => "Por que não consigo acessar a página Funcionários?",
        "causas" => [
            "A conta utilizada possui perfil Operador.",
            "A sessão pode ter expirado.",
            "O acesso administrativo está sendo bloqueado pelo sistema."
        ],
        "solucao" => [
            "Confira se sua conta está identificada como Supervisor.",
            "Se a sessão expirou, entre novamente no sistema.",
            "Se você possui perfil Supervisor e continua sem acesso, solicite ao administrador que verifique as permissões."
        ]
    ],
    [
        "pergunta" => "Por que um funcionário não aparece na lista?",
        "causas" => [
            "O funcionário pode não estar cadastrado.",
            "O termo utilizado na pesquisa pode estar incorreto.",
            "Pode existir algum problema na consulta ao banco de dados."
        ],
        "solucao" => [
            "Confira se o nome foi digitado corretamente.",
            "Experimente pesquisar utilizando apenas parte do nome.",
            "Verifique se o cadastro foi realizado.",
            "Se o problema continuar, solicite ao administrador que verifique os registros."
        ]
    ],
    [
        "pergunta" => "Por que não consigo promover um Operador?",
        "causas" => [
            "O usuário selecionado pode não estar cadastrado corretamente.",
            "A operação pode não ter sido concluída.",
            "Pode existir uma falha na atualização do banco de dados."
        ],
        "solucao" => [
            "Confira se o funcionário selecionado possui perfil Operador.",
            "Verifique se o sistema apresentou uma mensagem de confirmação.",
            "Atualize a página e confira se o perfil foi alterado.",
            "Se continuar sem funcionar, solicite ao administrador que verifique o erro."
        ]
    ],
    [
        "pergunta" => "Por que não consigo rebaixar um Supervisor?",
        "causas" => [
            "O sistema impede a remoção do perfil do último Supervisor.",
            "O usuário selecionado pode possuir alguma restrição administrativa.",
            "A operação pode ter apresentado uma falha."
        ],
        "solucao" => [
            "Confira quantos Supervisores existem no sistema.",
            "Verifique se a alteração não deixará o sistema sem Supervisor.",
            "Confira a mensagem apresentada pelo sistema.",
            "Se necessário, solicite ao administrador que verifique a operação."
        ]
    ],
    [
        "pergunta" => "Por que não consigo excluir um funcionário?",
        "causas" => [
            "O funcionário pode possuir histórico de planilhas.",
            "O usuário pode ser a conta administrativa principal.",
            "A exclusão pode deixar o sistema sem Supervisor.",
            "A operação pode não atender às regras de segurança."
        ],
        "solucao" => [
            "Confira se o funcionário possui registros relacionados.",
            "Verifique se o usuário é a conta administrativa principal.",
            "Confira se existe outro Supervisor ativo.",
            "Respeite as proteções do sistema e solicite ao administrador uma avaliação quando necessário."
        ]
    ],
    [
        "pergunta" => "Por que a alteração de perfil não aparece?",
        "causas" => [
            "A operação pode não ter sido concluída.",
            "A página pode estar exibindo informações antigas.",
            "Pode ter ocorrido uma falha na atualização do banco de dados."
        ],
        "solucao" => [
            "Atualize a página Funcionários.",
            "Confira novamente o perfil do usuário.",
            "Verifique se o sistema apresentou uma mensagem de sucesso ou erro.",
            "Se a alteração não aparecer, solicite ao administrador que verifique o banco de dados."
        ]
    ],
    [
        "pergunta" => "Por que os dados de um funcionário estão incorretos?",
        "causas" => [
            "As informações podem ter sido preenchidas incorretamente no cadastro.",
            "Pode existir uma divergência entre os dados exibidos e os armazenados.",
            "A consulta pode estar retornando informações incompletas."
        ],
        "solucao" => [
            "Confira os dados apresentados na página.",
            "Verifique as informações cadastradas.",
            "Se não existir uma opção de edição disponível, solicite ao administrador que faça a verificação."
        ]
    ],
    [
        "pergunta" => "Por que a página Funcionários apresenta erro?",
        "causas" => [
            "Pode existir um erro no código PHP.",
            "A conexão com o banco de dados pode ter falhado.",
            "A consulta de funcionários pode estar utilizando uma coluna inexistente.",
            "A sessão do usuário pode ter expirado."
        ],
        "solucao" => [
            "Atualize a página e verifique se o problema continua.",
            "Entre novamente no sistema caso sua sessão tenha expirado.",
            "Se aparecer uma mensagem de erro, registre o texto apresentado.",
            "Solicite ao administrador que verifique o código PHP e a estrutura da tabela funcionario."
        ]
    ],
    [
        "pergunta" => "Por que não consigo excluir minha própria conta?",
        "causas" => [
            "O sistema possui uma proteção para impedir a exclusão da conta utilizada na sessão.",
            "A operação pode comprometer o acesso administrativo."
        ],
        "solucao" => [
            "Confira se o usuário selecionado é sua própria conta.",
            "Utilize outra conta administrativa autorizada quando uma operação administrativa for necessária.",
            "Não tente contornar as proteções de segurança do sistema."
        ]
    ],
    [
        "pergunta" => "Por que a conta administrativa principal não pode ser alterada?",
        "causas" => [
            "A conta administrativa principal possui proteções especiais.",
            "O sistema impede determinadas alterações de perfil e exclusões para preservar a administração."
        ],
        "solucao" => [
            "Confira se o usuário selecionado é admin@sigep.com.",
            "Respeite as proteções administrativas existentes.",
            "Se houver necessidade de uma alteração excepcional, solicite ao responsável pelo sistema."
        ]
    ]
];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajuda - Funcionários | SIGEP-EPI</title>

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

                <a href="usuarios.php">
                    <span class="icone-menu">♙</span>
                    <span>Funcionários</span>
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

                    <h2>Ajuda - Funcionários</h2>

                    <p>
                        Orientações para consultar usuários e administrar permissões.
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

                <div class="boas-vindas-icone">♙</div>

                <div>

                    <h2>Como gerenciar funcionários?</h2>

                    <p>
                        Aprenda a consultar usuários cadastrados,
                        administrar permissões e realizar o gerenciamento
                        de funcionários no SIGEP-EPI.
                    </p>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">1. Para que serve a página Funcionários?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            A página Funcionários permite que o Supervisor
                            gerencie os usuários cadastrados no sistema.
                        </p>

                        <p>
                            Nela é possível consultar informações dos usuários,
                            acompanhar seus perfis de acesso e realizar
                            operações administrativas permitidas.
                        </p>

                        <p>
                            Essa funcionalidade é exclusiva dos usuários
                            com perfil Supervisor.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">2. Como consultar funcionários?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">1</div>

                        <div class="card-informacoes">
                            <h3>Acesse Funcionários</h3>

                            <p>
                                Selecione a opção Funcionários no menu lateral.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">2</div>

                        <div class="card-informacoes">
                            <h3>Visualize os usuários</h3>

                            <p>
                                Consulte a lista de funcionários cadastrados.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">3</div>

                        <div class="card-informacoes">
                            <h3>Confira as informações</h3>

                            <p>
                                Observe os dados e o perfil de acesso
                                de cada funcionário.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">4</div>

                        <div class="card-informacoes">
                            <h3>Utilize a pesquisa</h3>

                            <p>
                                Quando disponível, pesquise pelo nome
                                ou informação do funcionário.
                            </p>
                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">3. Perfis de acesso</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">O</div>

                        <div class="card-informacoes">

                            <h3>Operador</h3>

                            <p>
                                Possui acesso às funcionalidades operacionais
                                do sistema, incluindo Produção, Análises,
                                Planilhas, Relatórios e Estoque.
                            </p>

                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">S</div>

                        <div class="card-informacoes">

                            <h3>Supervisor</h3>

                            <p>
                                Possui acesso às funcionalidades de consulta
                                e gerenciamento, incluindo a administração
                                dos funcionários cadastrados.
                            </p>

                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">4. Como alterar permissões?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            O Supervisor pode alterar o perfil de acesso
                            de funcionários conforme as opções disponíveis
                            na página.
                        </p>

                        <ul>

                            <li>
                                <strong>Promover:</strong>
                                altera o perfil de um Operador para Supervisor.
                            </li>

                            <li>
                                <strong>Rebaixar:</strong>
                                altera o perfil de um Supervisor para Operador.
                            </li>

                        </ul>

                        <p>
                            Antes de confirmar uma alteração, confira
                            cuidadosamente o funcionário selecionado
                            e as permissões que serão modificadas.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">5. Como excluir um funcionário?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            Quando a opção estiver disponível, o Supervisor
                            poderá excluir um funcionário cadastrado.
                        </p>

                        <p>
                            Antes de realizar a operação, confira os dados
                            do usuário e certifique-se de que a exclusão
                            é realmente necessária.
                        </p>

                        <p>
                            O sistema possui proteções para impedir
                            determinadas exclusões, como a remoção
                            do último Supervisor ou de usuários com
                            histórico de planilhas.
                        </p>

                        <p>
                            A conta administrativa principal também possui
                            proteção contra exclusão ou alteração indevida
                            de permissões.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">6. Cuidados importantes</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Verifique as permissões</h3>

                            <p>
                                Conceda o perfil Supervisor somente
                                a pessoas que precisam de acesso
                                administrativo.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Confira antes de excluir</h3>

                            <p>
                                Verifique os dados do funcionário antes
                                de confirmar uma exclusão.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Proteja sua conta</h3>

                            <p>
                                Não compartilhe suas credenciais
                                de acesso com outras pessoas.
                            </p>
                        </div>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">7. Problemas comuns</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Página sem acesso</h3>

                            <p>
                                Verifique se sua conta possui o perfil
                                Supervisor.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Funcionário não encontrado</h3>

                            <p>
                                Confira o termo pesquisado e verifique
                                se o usuário está cadastrado.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Alteração não realizada</h3>

                            <p>
                                Confira se a operação é permitida
                                e se as regras de segurança foram atendidas.
                            </p>
                        </div>

                    </div>

                    <div class="card-suporte">

                        <div class="card-icone">!</div>

                        <div class="card-informacoes">
                            <h3>Exclusão bloqueada</h3>

                            <p>
                                O sistema pode impedir a exclusão quando
                                existem registros relacionados ou quando
                                a operação compromete a administração.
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
