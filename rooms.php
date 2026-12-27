<?php
require_once "../includes/auth_check.php";
require_once "../includes/role_check.php";
require_role(["system_admin"]);
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $number = trim($_POST["number"]);
    $capacity = (int)$_POST["capacity"];
    $description = trim($_POST["description"]);
    $stmt = $conn->prepare("INSERT INTO rooms (number, capacity, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $number, $capacity, $description);
    $stmt->execute();
    header("Location: rooms.php");
    exit;
}

$rooms = $conn->query("SELECT * FROM rooms ORDER BY number");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Комнаты</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Комнаты</h1>
<table>
    <tr><th>ID</th><th>Номер</th><th>Вместимость</th><th>Описание</th></tr>
    <?php while ($r = $rooms->fetch_assoc()): ?>
        <tr>
            <td><?= $r["id"] ?></td>
            <td><?= htmlspecialchars($r["number"]) ?></td>
            <td><?= $r["capacity"] ?></td>
            <td><?= htmlspecialchars($r["description"]) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<h2>Добавить комнату</h2>
<form method="post">
    <input type="text" name="number" placeholder="Номер комнаты" required>
    <input type="number" name="capacity" placeholder="Вместимость" min="1" required>
    <input type="text" name="description" placeholder="Описание">
    <button type="submit">Добавить</button>
</form>
<a href="index.php">Назад</a>
</body>
</html>
