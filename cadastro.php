<?php
session_start();
include "includes/conexao.php";

$exameSelecionado = isset($_GET["exame_id"]) ? (int) $_GET["exame_id"] : 0;
$mensagemErro = "";

$listaExames = [
    ["id" => 1, "nome" => "Ecocardiograma", "especialista" => "Dr. Marcos Domingos"],
    ["id" => 2, "nome" => "Exame de Sangue", "especialista" => "Dra. Maria Helena"],
    ["id" => 3, "nome" => "Ultrassonografia", "especialista" => "Dr. Júlio Soares"],
    ["id" => 4, "nome" => "Raio-X", "especialista" => "Dr. Roberto Xavier"],
    ["id" => 5, "nome" => "Ressonância Magnética", "especialista" => "Dra. Renata Magalhães"],
    ["id" => 6, "nome" => "Tomografia", "especialista" => "Dr. Paulo Britto"],
    ["id" => 7, "nome" => "Eletrocardiograma", "especialista" => "Dra. Elisa Cardoso"],
    ["id" => 8, "nome" => "Check-up Pediátrico", "especialista" => "Dr. Fernando Porto"],
    ["id" => 9, "nome" => "Avaliação Clínica Geral", "especialista" => "Dra. Fabiana Moura"]
];

if ($conexao) {
    $res = mysqli_query($conexao, "SELECT id, nome, especialista FROM exames ORDER BY id ASC");
    if ($res && mysqli_num_rows($res) > 0) {
        $listaExames = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $listaExames[] = $row;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION["usuario_id"])) {
        $mensagemErro = "Faça login na sua conta antes de finalizar o agendamento.";
    } elseif (!$conexao) {
        $mensagemErro = "Banco de dados indisponível. Importe o arquivo banco/banco.sql no XAMPP.";
    } else {
        $usuarioId = (int) $_SESSION["usuario_id"];
        $exameId = (int) $_POST["exame_id"];
        $dataExame = $_POST["data_exame"];
        $horario = $_POST["horario"];
        $convenio = trim($_POST["convenio"]);
        $observacoes = trim($_POST["observacoes"]);

        if ($exameId <= 0 || empty($dataExame) || empty($horario)) {
            $mensagemErro = "Preencha o exame, a data e o horário desejado.";
        } else {
            $sql = "INSERT INTO agendamentos (usuario_id, exame_id, data_exame, horario, convenio, observacoes)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "iissss", $usuarioId, $exameId, $dataExame, $horario, $convenio, $observacoes);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: listar.php?msg=cadastrado");
                exit;
            } else {
                $mensagemErro = "Não foi possível salvar o agendamento. Tente novamente.";
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Agendamento — MeDT&amp;C</title>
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
                    <li><a href="listar.php" class="link-menu"><i class="ph ph-calendar-check"></i> Agendamentos</a></li>
                    <li><a href="cadastro.php" class="link-menu ativo"><i class="ph ph-calendar-plus"></i> Novo Agendamento</a></li>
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
            <div class="container-estreito">

                <div class="banner-pagina">
                    <div>
                        <h1><i class="ph ph-calendar-plus"></i> Novo Agendamento de Exame</h1>
                        <p>Escolha o exame, a data e o melhor horário para o seu atendimento na Clínica MeDT&amp;C.</p>
                    </div>
                    <a href="listar.php" class="btn-saiba-mais">
                        <i class="ph ph-list-bullets"></i> Meus Agendamentos
                    </a>
                </div>

                <?php if (!isset($_SESSION["usuario_id"])): ?>
                    <div class="alerta alerta-erro">
                        <i class="ph ph-info"></i>
                        <span>Você ainda não entrou na sua conta. <a href="login.php" style="text-decoration: underline; font-weight: 700;">Clique aqui para fazer Login ou Cadastro</a> antes de confirmar o exame.</span>
                    </div>
                <?php endif; ?>

                <?php if ($mensagemErro !== ""): ?>
                    <div class="alerta alerta-erro">
                        <i class="ph ph-warning-circle"></i>
                        <?php echo htmlspecialchars($mensagemErro); ?>
                    </div>
                <?php endif; ?>

                <section class="card-formulario">
                    <h2><i class="ph ph-clipboard-text icone-titulo"></i> Dados do Agendamento</h2>
                    <p class="subtitulo-form">Preencha os campos abaixo para registrar seu exame no sistema.</p>

                    <div id="erroAgendamento" class="alerta alerta-erro erro-js"></div>

                    <form id="formAgendamento" method="POST" action="cadastro.php">
                        <div class="grupo-campo">
                            <label for="exame_id">Exame e Especialista</label>
                            <select id="exame_id" name="exame_id" required>
                                <option value="">Selecione um exame...</option>
                                <?php foreach ($listaExames as $exame): ?>
                                    <option
                                        value="<?php echo (int) $exame["id"]; ?>"
                                        <?php echo ($exameSelecionado === (int) $exame["id"]) ? "selected" : ""; ?>
                                    >
                                        <?php echo htmlspecialchars($exame["nome"] . " — " . $exame["especialista"]); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="linha-dupla">
                            <div class="grupo-campo">
                                <label for="data_exame">Data do Exame</label>
                                <input type="date" id="data_exame" name="data_exame" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="grupo-campo">
                                <label for="horario">Horário</label>
                                <select id="horario" name="horario" required>
                                    <option value="">Escolha o horário...</option>
                                    <option value="07:30">07:30</option>
                                    <option value="08:30">08:30</option>
                                    <option value="09:30">09:30</option>
                                    <option value="10:30">10:30</option>
                                    <option value="13:30">13:30</option>
                                    <option value="14:30">14:30</option>
                                    <option value="15:30">15:30</option>
                                    <option value="16:30">16:30</option>
                                </select>
                            </div>
                        </div>

                        <div class="grupo-campo">
                            <label for="convenio">Modalidade / Convênio</label>
                            <select id="convenio" name="convenio">
                                <option value="Particular">Particular</option>
                                <option value="Unimed">Unimed</option>
                                <option value="Bradesco Saúde">Bradesco Saúde</option>
                                <option value="SulAmérica">SulAmérica</option>
                                <option value="Amil">Amil</option>
                            </select>
                        </div>

                        <div class="grupo-campo">
                            <label for="observacoes">Observações ou Pedido Médico (opcional)</label>
                            <textarea id="observacoes" name="observacoes" rows="3" placeholder="Informe observações relevantes, alergias ou indicação médica..."></textarea>
                        </div>

                        <div class="acoes-formulario">
                            <button type="submit" class="btn-agendar">
                                <i class="ph ph-check-circle"></i> Confirmar Agendamento
                            </button>
                            <a href="index.php" class="btn-saiba-mais">
                                <i class="ph ph-arrow-left"></i> Voltar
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
