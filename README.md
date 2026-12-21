Алгоритм под шиндовс
Установить XAMPP (Apache + MySQL + PHP + phpMyAdmin).

Запустить Apache и MySQL в XAMPP Control Panel.

Открыть http://localhost/phpmyadmin/, создать БД pansionat_db.

Выполнить SQL код указаный ниже.

Скопировать папку проекта в C:\xampp\htdocs\pansionat\.

Открыть http://localhost/pansionat/login.php.

Войти под тестовым пользователем (создан в SQL ниже).


Структура ИС
pansionat/
├── config/
│   └── db.php
├── auth/
│   ├── login.php
│   └── logout.php
├── includes/
│   ├── auth_check.php
│   └── role_check.php
├── admin/
│   ├── index.php          # панель администратора системы
│   └── users.php          # добавление/редактирование пользователей
├── sanatorium/
│   └── checkin.php        # страница «Заселение»
├── doctor/
│   └── residents.php      # страница «Заселенные в пансионат»
├── director/
│   └── index.php          # список страниц + запросы на одобрение
├── assets/
│   └── style.css
├── login.php
└── index.php              # редирект по роли
SQL-код для запуска БД
CREATE DATABASE IF NOT EXISTS pansionat_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pansionat_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    role ENUM('system_admin','sanatorium_admin','doctor','director') NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Тестовые пользователи. Пароль у всех: 123456
-- Хеши сгенерированы password_hash('123456', PASSWORD_DEFAULT)
INSERT INTO users (username, password, full_name, role) VALUES
('sysadmin', 'сделать хеш', 'Администратор системы', 'system_admin'),
('sanadmin', 'сделать хеш', 'Администратор санатория', 'sanatorium_admin'),
('doctor',   'сделать хеш', 'Врач Иванов И.И.', 'doctor'),
('director', 'сделать хеш', 'Руководитель Петров П.П.', 'director');
Чтобы гарантированно войти, нужен хеш:
создайте файл gen_hash.php с содержимым <?php echo password_hash('123456', PASSWORD_DEFAULT); ?>, откройте его в браузере, скопируйте результат и подставьте в INSERT. После этого файл удалите.
