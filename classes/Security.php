<?php
namespace App;

class Security {
    // Генерація токена безпеки
    public static function getToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // Створюємо надійний випадковий ключ
        }
        return $_SESSION['csrf_token'];
    }

    // Перевірка токена
    public static function verifyToken($token) {
        if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
            return true;
        }
        return false;
    }
}
?>