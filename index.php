<?php
require_once "../includes/auth_check.php";
require_once "../includes/role_check.php";
require_role(["director"]);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Руководитель</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Панель руководителя</h1>
<p>Добро пожаловать, <?= htmlspecialchars($_SESSION["full_name"]) ?></p>
<ul>
    <li><a href="../admin/index.php">Администрирование (просмотр)</a></li>
    <li><a href="../sanatorium/checkin.php">Заселение (просмотр)</a></li>
    <li><a href="../doctor/residents.php">Заселенные (просмотр)</a></li>
    <li><a href="#">Запросы на одобрение (в разработке)</a></li>
    <li><a href="../auth/logout.php">Выход</a></li>
</ul>
</body>
</html>
