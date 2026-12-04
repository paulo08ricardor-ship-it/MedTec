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
$idAgendamento = isset($_POST["id"]) ? (int) $_POST["id"] : (isset($_GET["id"]) ? (int) $_GET["id"] : 0);

if ($idAgendamento > 0) {
    $sql = "DELETE FROM agendamentos WHERE id = ? AND usuario_id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $idAgendamento, $usuarioId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

mysqli_close($conexao);
header("Location: listar.php?msg=excluido");
exit;
?>
