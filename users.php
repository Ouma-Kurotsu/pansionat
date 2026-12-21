<?php
require_once "../includes/auth_check.php";
require_once "../includes/role_check.php";
require_role(["system_admin"]);
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $full_name = trim($_POST["full_name"]);
    $role = $_POST["role"];
    $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $password_hash, $full_name, $role);
    $stmt->execute();
    header("Location: users.php");
    exit;
}

$users = $conn->query("SELECT id, username, full_name, role FROM users ORDER BY id");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Пользователи</h1>
<table>
    <tr><th>ID</th><th>Логин</th><th>ФИО</th><th>Роль</th></tr>
    <?php while ($u = $users->fetch_assoc()): ?>
        <tr>
            <td><?= $u["id"] ?></td>
            <td><?= htmlspecialchars($u["username"]) ?></td>
            <td><?= htmlspecialchars($u["full_name"]) ?></td>
            <td><?= htmlspecialchars($u["role"]) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<h2>Добавить пользователя</h2>
<form method="post">
    <input type="text" name="username" placeholder="Логин" required>
    <input type="text" name="full_name" placeholder="ФИО" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <select name="role">
        <option value="system_admin">Администратор системы</option>
        <option value="sanatorium_admin">Администратор санатория</option>
        <option value="doctor">Врач</option>
        <option value="director">Руководитель</option>
    </select>
    <button type="submit">Добавить</button>
</form>
<a href="index.php">Назад</a>
</body>
</html>
