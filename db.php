<?php
$servername = "localhost";
$db_user = "root"; //если субэдэха отличается от XAMPP например SQL server для шиндовс стандартный логин будет su и надо будет сменить root на su
$db_pass = ""; // если ставили пароль root — укажите его
$db_name = "pansionat_db";

$conn = new mysqli($servername, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
