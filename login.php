<?php
session_start();
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

$username = trim($_POST["username"]);
$password = $_POST["password"];

$stmt = $conn->prepare("SELECT id, username, password, full_name, role FROM users WHERE username = ? AND is_active = 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 1) {
    $u = $res->fetch_assoc();
    if (password_verify($password, $u["password"])) {
        $_SESSION["user_id"]  = $u["id"];
        $_SESSION["username"] = $u["username"];
        $_SESSION["full_name"] = $u["full_name"];
        $_SESSION["role"]     = $u["role"];
        header("Location: ../index.php");
        exit;
    }
}
echo "Неверный логин или пароль. Проверьте правильность введения логина/пароля или обратитесь к администратору програмного обеспечения. <a href='../login.php'>Назад</a>";
