<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();


if (!isset($_SESSION['usuario_id'])) { 
    header("Location: ../login.php"); 
    exit(); 
}


if (!file_exists('../conexao.php')) {
    die("Erro crítico: O arquivo 'conexao.php' não foi encontrado na pasta anterior (raiz)!");
}
include('../conexao.php');


$query = "SELECT * FROM usuarios";
$resultado = mysqli_query($conexao, $query);

if (!$resultado) {
    die("Erro na consulta do banco: " . mysqli_error($conexao));
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; display: flex; }
        .sidebar { width: 260px; height: 100vh; background-color: #1e293b; color: white; padding-top: 20px; position: fixed; }
        .sidebar h3 { text-align: center; margin-bottom: 30px; color: #38bdf8; }
        .sidebar a { display: block; color: #cbd5e1; padding: 14px 20px; text-decoration: none; }
        .sidebar a:hover { background-color: #334155; }
        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-add { background-color: #10b981; color: white; padding: 10px 16px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        th, td { padding: 14px 20px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f8fafc; color: #64748b; font-weight: 600; }
        .btn-edit { color: #3b82f6; text-decoration: none; margin-right: 10px; }
        .btn-delete { color: #ef4444; text-decoration: none; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>TechSolutions</h3>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="listar.php" style="background-color: #0284c7; color: white;">👥 Usuários</a>
        <a href="../tarefas/listar.php">📅 Tarefas</a>
        <a href="../logout.php" style="color: #ef4444; margin-top: 50px;">🚪 Sair</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Gerenciamento de Usuários</h2>
            <a href="cadastrar.php" class="btn-add">➕ Novo Usuário</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // O while roda aqui repetindo as linhas da tabela dinamicamente
                while($usuario = mysqli_fetch_assoc($resultado)) { 
                ?>
                <tr>
                    <td><?php echo $usuario['id']; ?></td>
                    <td><?php echo $usuario['nome']; ?></td>
                    <td><?php echo $usuario['email']; ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $usuario['id']; ?>" class="btn-edit">Editar</a>
                        <a href="excluir.php?id=<?php echo $usuario['id']; ?>" class="btn-delete" onclick="return confirm('Excluir usuário?')">Excluir</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>
