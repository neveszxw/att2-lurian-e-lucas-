<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - TechSolutions</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; display: flex; }
        .sidebar { width: 260px; height: 100vh; background-color: #1e293b; color: white; padding-top: 20px; position: fixed; }
        .sidebar h3 { text-align: center; margin-bottom: 30px; color: #38bdf8; }
        .sidebar a { display: block; color: #cbd5e1; padding: 14px 20px; text-decoration: none; font-size: 16px; transition: 0.2s; }
        .sidebar a:hover { background-color: #334155; color: white; }
        .sidebar a.active { background-color: #0284c7; color: white; }
        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 20px; margin-bottom: 30px; }
        .welcome-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>TechSolutions</h3>
        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="usuarios/listar.php">👥 Usuários</a>
        <a href="tarefas/listar.php">📅 Tarefas</a>
        <a href="logout.php" style="color: #ef4444; margin-top: 50px;">🚪 Sair</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Painel de Controle</h2>
            <span>Usuário logado: <strong><?php echo $_SESSION['usuario_nome']; ?></strong></span>
        </div>

        <div class="welcome-box">
            <h3>Bem-vindo ao sistema de agendamento interno!</h3>
            <p>Utilize o menu lateral para gerenciar os funcionários cadastrados e controlar o fluxo de tarefas e serviços da empresa.</p>
        </div>
    </div>

</body>
</html>