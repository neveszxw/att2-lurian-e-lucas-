<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();


if (!file_exists('conexao.php')) {
    die("Erro crítico: O arquivo 'conexao.php' não foi encontrado na raiz da pasta sistemas!");
}
include('conexao.php');


if (isset($_POST['email']) && isset($_POST['senha'])) {
    
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    
    $query = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha'";
    $resultado = mysqli_query($conexao, $query);

    if (!$resultado) {
        die("Erro na consulta ao banco de dados: " . mysqli_error($conexao));
    }

   
    if (mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        
        
        header("Location: dashboard.php");
        exit();
    } else {
        
        header("Location: login.php?erro=1");
        exit();
    }
} else {
    
    echo "Por favor, faça o login através da página <a href='login.php'>login.php</a>.";
}
?>