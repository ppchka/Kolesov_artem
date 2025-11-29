<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'blog_app');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getDB() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $db = new PDO($dsn, DB_USER, DB_PASS);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $db;
    } catch(PDOException $e) {
        die("Ошибка подключения к БД: " . $e->getMessage());
    }
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
function getCurrentUser() {
    return $_SESSION['user_id'] ?? null;
}
function getUsername() {
    return $_SESSION['username'] ?? 'Гость';
}

function installDatabase() {
    $sql_file = 'blog.sql';
    if (file_exists($sql_file)) {
        $db = getDB();
        $sql = file_get_contents($sql_file);
        $db->exec($sql);
        echo "База данных успешно установлена!";
    } else {
        die("Файл $sql_file не найден");
    }
}


?>