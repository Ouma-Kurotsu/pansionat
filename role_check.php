<?php
function require_role($allowed_roles) {
    if (!isset($_SESSION["role"]) || !in_array($_SESSION["role"], $allowed_roles, true)) {
        http_response_code(403);
        die("Доступ запрещён.");
    }
}
?>
