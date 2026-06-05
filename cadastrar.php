<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit(); }
include('../conexao.php');

if ($_POST) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $query = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')";
    if (mysqli_query($conexao, $query)) {
        header("Location: listar.php");
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; display: flex; }
        .sidebar { width: 260px; height: 100vh; background-color: #1e293b; color: white; padding-top: 20px; position: fixed; }
        .sidebar h3 { text-align: center; margin-bottom: 30px; color: #38bdf8; }
        .sidebar a { display: block; color: #cbd5e1; padding: 14px 20px; text-decoration: none; }
        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        .form-card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 500px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; color: #475569; font-weight: 600; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background-color: #3b82f6; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-cancel { color: #64748b; text-decoration: none; margin-left: 15px; font-size: 14px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>TechSolutions</h3>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="listar.php" style="background-color: #0284c7; color: white;">👥 Usuários</a>
        <a href="../tarefas/listar.php">📅 Tarefas</a>
    </div>

    <div class="main-content">
        <h2>Cadastrar Novo Usuário</h2>
        
        <div class="form-card">
            <form action="cadastrar.php" method="POST">
                <div class="form-group">
                    <label>Nome Completo</label>
                    <input type="text" name="nome" required>
                </div>
                
                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Senha</label>
                    <input type="password" name="senha" required>
                </div>
                
                <button type="submit" class="btn-save">Salvar</button>
                <a href="listar.php" class="btn-cancel">Cancelar</a>
            </form>
        </div>
    </div>

</body>
</html>