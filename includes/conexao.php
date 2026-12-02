<?php
mysqli_report(MYSQLI_REPORT_OFF);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medtec";

// Cria a conexao procedural com o MySQL
$conexao = mysqli_connect($servername, $username, $password, $dbname);

// Ajusta o charset caso a conexao esteja ativa
if ($conexao) {
    mysqli_set_charset($conexao, "utf8mb4");
}
?>
