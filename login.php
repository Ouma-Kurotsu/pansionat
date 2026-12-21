<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в систему пансионата</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<form action="auth/login.php" method="post">
    <h2>Вход</h2>
    <label>Введите имя пользователя:
        <input type="text" name="username" required>
    </label>
    <label>Введите ваш пароль:
        <input type="password" name="password" required>
    </label>
    <button type="submit">Вход в систему</button>
</form>
</body>
</html>
