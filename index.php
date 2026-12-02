<?php
session_start();
include "includes/conexao.php";

$buscaInicial = "";
if (isset($_GET["busca"])) {
    $buscaInicial = trim($_GET["busca"]);
}

// Lista padrao de exames caso o banco ainda nao tenha sido importado no XAMPP
$listaExames = [
    [
        "id" => 1,
        "nome" => "Ecocardiograma",
        "categoria" => "Cardiologia",
        "especialista" => "Dr. Marcos Domingos",
        "icone" => "ph-heartbeat",
        "preparo" => "Não exige jejum. Levar exames cardiológicos anteriores.",
        "descricao" => "Exame de ultrassom do coração que avalia o funcionamento das válvulas e do músculo cardíaco com alta precisão."
    ],
    [
        "id" => 2,
        "nome" => "Exame de Sangue",
        "categoria" => "Hematologia e Análises",
        "especialista" => "Dra. Maria Helena",
        "icone" => "ph-drop",
        "preparo" => "Jejum de 8 a 12 horas conforme solicitação médica.",
        "descricao" => "Hemograma completo, perfil lipídico, glicemia e demais análises laboratoriais com resultado digital rápido."
    ],
    [
        "id" => 3,
        "nome" => "Ultrassonografia",
        "categoria" => "Diagnóstico por Imagem",
        "especialista" => "Dr. Júlio Soares",
        "icone" => "ph-waves",
        "preparo" => "Jejum de 6 horas e bexiga cheia para exames abdominais.",
        "descricao" => "Exame de imagem seguro e indolor em tempo real para avaliação de órgãos internos e tecidos moles."
    ],
    [
        "id" => 4,
        "nome" => "Raio-X",
        "categoria" => "Radiologia",
        "especialista" => "Dr. Roberto Xavier",
        "icone" => "ph-bone",
        "preparo" => "Retirar objetos metálicos da região examinada.",
        "descricao" => "Radiografia digital de baixa radiação para avaliação óssea, torácica e articular com laudo ágil."
    ],
    [
        "id" => 5,
        "nome" => "Ressonância Magnética",
        "categoria" => "Neuroimagem",
        "especialista" => "Dra. Renata Magalhães",
        "icone" => "ph-brain",
        "preparo" => "Não portar metais ou dispositivos eletrônicos durante o exame.",
        "descricao" => "Diagnóstico de altíssima definição por campo magnético para análise detalhada do sistema nervoso, coluna e articulações."
    ],
    [
        "id" => 6,
        "nome" => "Tomografia",
        "categoria" => "Radiologia Avançada",
        "especialista" => "Dr. Paulo Britto",
        "icone" => "ph-scan",
        "preparo" => "Jejum de 4 horas caso haja indicação de contraste.",
        "descricao" => "Tomografia computadorizada multislice para investigação rápida e detalhada de estruturas internas."
    ],
    [
        "id" => 7,
        "nome" => "Eletrocardiograma",
        "categoria" => "Cardiologia",
        "especialista" => "Dra. Elisa Cardoso",
        "icone" => "ph-pulse",
        "preparo" => "Evitar exercícios físicos intensos 30 minutos antes.",
        "descricao" => "Registro rápido da atividade elétrica do coração em repouso para check-ups e avaliações pré-operatórias."
    ],
    [
        "id" => 8,
        "nome" => "Check-up Pediátrico",
        "categoria" => "Pediatria",
        "especialista" => "Dr. Fernando Porto",
        "icone" => "ph-baby",
        "preparo" => "Trazer caderneta de vacinação e exames prévios da criança.",
        "descricao" => "Avaliação clínica completa do crescimento, desenvolvimento infantil e exames preventivos para crianças."
    ],
    [
        "id" => 9,
        "nome" => "Avaliação Clínica Geral",
        "categoria" => "Clínica Médica",
        "especialista" => "Dra. Fabiana Moura",
        "icone" => "ph-stethoscope",
        "preparo" => "Levar lista de medicamentos de uso contínuo, se houver.",
        "descricao" => "Consulta médica abrangente para prevenção, orientação de saúde, solicitação de exames e acompanhamento geral."
    ]
];

// Se o banco estiver conectado, carrega os exames cadastrados no MySQL
if ($conexao) {
    $sqlExames = "SELECT id, nome, categoria, especialista, icone, preparo, descricao FROM exames ORDER BY id ASC";
    $resExames = mysqli_query($conexao, $sqlExames);

    if ($resExames && mysqli_num_rows($resExames) > 0) {
        $listaExames = [];
        while ($linha = mysqli_fetch_assoc($resExames)) {
            $listaExames[] = $linha;
        }
    }
}

// Se o paciente estiver logado e o banco conectado, consulta seus proximos exames
$proximosExames = [];
if (isset($_SESSION["usuario_id"]) && $conexao) {
    $idUsuario = $_SESSION["usuario_id"];
    $sqlAgenda = "SELECT a.id, a.data_exame, a.horario, e.nome AS nome_exame
                  FROM agendamentos a
                  INNER JOIN exames e ON a.exame_id = e.id
                  WHERE a.usuario_id = ?
                  ORDER BY a.data_exame ASC, a.horario ASC
                  LIMIT 4";

    $stmtAgenda = mysqli_prepare($conexao, $sqlAgenda);
    if ($stmtAgenda) {
        mysqli_stmt_bind_param($stmtAgenda, "i", $idUsuario);
        mysqli_stmt_execute($stmtAgenda);
        $resAgenda = mysqli_stmt_get_result($stmtAgenda);

        while ($item = mysqli_fetch_assoc($resAgenda)) {
            $proximosExames[] = $item;
        }
        mysqli_stmt_close($stmtAgenda);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MeDT&amp;C — Clínica Médica e Diagnósticos</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <!-- Barra Lateral Retrátil -->
    <aside id="barraLateral">
        <div>
            <div class="sidebar-topo">
                <a href="index.php" class="logo-marca">
                    <span class="logo-med">MeD</span><span class="logo-tec">T&amp;C</span>
                </a>
            </div>

            <nav class="menu-lateral">
                <ul>
                    <li>
                        <a href="index.php#exames" class="link-menu ativo">
                            <i class="ph ph-stethoscope"></i> Exames Disponíveis
                        </a>
                    </li>
                    <li>
                        <a href="index.php#equipe" class="link-menu">
                            <i class="ph ph-users-three"></i> Nossa Equipe
                        </a>
                    </li>
                    <li>
                        <a href="index.php#sobre" class="link-menu">
                            <i class="ph ph-info"></i> Sobre Nós
                        </a>
                    </li>
                    <li>
                        <a href="index.php#servicos" class="link-menu">
                            <i class="ph ph-first-aid-kit"></i> Nossos Serviços
                        </a>
                    </li>
                    <li>
                        <a href="listar.php" class="link-menu">
                            <i class="ph ph-calendar-check"></i> Agendamentos
                        </a>
                    </li>
                    <li>
                        <a href="cadastro.php" class="link-menu">
                            <i class="ph ph-calendar-plus"></i> Novo Agendamento
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="card-contato-lateral">
            <h4><i class="ph ph-headset"></i> Fale Conosco</h4>
            <ul>
                <li><i class="ph ph-whatsapp-logo"></i> (21) 99999-9999</li>
                <li><i class="ph ph-envelope-simple"></i> contato@medtec.com.br</li>
                <li><i class="ph ph-instagram-logo"></i> @medtec.clinica</li>
            </ul>
        </div>
    </aside>

    <!-- Estrutura Principal -->
    <div class="estrutura-pagina">

        <!-- Cabeçalho Superior -->
        <header class="topo">
            <div class="topo-esquerda">
                <button type="button" id="btnMenu" class="btn-menu" title="Abrir ou fechar menu">
                    <i class="ph ph-list"></i>
                </button>
                <a href="index.php" class="logo-marca logo-topo">
                    <span class="logo-med">MeD</span><span class="logo-tec">T&amp;C</span>
                </a>
            </div>

            <div class="topo-pesquisa">
                <input
                    type="text"
                    id="campoPesquisa"
                    placeholder="Pesquisar exame, médico ou especialidade..."
                    value="<?php echo htmlspecialchars($buscaInicial); ?>"
                >
                <span class="icone-lupa">
                    <i class="ph ph-magnifying-glass"></i>
                </span>
            </div>

            <div class="topo-direita">
                <button type="button" id="btnTema" class="btn-tema" title="Alternar modo claro/escuro">
                    <i id="iconeTema" class="ph ph-moon"></i>
                </button>

                <?php if (isset($_SESSION["usuario_id"])): ?>
                    <a href="listar.php" class="badge-usuario">
                        <i class="ph ph-user-circle"></i>
                        <?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?>
                    </a>
                    <a href="logout.php" class="btn-login">
                        <i class="ph ph-sign-out"></i> Sair
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn-login">
                        <i class="ph ph-sign-in"></i> Login / Cadastro
                    </a>
                <?php endif; ?>
            </div>
        </header>

        <!-- Conteúdo Principal -->
        <main class="conteudo-principal">
            <div class="grid-inicial">

                <!-- Coluna Esquerda: Exames e Seções Institucionais -->
                <div class="coluna-conteudo">

                    <section id="exames">
                        <h2 class="titulo-secao">
                            <i class="ph ph-stethoscope icone-titulo"></i> Exames e Médicos Disponíveis
                        </h2>

                        <div class="lista-exames" id="listaExames">
                            <?php foreach ($listaExames as $exame): ?>
                                <?php
                                $textoBusca = $exame["nome"] . " " . $exame["categoria"] . " " . $exame["especialista"];
                                ?>
                                <article class="card-exame" data-busca="<?php echo htmlspecialchars($textoBusca); ?>">
                                    <div class="exame-info">
                                        <div class="exame-icone">
                                            <i class="ph <?php echo htmlspecialchars($exame["icone"]); ?>"></i>
                                        </div>
                                        <div class="exame-textos">
                                            <h3><?php echo htmlspecialchars($exame["nome"]); ?></h3>
                                            <span><?php echo htmlspecialchars($exame["categoria"]); ?></span>
                                        </div>
                                    </div>

                                    <div class="exame-especialista">
                                        <strong>Especialista:</strong> <?php echo htmlspecialchars($exame["especialista"]); ?>
                                    </div>

                                    <div class="exame-acoes">
                                        <a href="cadastro.php?exame_id=<?php echo (int) $exame["id"]; ?>" class="btn-agendar">
                                            <i class="ph ph-calendar-plus"></i> Agendar
                                        </a>
                                        <button
                                            type="button"
                                            class="btn-saiba-mais"
                                            data-id="<?php echo (int) $exame["id"]; ?>"
                                            data-nome="<?php echo htmlspecialchars($exame["nome"]); ?>"
                                            data-categoria="<?php echo htmlspecialchars($exame["categoria"]); ?>"
                                            data-especialista="<?php echo htmlspecialchars($exame["especialista"]); ?>"
                                            data-preparo="<?php echo htmlspecialchars($exame["preparo"]); ?>"
                                            data-descricao="<?php echo htmlspecialchars($exame["descricao"]); ?>"
                                            onclick="abrirModalExame(this)"
                                        >
                                            <i class="ph ph-info"></i> Saiba mais
                                        </button>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <div id="avisoSemExames" class="aviso-vazio">
                            <i class="ph ph-magnifying-glass"></i> Nenhum exame, especialidade ou médico encontrado para sua busca.
                        </div>
                    </section>

                    <!-- Seção Sobre Nós -->
                    <section id="sobre" class="bloco-secao">
                        <h2 class="titulo-secao">
                            <i class="ph ph-buildings icone-titulo"></i> Sobre Nós
                        </h2>

                        <div class="sobre-grid">
                            <div class="sobre-texto">
                                <p>
                                    A <strong>Clínica MeDT&amp;C</strong> une tecnologia diagnóstica moderna e atendimento humanizado para tornar o agendamento e a realização de exames rápidos, seguros e acessíveis.
                                </p>
                                <p>
                                    Com corpo clínico multidisciplinar e prontuário digital integrado, você acompanha seus horários pela agenda online e recebe atendimento ágil em todas as especialidades.
                                </p>

                                <ul class="lista-diferenciais">
                                    <li><i class="ph ph-check-circle"></i> Equipamentos digitais de alta precisão</li>
                                    <li><i class="ph ph-check-circle"></i> Agendamento online sem filas</li>
                                    <li><i class="ph ph-check-circle"></i> Convênios e atendimento particular</li>
                                    <li><i class="ph ph-check-circle"></i> Equipe especializada e acolhedora</li>
                                </ul>
                            </div>

                            <div class="sobre-imagem">
                                <img src="imagens/ilustracao-clinica.svg" alt="Ilustração institucional da Clínica MeDT&amp;C">
                            </div>
                        </div>
                    </section>

                    <!-- Seção Nossos Serviços -->
                    <section id="servicos" class="bloco-secao">
                        <h2 class="titulo-secao">
                            <i class="ph ph-first-aid-kit icone-titulo"></i> Nossos Serviços
                        </h2>

                        <div class="grid-tres-colunas">
                            <div class="card-interno">
                                <div class="quadrado-icone">
                                    <i class="ph ph-heartbeat"></i>
                                </div>
                                <h3>Cardiologia e Check-up</h3>
                                <p>Ecocardiograma e eletrocardiograma com laudo ágil e acompanhamento preventivo.</p>
                            </div>

                            <div class="card-interno">
                                <div class="quadrado-icone">
                                    <i class="ph ph-scan"></i>
                                </div>
                                <h3>Diagnóstico por Imagem</h3>
                                <p>Ultrassonografia, raio-x digital, tomografia e ressonância magnética de alta definição.</p>
                            </div>

                            <div class="card-interno">
                                <div class="quadrado-icone">
                                    <i class="ph ph-flask"></i>
                                </div>
                                <h3>Análises Laboratoriais</h3>
                                <p>Coleta de sangue confortável com horários flexíveis logo nas primeiras horas da manhã.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Seção Nossa Equipe -->
                    <section id="equipe" class="bloco-secao">
                        <h2 class="titulo-secao">
                            <i class="ph ph-users-three icone-titulo"></i> Nossa Equipe
                        </h2>

                        <div class="grid-tres-colunas">
                            <div class="card-interno">
                                <div class="quadrado-icone">
                                    <i class="ph ph-user-circle"></i>
                                </div>
                                <h3>Dr. Marcos Domingos</h3>
                                <p>Cardiologista — CRM-RJ 52.84910. Especialista em ecocardiografia e prevenção cardiovascular.</p>
                            </div>

                            <div class="card-interno">
                                <div class="quadrado-icone">
                                    <i class="ph ph-user-circle"></i>
                                </div>
                                <h3>Dra. Maria Helena</h3>
                                <p>Patologista Clínica — CRM-RJ 52.71204. Coordenação de análises hematológicas e check-ups.</p>
                            </div>

                            <div class="card-interno">
                                <div class="quadrado-icone">
                                    <i class="ph ph-user-circle"></i>
                                </div>
                                <h3>Dr. Júlio Soares</h3>
                                <p>Radiologista — CRM-RJ 52.90315. Responsável pelo setor de ultrassonografia e imagem.</p>
                            </div>
                        </div>
                    </section>

                </div>

                <!-- Coluna Direita: Sua Agenda e Próximos Exames -->
                <aside class="coluna-agenda">

                    <div class="card-agenda">
                        <h3 class="titulo-agenda">
                            <i class="ph ph-calendar"></i> Sua Agenda
                        </h3>

                        <div class="calendario-navegacao">
                            <button type="button" id="btnMesAnterior" class="btn-cal-nav" title="Mês anterior">
                                <i class="ph ph-caret-left"></i>
                            </button>
                            <span id="mesAnoAtual">Dezembro 2026</span>
                            <button type="button" id="btnProximoMes" class="btn-cal-nav" title="Próximo mês">
                                <i class="ph ph-caret-right"></i>
                            </button>
                        </div>

                        <div class="calendario-semana">
                            <span>D</span>
                            <span>S</span>
                            <span>T</span>
                            <span>Q</span>
                            <span>Q</span>
                            <span>S</span>
                            <span>S</span>
                        </div>

                        <div id="calendarioDias" class="calendario-dias"></div>
                    </div>

                    <?php if (isset($_SESSION["usuario_id"])): ?>
                        <div class="card-aviso-agenda">
                            <h4>Agenda do paciente ativa</h4>
                            <p>Consulte abaixo seus horários ou acesse a página de agendamentos para gerenciar.</p>
                        </div>

                        <div class="card-proximos">
                            <h4><i class="ph ph-clock"></i> Próximos Exames</h4>
                            <?php if (count($proximosExames) > 0): ?>
                                <?php foreach ($proximosExames as $ag): ?>
                                    <div class="item-proximo-exame">
                                        <strong><?php echo htmlspecialchars($ag["nome_exame"]); ?></strong>
                                        <span>
                                            <?php echo date("d/m/Y", strtotime($ag["data_exame"])); ?>
                                            às <?php echo substr($ag["horario"], 0, 5); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>Você ainda não possui exames marcados. <a href="cadastro.php" class="link-destaque">Agendar agora</a>.</p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="card-aviso-agenda">
                            <h4>Agenda disponível após o login</h4>
                            <p>Entre na sua conta para visualizar seus exames marcados.</p>
                        </div>

                        <div class="card-proximos">
                            <h4><i class="ph ph-clock"></i> Próximos Exames</h4>
                            <p>Faça <a href="login.php" class="link-destaque">login</a> para ver seus exames agendados.</p>
                        </div>
                    <?php endif; ?>

                </aside>

            </div>
        </main>

        <!-- Rodapé -->
        <footer class="rodape">
            MeDT&amp;C Clínica Médica e Diagnósticos &copy; 2026 — Projeto de Tecnologias Computacionais (HTML5, CSS3, JS, PHP e MySQL).
        </footer>

    </div>

    <!-- Modal de Detalhes do Exame ("Saiba mais") -->
    <div id="modalExame" class="modal-fundo">
        <div class="modal-caixa">
            <button type="button" class="btn-fechar-modal" onclick="fecharModalExame()" title="Fechar">
                <i class="ph ph-x"></i>
            </button>
            <h3 id="modalTitulo" class="titulo-secao" style="margin-bottom: 4px;">Detalhes do Exame</h3>
            <p id="modalCategoria" style="color: var(--cor-subtexto); font-size: 0.9rem; margin-bottom: 14px;"></p>
            <p id="modalDescricao" style="font-size: 0.95rem;"></p>
            <div id="modalPreparo" class="modal-detalhe-item"></div>

            <div class="acoes-formulario" style="margin-top: 20px;">
                <a id="modalLinkAgendar" href="cadastro.php" class="btn-agendar">
                    <i class="ph ph-calendar-plus"></i> Agendar este exame
                </a>
                <button type="button" class="btn-saiba-mais" onclick="fecharModalExame()">
                    Fechar
                </button>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
