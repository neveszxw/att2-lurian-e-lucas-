<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit(); }
include('../conexao.php');

$id = $_GET['id'];

if ($_POST) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $query = "UPDATE usuarios SET nome='$nome', email='$email', senha='$senha' WHERE id=$id";
    if (mysqli_query($conexao, $query)) {
        header("Location: listar.php");
    }
}

$query_busca = "SELECT * FROM usuarios WHERE id = $id";
$resultado = mysqli_query($conexao, $query_busca);
$usuario = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
</head>
<body>
    <h2>Editar Usuário</h2>
    <form action="editar.php?id=<?php echo $id; ?>" method="POST">
        <label>Nome:</label> <input type="text" name="nome" value="<?php echo $usuario['nome']; ?>" required><br><br>
        <label>E-mail:</label> <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required><br><br>
        <label>Senha:</label> <input type="password" name="senha" value="<?php echo $usuario['senha']; ?>" required><br><br>
        <button type="submit">Atualizar</button> | <a href="listar.php">Cancelar</a>
    </form>
</body>
</html>