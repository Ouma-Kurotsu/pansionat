<?php
require_once "../includes/auth_check.php";
require_once "../includes/role_check.php";
require_role(["sanatorium_admin"]);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заселение</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Заселение</h1>
<p>Добро пожаловать, <?= htmlspecialchars($_SESSION["full_name"]) ?></p>
<div id="rooms">
    <p>Здесь будет сетка комнат. При нажатии на комнату — меню: «Заселить постояльца», «Редактировать карту постояльца», «Удалить» (запрос руководителю).</p>
</div>
<a href="../auth/logout.php">Выход</a>
</body>
</html>
