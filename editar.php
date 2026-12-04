<?php
session_start();
include "includes/conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

if (!$conexao) {
    die("Falha na conexão com o banco de dados.");
}

$usuarioId = (int) $_SESSION["usuario_id"];
$idAgendamento = isset($_GET["id"]) ? (int) $_GET["id"] : (isset($_POST["id"]) ? (int) $_POST["id"] : 0);
$mensagemErro = "";

// Carrega os exames disponíveis para o select
$listaExames = [];
$resExames = mysqli_query($conexao, "SELECT e.id, e.nome, m.nome AS especialista FROM exames e INNER JOIN medicos m ON e.medico_id = m.id ORDER BY e.id ASC");
if ($resExames) {
    while ($row = mysqli_fetch_assoc($resExames)) {
        $listaExames[] = $row;
    }
}

// Processa a atualizacao do registro (Update)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exameId = (int) $_POST["exame_id"];
    $dataExame = $_POST["data_exame"];
    $horario = $_POST["horario"];
    $convenio = trim($_POST["convenio"]);
    $status = trim($_POST["status"]);
    $observacoes = trim($_POST["observacoes"]);

    if ($exameId <= 0 || empty($dataExame) || empty($horario)) {
        $mensagemErro = "Preencha todos os campos obrigatórios.";
    } else {
        $sqlUpdate = "UPDATE agendamentos
                      SET exame_id = ?, data_exame = ?, horario = ?, convenio = ?, status = ?, observacoes = ?
                      WHERE id = ? AND usuario_id = ?";
        $stmtUpdate = mysqli_prepare($conexao, $sqlUpdate);
        mysqli_stmt_bind_param(
            $stmtUpdate,
            "isssssii",
            $exameId,
            $dataExame,
            $horario,
            $convenio,
            $status,
            $observacoes,
            $idAgendamento,
            $usuarioId
        );

        if (mysqli_stmt_execute($stmtUpdate)) {
            mysqli_stmt_close($stmtUpdate);
            header("Location: listar.php?msg=atualizado");
            exit;
        } else {
            $mensagemErro = "Erro ao atualizar os dados do agendamento.";
            mysqli_stmt_close($stmtUpdate);
        }
    }
}

// Consulta os dados atuais do agendamento
$sqlBusca = "SELECT id, exame_id, data_exame, horario, convenio, status, observacoes
             FROM agendamentos
             WHERE id = ? AND usuario_id = ?";
$stmtBusca = mysqli_prepare($conexao, $sqlBusca);
mysqli_stmt_bind_param($stmtBusca, "ii", $idAgendamento, $usuarioId);
mysqli_stmt_execute($stmtBusca);
$resBusca = mysqli_stmt_get_result($stmtBusca);
$registro = mysqli_fetch_assoc($resBusca);
mysqli_stmt_close($stmtBusca);

if (!$registro) {
    header("Location: listar.php");
    exit;
}

$horarioAtual = substr($registro["horario"], 0, 5);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Agendamento — MeDT&amp;C</title>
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
                <a href="listar.php" class="badge-usuario">
                    <i class="ph ph-user-circle"></i>
                    <?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?>
                </a>
                <a href="logout.php" class="btn-login">
                    <i class="ph ph-sign-out"></i> Sair
                </a>
            </div>
        </header>

        <main class="conteudo-principal">
            <div class="container-estreito">

                <div class="banner-pagina">
                    <div>
                        <h1><i class="ph ph-pencil-simple"></i> Editar Agendamento</h1>
                        <p>Altere o exame, a data, o horário ou o status do seu agendamento.</p>
                    </div>
                </div>

                <?php if ($mensagemErro !== ""): ?>
                    <div class="alerta alerta-erro">
                        <i class="ph ph-warning-circle"></i>
                        <?php echo htmlspecialchars($mensagemErro); ?>
                    </div>
                <?php endif; ?>

                <section class="card-formulario">
                    <h2><i class="ph ph-clipboard-text icone-titulo"></i> Atualizar Dados</h2>
                    <p class="subtitulo-form">Modifique as informações desejadas e clique em Salvar Alterações.</p>

                    <div id="erroAgendamento" class="alerta alerta-erro erro-js"></div>

                    <form id="formAgendamento" method="POST" action="editar.php">
                        <input type="hidden" name="id" value="<?php echo (int) $registro["id"]; ?>">

                        <div class="grupo-campo">
                            <label for="exame_id">Exame e Especialista</label>
                            <select id="exame_id" name="exame_id" required>
                                <?php foreach ($listaExames as $exame): ?>
                                    <option
                                        value="<?php echo (int) $exame["id"]; ?>"
                                        <?php echo ((int) $registro["exame_id"] === (int) $exame["id"]) ? "selected" : ""; ?>
                                    >
                                        <?php echo htmlspecialchars($exame["nome"] . " — " . $exame["especialista"]); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="linha-dupla">
                            <div class="grupo-campo">
                                <label for="data_exame">Data do Exame</label>
                                <input
                                    type="date"
                                    id="data_exame"
                                    name="data_exame"
                                    value="<?php echo htmlspecialchars($registro["data_exame"]); ?>"
                                    required
                                >
                            </div>

                            <div class="grupo-campo">
                                <label for="horario">Horário</label>
                                <select id="horario" name="horario" required>
                                    <?php
                                    $horarios = ["07:30", "08:30", "09:30", "10:30", "13:30", "14:30", "15:30", "16:30"];
                                    foreach ($horarios as $h):
                                    ?>
                                        <option value="<?php echo $h; ?>" <?php echo ($horarioAtual === $h) ? "selected" : ""; ?>>
                                            <?php echo $h; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="linha-dupla">
                            <div class="grupo-campo">
                                <label for="convenio">Modalidade / Convênio</label>
                                <select id="convenio" name="convenio">
                                    <?php
                                    $convenios = ["Particular", "Unimed", "Bradesco Saúde", "SulAmérica", "Amil"];
                                    foreach ($convenios as $conv):
                                    ?>
                                        <option value="<?php echo $conv; ?>" <?php echo ($registro["convenio"] === $conv) ? "selected" : ""; ?>>
                                            <?php echo $conv; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="grupo-campo">
                                <label for="status">Status</label>
                                <select id="status" name="status">
                                    <?php
                                    $statusLista = ["Agendado", "Confirmado", "Reagendado"];
                                    foreach ($statusLista as $st):
                                    ?>
                                        <option value="<?php echo $st; ?>" <?php echo ($registro["status"] === $st) ? "selected" : ""; ?>>
                                            <?php echo $st; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="grupo-campo">
                            <label for="observacoes">Observações</label>
                            <textarea id="observacoes" name="observacoes" rows="3"><?php echo htmlspecialchars($registro["observacoes"]); ?></textarea>
                        </div>

                        <div class="acoes-formulario">
                            <button type="submit" class="btn-agendar">
                                <i class="ph ph-floppy-disk"></i> Salvar Alterações
                            </button>
                            <a href="listar.php" class="btn-saiba-mais">
                                <i class="ph ph-arrow-left"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </section>

            </div>
        </main>

        <footer class="rodape">
            MeDT&amp;C Clínica Médica e Diagnósticos &copy; 2026 — Projeto de Tecnologias Computacionais (HTML5, CSS3, JS, PHP e MySQL).
        </footer>

    </div>

    <script src="js/script.js"></script>
</body>
</html>
