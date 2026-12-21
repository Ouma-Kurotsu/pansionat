<?php
require_once "includes/auth_check.php";

switch ($_SESSION["role"]) {
    case "system_admin":
        header("Location: admin/index.php"); break;
    case "sanatorium_admin":
        header("Location: sanatorium/checkin.php"); break;
    case "doctor":
        header("Location: doctor/residents.php"); break;
    case "director":
        header("Location: director/index.php"); break;
    default:
        http_response_code(403);
        die("Неизвестная роль.");
}
exit;
