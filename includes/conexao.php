<?php
mysqli_report(MYSQLI_REPORT_OFF);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medtec";
$porta = "3307";


$conexao = @mysqli_connect($servername, $username, $password, $dbname, $porta);


if ($conexao) {
    mysqli_set_charset($conexao, "utf8mb4");
}
?>
