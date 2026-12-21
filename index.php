<?php
require_once "../includes/auth_check.php";
require_once "../includes/role_check.php";
require_role(["system_admin"]);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Администратор системы</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Панель администратора системы</h1>
<p>Добро пожаловать, <?= htmlspecialchars($_SESSION["full_name"]) ?></p>
<ul>
    <li><a href="users.php">Управление пользователями и правами</a></li>
    <li><a href="#">Шаблоны (в разработке)</a></li>
    <li><a href="#">Комнаты (в разработке)</a></li>
    <li><a href="../auth/logout.php">Выход</a></li>
</ul>
</body>
</html>
