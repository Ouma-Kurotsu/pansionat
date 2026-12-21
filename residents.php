<?php
require_once "../includes/auth_check.php";
require_once "../includes/role_check.php";
require_role(["doctor"]);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заселенные в пансионат</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Заселенные в пансионат</h1>
<p>Добро пожаловать, <?= htmlspecialchars($_SESSION["full_name"]) ?></p>
<p>Здесь будет список постояльцев (только просмотр).</p>
<a href="../auth/logout.php">Выход</a>
</body>
</html>
