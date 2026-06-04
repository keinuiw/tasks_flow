<?php
namespace App\Controllers;

use App\SqliteAdapter;
use App\LoggingDbDecorator;
use App\XmlLogger;
use App\AuthPage;

class AuthController {
    private $db;

    public function __construct() {
        $logger = new XmlLogger();
        $adapter = new SqliteAdapter(); // Або Database(), залежно від вашої назви
        $this->db = new LoggingDbDecorator($adapter, $logger);
    }

    public function login() {
        $message = "";

        // Обробка реєстрації
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
            if ($this->db->registerUser($_POST['name'], $_POST['email'], $_POST['password'])) {
                $message = "<div style='color:green;'>Реєстрація успішна! Тепер увійдіть.</div>";
            } else {
                $message = "<div style='color:red;'>Помилка: Такий email вже існує.</div>";
            }
        }

        // Обробка входу
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
            $user = $this->db->loginUser($_POST['email'], $_POST['password']);
            if ($user) {
                // ЗБЕРІГАЄМО ДАНІ В СЕСІЮ
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                header("Location: index.php");
                exit();
            } else {
                $message = "<div style='color:red;'>Невірний email або пароль!</div>";
            }
        }

        $page = new AuthPage("Авторизація", $message);
        $page->render();
    }

    public function profile() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit();
        }
        
        $message = "";
        // Редагування профілю
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
            $this->db->updateProfile($_SESSION['user_id'], $_POST['name']);
            $_SESSION['user_name'] = $_POST['name'];
            $message = "<div style='color:green;'>Профіль оновлено!</div>";
        }

        $page = new AuthPage("Мій профіль", $message, true);
        $page->render();
    }

    public function logout() {
        session_destroy();
        header("Location: login.php");
        exit();
    }
}
?>