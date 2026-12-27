<?php
require_once "../includes/auth_check.php";
require_once "../includes/role_check.php";
require_role(["system_admin"]);
require_once "../config/db.php";

$edit_id = isset($_GET["edit"]) ? (int)$_GET["edit"] : 0;
$edit = null;

if ($edit_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM exam_templates WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

// Удаление
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "delete") {
    $id = (int)$_POST["id"];
    $stmt = $conn->prepare("DELETE FROM exam_templates WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: templates.php");
    exit;
}

// Создание / обновление
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "save") {
    $fields = ["name","description","complaints","anamnesis_disease","anamnesis_life","physical",
               "diagnosis","main_disease","complications","external_cause","concomitant","additional",
               "diagnosis_reason","prescriptions","interventions","exam_plan","treatment_plan","epicrisis"];
    $data = [];
    foreach ($fields as $f) $data[$f] = $_POST[$f] ?? null;

    if (!empty($_POST["id"])) {
        $id = (int)$_POST["id"];
        $set = implode(",", array_map(fn($f) => "$f = ?", $fields));
        $types = str_repeat("s", count($fields)) . "i";
        $values = array_values($data);
        $values[] = $id;
        $stmt = $conn->prepare("UPDATE exam_templates SET $set WHERE id = ?");
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
    } else {
        $cols = array_merge($fields, ["created_by"]);
        $placeholders = implode(",", array_fill(0, count($cols), "?"));
        $types = str_repeat("s", count($fields)) . "i";
        $values = array_merge(array_values($data), [$_SESSION["user_id"]]);
        $stmt = $conn->prepare("INSERT INTO exam_templates (" . implode(",", $cols) . ") VALUES ($placeholders)");
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
    }
    header("Location: templates.php");
    exit;
}

$templates = $conn->query("SELECT t.*, u.full_name AS creator FROM exam_templates t JOIN users u ON u.id = t.created_by ORDER BY t.name");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Шаблоны осмотров</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Шаблоны осмотров</h1>

<table>
    <tr><th>ID</th><th>Название</th><th>Описание</th><th>Создал</th><th>Действия</th></tr>
    <?php while ($t = $templates->fetch_assoc()): ?>
        <tr>
            <td><?= $t["id"] ?></td>
            <td><?= htmlspecialchars($t["name"]) ?></td>
            <td><?= htmlspecialchars($t["description"] ?? "") ?></td>
            <td><?= htmlspecialchars($t["creator"]) ?></td>
            <td>
                <a href="templates.php?edit=<?= $t["id"] ?>">Редактировать</a>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $t["id"] ?>">
                    <button type="submit" onclick="return confirm('Удалить шаблон?')">Удалить</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<h2><?= $edit ? "Редактировать шаблон" : "Добавить шаблон" ?></h2>
<form method="post">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $edit["id"] ?? "" ?>">

    <label>Название: <input type="text" name="name" value="<?= htmlspecialchars($edit["name"] ?? "") ?>" required></label>
    <label>Описание: <input type="text" name="description" value="<?= htmlspecialchars($edit["description"] ?? "") ?>"></label>
    <label>Жалобы: <textarea name="complaints"><?= htmlspecialchars($edit["complaints"] ?? "") ?></textarea></label>
    <label>Анамнез заболевания: <textarea name="anamnesis_disease"><?= htmlspecialchars($edit["anamnesis_disease"] ?? "") ?></textarea></label>
    <label>Анамнез жизни: <textarea name="anamnesis_life"><?= htmlspecialchars($edit["anamnesis_life"] ?? "") ?></textarea></label>
    <label>Физикальное исследование: <textarea name="physical"><?= htmlspecialchars($edit["physical"] ?? "") ?></textarea></label>
    <label>Диагноз: <textarea name="diagnosis"><?= htmlspecialchars($edit["diagnosis"] ?? "") ?></textarea></label>
    <label>Основное заболевание: <textarea name="main_disease"><?= htmlspecialchars($edit["main_disease"] ?? "") ?></textarea></label>
    <label>Осложнения: <textarea name="complications"><?= htmlspecialchars($edit["complications"] ?? "") ?></textarea></label>
    <label>Внешняя причина: <textarea name="external_cause"><?= htmlspecialchars($edit["external_cause"] ?? "") ?></textarea></label>
    <label>Сопутствующие заболевания: <textarea name="concomitant"><?= htmlspecialchars($edit["concomitant"] ?? "") ?></textarea></label>
    <label>Дополнительные сведения: <textarea name="additional"><?= htmlspecialchars($edit["additional"] ?? "") ?></textarea></label>
    <label>Обоснование диагноза: <textarea name="diagnosis_reason"><?= htmlspecialchars($edit["diagnosis_reason"] ?? "") ?></textarea></label>
    <label>Назначения: <textarea name="prescriptions"><?= htmlspecialchars($edit["prescriptions"] ?? "") ?></textarea></label>
    <label>Выполненные вмешательства: <textarea name="interventions"><?= htmlspecialchars($edit["interventions"] ?? "") ?></textarea></label>
    <label>План обследования: <textarea name="exam_plan"><?= htmlspecialchars($edit["exam_plan"] ?? "") ?></textarea></label>
    <label>План лечения: <textarea name="treatment_plan"><?= htmlspecialchars($edit["treatment_plan"] ?? "") ?></textarea></label>
    <label>Этапный эпикриз: <textarea name="epicrisis"><?= htmlspecialchars($edit["epicrisis"] ?? "") ?></textarea></label>

    <button type="submit">Сохранить</button>
    <?php if ($edit): ?>
        <a href="templates.php">Отмена</a>
    <?php endif; ?>
</form>
<a href="index.php">Назад</a>
</body>
</html>
