<?php
session_start();
include "includes/conexao.php";

// Se ja estiver logado, redireciona para a pagina inicial
if (isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

$mensagemErro = "";
$mensagemSucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$conexao) {
        $mensagemErro = "Banco de dados indisponível. Importe o arquivo banco/banco.sql no phpMyAdmin do XAMPP.";
    } else {
        $acao = isset($_POST["acao"]) ? $_POST["acao"] : "";

        // Processamento de Login
        if ($acao == "login") {
            $email = trim($_POST["email"]);
            $senha = $_POST["senha"];

            if (empty($email) || empty($senha)) {
                $mensagemErro = "Preencha o e-mail e a senha para entrar.";
            } else {
                $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = ?";
                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);
                $resultado = mysqli_stmt_get_result($stmt);

                if ($resultado && mysqli_num_rows($resultado) > 0) {
                    $usuario = mysqli_fetch_assoc($resultado);

                    if (password_verify($senha, $usuario["senha"])) {
                        $_SESSION["usuario_id"] = $usuario["id"];
                        $_SESSION["usuario_nome"] = $usuario["nome"];
                        $_SESSION["usuario_email"] = $usuario["email"];

                        mysqli_stmt_close($stmt);
                        header("Location: index.php");
                        exit;
                    } else {
                        $mensagemErro = "E-mail ou senha incorretos.";
                    }
                } else {
                    $mensagemErro = "E-mail ou senha incorretos.";
                }

                mysqli_stmt_close($stmt);
            }
        }

        // Processamento de Cadastro de Novo Paciente
        if ($acao == "cadastro") {
            $nome = trim($_POST["nome"]);
            $email = trim($_POST["email"]);
            $telefone = trim($_POST["telefone"]);
            $senha = $_POST["senha"];

            if (empty($nome) || empty($email) || empty($senha)) {
                $mensagemErro = "Preencha nome, e-mail e senha para realizar o cadastro.";
            } else {
                // Verifica se o e-mail ja esta cadastrado
                $sqlVerifica = "SELECT id FROM usuarios WHERE email = ?";
                $stmtVerifica = mysqli_prepare($conexao, $sqlVerifica);
                mysqli_stmt_bind_param($stmtVerifica, "s", $email);
                mysqli_stmt_execute($stmtVerifica);
                $resVerifica = mysqli_stmt_get_result($stmtVerifica);

                if (mysqli_num_rows($resVerifica) > 0) {
                    $mensagemErro = "Este endereço de e-mail já possui cadastro.";
                    mysqli_stmt_close($stmtVerifica);
                } else {
                    mysqli_stmt_close($stmtVerifica);

                    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                    $sqlInsere = "INSERT INTO usuarios (nome, email, telefone, senha) VALUES (?, ?, ?, ?)";
                    $stmtInsere = mysqli_prepare($conexao, $sqlInsere);
                    mysqli_stmt_bind_param($stmtInsere, "ssss", $nome, $email, $telefone, $senhaHash);

                    if (mysqli_stmt_execute($stmtInsere)) {
                        $_SESSION["usuario_id"] = mysqli_insert_id($conexao);
                        $_SESSION["usuario_nome"] = $nome;
                        $_SESSION["usuario_email"] = $email;

                        mysqli_stmt_close($stmtInsere);
                        header("Location: index.php");
                        exit;
                    } else {
                        $mensagemErro = "Erro ao cadastrar paciente. Tente novamente.";
                        mysqli_stmt_close($stmtInsere);
                    }
                }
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
    <title>Login e Cadastro — MeDT&amp;C</title>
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
                <a href="index.php" class="btn-login">
                    <i class="ph ph-house"></i> Início
                </a>
            </div>
        </header>

        <main class="conteudo-principal">
            <div class="container-estreito">

                <div class="banner-pagina">
                    <div>
                        <h1><i class="ph ph-user-circle-check"></i> Área do Paciente</h1>
                        <p>Entre na sua conta para acompanhar sua agenda ou cadastre-se gratuitamente.</p>
                    </div>
                </div>

                <?php if ($mensagemErro !== ""): ?>
                    <div class="alerta alerta-erro">
                        <i class="ph ph-warning-circle"></i>
                        <?php echo htmlspecialchars($mensagemErro); ?>
                    </div>
                <?php endif; ?>

                <?php if ($mensagemSucesso !== ""): ?>
                    <div class="alerta alerta-sucesso">
                        <i class="ph ph-check-circle"></i>
                        <?php echo htmlspecialchars($mensagemSucesso); ?>
                    </div>
                <?php endif; ?>

                <div class="grid-autenticacao">

                    <!-- Formulário de Login -->
                    <section class="card-formulario">
                        <h2><i class="ph ph-sign-in icone-titulo"></i> Já sou paciente</h2>
                        <p class="subtitulo-form">Informe seu e-mail e senha cadastrados para acessar sua agenda.</p>

                        <div id="erroLogin" class="alerta alerta-erro erro-js"></div>

                        <form id="formLogin" method="POST" action="login.php">
                            <input type="hidden" name="acao" value="login">

                            <div class="grupo-campo">
                                <label for="login_email">E-mail</label>
                                <input type="email" id="login_email" name="email" placeholder="seuemail@exemplo.com" required>
                            </div>

                            <div class="grupo-campo">
                                <label for="login_senha">Senha</label>
                                <input type="password" id="login_senha" name="senha" placeholder="Digite sua senha" required>
                            </div>

                            <div class="acoes-formulario">
                                <button type="submit" class="btn-agendar">
                                    <i class="ph ph-sign-in"></i> Entrar na Conta
                                </button>
                            </div>
                        </form>
                    </section>

                    <!-- Formulário de Novo Cadastro -->
                    <section class="card-formulario">
                        <h2><i class="ph ph-user-plus icone-titulo"></i> Criar nova conta</h2>
                        <p class="subtitulo-form">Cadastre seus dados rapidamente para marcar exames online.</p>

                        <div id="erroCadastro" class="alerta alerta-erro erro-js"></div>

                        <form id="formCadastroUsuario" method="POST" action="login.php">
                            <input type="hidden" name="acao" value="cadastro">

                            <div class="grupo-campo">
                                <label for="cad_nome">Nome completo</label>
                                <input type="text" id="cad_nome" name="nome" placeholder="Ex.: Ana Beatriz Souza" required>
                            </div>

                            <div class="grupo-campo">
                                <label for="cad_email">E-mail</label>
                                <input type="email" id="cad_email" name="email" placeholder="ana@exemplo.com" required>
                            </div>

                            <div class="grupo-campo">
                                <label for="cad_telefone">Telefone / WhatsApp</label>
                                <input type="tel" id="cad_telefone" name="telefone" placeholder="(21) 99999-0000">
                            </div>

                            <div class="grupo-campo">
                                <label for="cad_senha">Criar senha</label>
                                <input type="password" id="cad_senha" name="senha" placeholder="Mínimo de 4 caracteres" required>
                            </div>

                            <div class="acoes-formulario">
                                <button type="submit" class="btn-login">
                                    <i class="ph ph-check-circle"></i> Cadastrar Paciente
                                </button>
                            </div>
                        </form>
                    </section>

                </div>

            </div>
        </main>

        <footer class="rodape">
            MeDT&amp;C Clínica Médica e Diagnósticos &copy; 2026 — Projeto de Tecnologias Computacionais (HTML5, CSS3, JS, PHP e MySQL).
        </footer>

    </div>

    <script src="js/script.js"></script>
</body>
</html>
