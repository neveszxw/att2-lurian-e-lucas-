<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit(); }
include('../conexao.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM usuarios WHERE id = $id";
    mysqli_query($conexao, $query);
}
header("Location: listar.php");
?>