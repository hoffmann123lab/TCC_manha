
<?php

require_once "proteger.php";

$tipoAcesso = $_SESSION["tipo"] ?? "Operador";
$nomeUsuario = $_SESSION["nome_fun"] ?? "Usuário";
$ehSupervisor = $tipoAcesso === "Supervisor";

$duvidas = [
    [
        "pergunta" => "Meu nome aparece incorreto no perfil. O que fazer?",
        "causas" => [
            "O nome pode ter sido informado incorretamente durante o cadastro.",
            "Os dados cadastrados no banco de dados podem estar diferentes dos esperados."
        ],
        "solucao" => [
            "Confira se o nome exibido realmente está incorreto.",
            "Entre em contato com o administrador para verificar o cadastro.",
            "Não tente alterar diretamente os dados do banco de dados."
        ]
    ],
    [
        "pergunta" => "Meu e-mail aparece incorreto ou não aparece.",
        "causas" => [
            "O endereço pode ter sido cadastrado incorretamente.",
            "O cadastro pode estar incompleto.",
            "Pode existir um problema na consulta das informações do perfil."
        ],
        "solucao" => [
            "Confira o endereço de e-mail exibido.",
            "Se estiver incorreto, solicite ao administrador a correção do cadastro.",
            "Se o campo estiver vazio, informe ao administrador para verificar os dados."
        ]
    ],
    [
        "pergunta" => "Meu perfil de acesso está incorreto.",
        "causas" => [
            "A conta pode estar cadastrada com um tipo de acesso diferente do esperado.",
            "O perfil pode ter sido alterado por um Supervisor.",
            "Pode existir uma divergência entre a sessão e os dados cadastrados."
        ],
        "solucao" => [
            "Confira se o perfil exibido é Operador ou Supervisor.",
            "Se o perfil estiver incorreto, entre em contato com o administrador.",
            "Saia do sistema e entre novamente para atualizar sua sessão."
        ]
    ],
    [
        "pergunta" => "Não consigo alterar minha senha.",
        "causas" => [
            "A página pode não disponibilizar a funcionalidade de alteração de senha.",
            "Os campos preenchidos podem não atender às validações do sistema.",
            "Pode existir um erro no processamento da solicitação."
        ],
        "solucao" => [
            "Confira se existe uma opção de alteração de senha na página.",
            "Verifique se os campos solicitados foram preenchidos corretamente.",
            "Se a funcionalidade não estiver disponível ou apresentar erro, solicite orientação ao administrador."
        ]
    ],
    [
        "pergunta" => "Minha sessão está expirando ou sou enviado para o login.",
        "causas" => [
            "A sessão pode ter sido encerrada.",
            "O navegador pode estar bloqueando ou removendo informações da sessão.",
            "Pode ter ocorrido uma falha na autenticação."
        ],
        "solucao" => [
            "Acesse novamente o sistema utilizando seu e-mail e senha.",
            "Confira se os cookies do navegador estão habilitados.",
            "Se acontecer repetidamente, informe ao administrador."
        ]
    ],
    [
        "pergunta" => "A página Meu Perfil não abre.",
        "causas" => [
            "O usuário pode não estar autenticado.",
            "O servidor Apache pode estar parado.",
            "Pode existir um erro no código PHP ou na conexão com o banco de dados."
        ],
        "solucao" => [
            "Confira se você está conectado ao sistema.",
            "Se necessário, entre novamente pela página de login.",
            "Se o problema continuar, solicite ao administrador que verifique o servidor e os registros de erro."
        ]
    ],
    [
        "pergunta" => "As informações do perfil não são atualizadas.",
        "causas" => [
            "O navegador pode estar exibindo uma versão armazenada da página.",
            "As informações podem não ter sido atualizadas no banco de dados.",
            "A página pode estar utilizando dados antigos da sessão."
        ],
        "solucao" => [
            "Atualize a página utilizando Ctrl + F5.",
            "Saia do sistema e entre novamente.",
            "Se os dados continuarem incorretos, solicite ao administrador que confira o cadastro."
        ]
    ],
    [
        "pergunta" => "Não consigo acessar determinadas funcionalidades.",
        "causas" => [
            "A funcionalidade pode estar disponível somente para determinado perfil.",
            "O acesso pode ter sido alterado.",
            "Sua sessão pode estar utilizando informações antigas."
        ],
        "solucao" => [
            "Confira seu perfil de acesso na página Meu Perfil.",
            "Verifique se a funcionalidade está disponível para seu tipo de usuário.",
            "Entre novamente no sistema para atualizar a sessão."
        ]
    ]
];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajuda - Meu Perfil | SIGEP-EPI</title>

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

            <header class="topo">

                <div>
                    <span class="subtitulo">CENTRAL DE AJUDA</span>
                    <h2>Ajuda - Meu Perfil</h2>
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

            <div class="voltar-suporte">
                <a href="suporte.php">← Voltar para a Central de Suporte</a>
            </div>

            <section class="boas-vindas">

                <div class="boas-vindas-icone">♙</div>

                <div>
                    <h2>Como utilizar Meu Perfil?</h2>

                    <p>
                        Aprenda a consultar suas informações pessoais,
                        acompanhar seu perfil de acesso e manter
                        sua conta atualizada.
                    </p>
                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">1. Para que serve a página Meu Perfil?</h3>

                <div class="card-suporte">

                    <div class="card-informacoes">

                        <p>
                            A página Meu Perfil permite consultar as
                            informações da conta utilizada para acessar
                            o SIGEP-EPI.
                        </p>

                        <p>
                            Nela ficam disponíveis os dados do usuário
                            e as opções de gerenciamento pessoal
                            disponibilizadas pelo sistema.
                        </p>

                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">2. Como acessar meu perfil?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">
                        <div class="card-icone">1</div>

                        <div class="card-informacoes">
                            <h3>Localize Meu Perfil</h3>

                            <p>
                                Encontre a opção Meu perfil no menu lateral.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">2</div>

                        <div class="card-informacoes">
                            <h3>Acesse a página</h3>

                            <p>
                                Clique na opção para abrir suas informações.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">3</div>

                        <div class="card-informacoes">
                            <h3>Confira seus dados</h3>

                            <p>
                                Verifique as informações apresentadas
                                na sua conta.
                            </p>
                        </div>
                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">3. Quais informações posso consultar?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">
                        <div class="card-icone">♙</div>

                        <div class="card-informacoes">
                            <h3>Nome</h3>

                            <p>
                                Identificação do funcionário cadastrado
                                no sistema.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">✉</div>

                        <div class="card-informacoes">
                            <h3>E-mail</h3>

                            <p>
                                Endereço de e-mail associado à conta.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">♙</div>

                        <div class="card-informacoes">
                            <h3>Perfil de acesso</h3>

                            <p>
                                Indica se a conta possui perfil Operador
                                ou Supervisor.
                            </p>
                        </div>
                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">4. Como alterar minha senha?</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">
                        <div class="card-icone">1</div>

                        <div class="card-informacoes">
                            <h3>Acesse Meu Perfil</h3>

                            <p>
                                Entre na página de informações da sua conta.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">2</div>

                        <div class="card-informacoes">
                            <h3>Localize a opção de senha</h3>

                            <p>
                                Procure a funcionalidade de alteração
                                de senha, caso esteja disponível.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">3</div>

                        <div class="card-informacoes">
                            <h3>Preencha os campos</h3>

                            <p>
                                Informe os dados solicitados pelo sistema
                                para realizar a alteração.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">4</div>

                        <div class="card-informacoes">
                            <h3>Confirme a alteração</h3>

                            <p>
                                Confira as informações e conclua
                                o procedimento.
                            </p>
                        </div>
                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <h3 class="titulo-secao">5. Cuidados com sua conta</h3>

                <div class="grade-suporte">

                    <div class="card-suporte">
                        <div class="card-icone">✓</div>

                        <div class="card-informacoes">
                            <h3>Proteja sua senha</h3>

                            <p>
                                Utilize uma senha segura e não compartilhe
                                suas credenciais.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">✓</div>

                        <div class="card-informacoes">
                            <h3>Confira seus dados</h3>

                            <p>
                                Mantenha suas informações cadastrais
                                corretas e atualizadas.
                            </p>
                        </div>
                    </div>

                    <div class="card-suporte">
                        <div class="card-icone">✓</div>

                        <div class="card-informacoes">
                            <h3>Encerre sua sessão</h3>

                            <p>
                                Utilize a opção Sair ao terminar
                                de utilizar o sistema.
                            </p>
                        </div>
                    </div>

                </div>

            </section>

            <section class="secao-suporte">

                <div class="titulo-secao">

                    <h2>7. Dúvidas e problemas: como resolver?</h2>

                    <p>
                        Pesquise um problema relacionado ao seu perfil,
                        entenda suas possíveis causas e veja como solucioná-lo.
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
