<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "empresa_agendamento";

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>