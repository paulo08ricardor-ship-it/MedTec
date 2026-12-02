<?php
session_start();
include "includes/conexao.php";

$filtro = isset($_GET["filtro"]) ? trim($_GET["filtro"]) : "";
$msg = isset($_GET["msg"]) ? $_GET["msg"] : "";
$agendamentos = [];

if (isset($_SESSION["usuario_id"]) && $conexao) {
    $usuarioId = (int) $_SESSION["usuario_id"];

    if ($filtro !== "") {
        $sql = "SELECT a.id, a.data_exame, a.horario, a.convenio, a.observacoes, a.status,
                       e.nome AS nome_exame, m.nome AS especialista
                FROM agendamentos a
                INNER JOIN exames e ON a.exame_id = e.id
                INNER JOIN medicos m ON e.medico_id = m.id
                WHERE a.usuario_id = ? AND (e.nome LIKE ? OR m.nome LIKE ?)
                ORDER BY a.data_exame ASC, a.horario ASC";

        $stmt = mysqli_prepare($conexao, $sql);
        $termoLike = "%" . $filtro . "%";
        mysqli_stmt_bind_param($stmt, "iss", $usuarioId, $termoLike, $termoLike);
    } else {
        $sql = "SELECT a.id, a.data_exame, a.horario, a.convenio, a.observacoes, a.status,
                       e.nome AS nome_exame, m.nome AS especialista
                FROM agendamentos a
                INNER JOIN exames e ON a.exame_id = e.id
                INNER JOIN medicos m ON e.medico_id = m.id
                WHERE a.usuario_id = ?
                ORDER BY a.data_exame ASC, a.horario ASC";

        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $usuarioId);
    }

    if ($stmt) {
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        while ($linha = mysqli_fetch_assoc($resultado)) {
            $agendamentos[] = $linha;
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Agendamentos — MeDT&amp;C</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <aside id="barraLateral">
        <div>
            <div class="sidebar-topo">
                <a href="index.php" class="logo-marca">
                    <span class="logo-med">MeD</span><span class="logo-tec">T&amp;C</span>
                </a>
            </div>

            <nav class="menu-lateral">
                <ul>
                    <li><a href="index.php#exames" class="link-menu"><i class="ph ph-stethoscope"></i> Exames Disponíveis</a></li>
                    <li><a href="index.php#equipe" class="link-menu"><i class="ph ph-users-three"></i> Nossa Equipe</a></li>
                    <li><a href="index.php#sobre" class="link-menu"><i class="ph ph-info"></i> Sobre Nós</a></li>
                    <li><a href="index.php#servicos" class="link-menu"><i class="ph ph-first-aid-kit"></i> Nossos Serviços</a></li>
                    <li><a href="listar.php" class="link-menu ativo"><i class="ph ph-calendar-check"></i> Agendamentos</a></li>
                    <li><a href="cadastro.php" class="link-menu"><i class="ph ph-calendar-plus"></i> Novo Agendamento</a></li>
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

    <div class="estrutura-pagina">

        <header class="topo">
            <div class="topo-esquerda">
                <button type="button" id="btnMenu" class="btn-menu" title="Abrir menu">
                    <i class="ph ph-list"></i>
                </button>
                <a href="index.php" class="logo-marca logo-topo">
                    <span class="logo-med">MeD</span><span class="logo-tec">T&amp;C</span>
                </a>
            </div>

            <div class="topo-pesquisa">
                <input type="text" id="campoPesquisa" placeholder="Pesquisar exame, médico ou especialidade...">
                <span class="icone-lupa"><i class="ph ph-magnifying-glass"></i></span>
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

        <main class="conteudo-principal">
            <div class="container-estreito" style="max-width: 1120px;">

                <div class="banner-pagina">
                    <div>
                        <h1><i class="ph ph-calendar-check"></i> Meus Exames Agendados</h1>
                        <p>Consulte, pesquise, altere horários ou cancele seus exames marcados.</p>
                    </div>
                    <a href="cadastro.php" class="btn-login">
                        <i class="ph ph-calendar-plus"></i> Novo Agendamento
                    </a>
                </div>

                <?php if ($msg === "cadastrado"): ?>
                    <div class="alerta alerta-sucesso">
                        <i class="ph ph-check-circle"></i> Exame agendado com sucesso!
                    </div>
                <?php elseif ($msg === "atualizado"): ?>
                    <div class="alerta alerta-sucesso">
                        <i class="ph ph-check-circle"></i> Dados do agendamento atualizados com sucesso!
                    </div>
                <?php elseif ($msg === "excluido"): ?>
                    <div class="alerta alerta-sucesso">
                        <i class="ph ph-check-circle"></i> Agendamento cancelado e removido da sua lista.
                    </div>
                <?php endif; ?>

                <?php if (!isset($_SESSION["usuario_id"])): ?>
                    <section class="card-formulario" style="text-align: center; padding: 42px 24px;">
                        <h2 style="justify-content: center; margin-bottom: 10px;">
                            <i class="ph ph-lock-key icone-titulo"></i> Acesso Restrito ao Paciente
                        </h2>
                        <p class="subtitulo-form">Entre na sua conta para visualizar e gerenciar os seus exames agendados.</p>
                        <a href="login.php" class="btn-agendar">
                            <i class="ph ph-sign-in"></i> Ir para Login / Cadastro
                        </a>
                    </section>
                <?php else: ?>

                    <div class="barra-acoes-lista">
                        <form method="GET" action="listar.php" class="form-busca-tabela">
                            <input
                                type="text"
                                name="filtro"
                                placeholder="Filtrar por exame ou especialista..."
                                value="<?php echo htmlspecialchars($filtro); ?>"
                            >
                            <button type="submit" class="btn-agendar">
                                <i class="ph ph-magnifying-glass"></i> Buscar
                            </button>
                            <?php if ($filtro !== ""): ?>
                                <a href="listar.php" class="btn-saiba-mais">Limpar</a>
                            <?php endif; ?>
                        </form>
                    </div>

                    <?php if (count($agendamentos) === 0): ?>
                        <section class="card-formulario" style="text-align: center; padding: 36px 24px;">
                            <p style="color: var(--cor-subtexto); margin-bottom: 16px;">
                                Nenhum exame agendado encontrado no momento.
                            </p>
                            <a href="cadastro.php" class="btn-agendar">
                                <i class="ph ph-calendar-plus"></i> Marcar Primeiro Exame
                            </a>
                        </section>
                    <?php else: ?>
                        <div class="tabela-responsiva">
                            <table class="tabela-dados">
                                <thead>
                                    <tr>
                                        <th>Exame</th>
                                        <th>Especialista</th>
                                        <th>Data</th>
                                        <th>Horário</th>
                                        <th>Convênio</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($agendamentos as $item): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($item["nome_exame"]); ?></strong>
                                                <?php if (!empty($item["observacoes"])): ?>
                                                    <div style="font-size: 0.8rem; color: var(--cor-subtexto);">
                                                        Obs.: <?php echo htmlspecialchars($item["observacoes"]); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($item["especialista"]); ?></td>
                                            <td><?php echo date("d/m/Y", strtotime($item["data_exame"])); ?></td>
                                            <td><?php echo substr($item["horario"], 0, 5); ?></td>
                                            <td><?php echo htmlspecialchars($item["convenio"]); ?></td>
                                            <td>
                                                <span class="status-badge">
                                                    <?php echo htmlspecialchars($item["status"]); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="acoes-tabela">
                                                    <a href="editar.php?id=<?php echo (int) $item["id"]; ?>" class="btn-editar">
                                                        <i class="ph ph-pencil-simple"></i> Editar
                                                    </a>
                                                    <form
                                                        method="POST"
                                                        action="excluir.php"
                                                        onsubmit="return confirmarExclusao('<?php echo htmlspecialchars(addslashes($item["nome_exame"])); ?>');"
                                                    >
                                                        <input type="hidden" name="id" value="<?php echo (int) $item["id"]; ?>">
                                                        <button type="submit" class="btn-excluir">
                                                            <i class="ph ph-trash"></i> Excluir
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

            </div>
        </main>

        <footer class="rodape">
            MeDT&amp;C Clínica Médica e Diagnósticos &copy; 2026 — Projeto de Tecnologias Computacionais (HTML5, CSS3, JS, PHP e MySQL).
        </footer>

    </div>

    <script src="js/script.js"></script>
</body>
</html>
