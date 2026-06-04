<?php
namespace App;
use \PDO;
use \PDOException;

require_once 'DatabaseAdapterInterface.php';

class SqliteAdapter implements DatabaseAdapterInterface {
    private $pdo;

    public function __construct($filename = 'pm_tools.db') {
        try {
            $this->pdo = new PDO("sqlite:" . $filename);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->beginTransaction();

            $this->pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                description TEXT NOT NULL,
                status TEXT DEFAULT 'available',
                deadline TEXT,
                assignee_email TEXT
            )");

            // Створення таблиці користувачів
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                role TEXT DEFAULT 'user'
            )");

            $stmt = $this->pdo->query("SELECT COUNT(*) FROM tasks");
            if ($stmt->fetchColumn() == 0) {
                $insertStmt = $this->pdo->prepare("INSERT INTO tasks (name, description, status, deadline, assignee_email) VALUES (:name, :description, 'available', :deadline, :email)");
                
                $tasks = [
                    ['name' => 'Розробити дизайн', 'description' => 'Макет у Figma.', 'deadline' => '15/10/2024', 'email' => 'designer@test.com'],
                    ['name' => 'Налаштувати сервер', 'description' => 'Nginx, PHP.', 'deadline' => '20/10/2024', 'email' => 'admin@test.com']
                ];

                foreach ($tasks as $task) {
                    $insertStmt->execute([
                        ':name' => $task['name'],
                        ':description' => $task['description'],
                        ':deadline' => $task['deadline'],
                        ':email' => $task['email']
                    ]);
                }
            }
            $this->pdo->commit();

        } catch (PDOException $e) {
            if ($this->pdo && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            die("Помилка БД. Неможливо створити базу даних. Код: " . $e->getCode() . ". Деталі: " . $e->getMessage());
        }
    }

    public function addTask($name, $description, $deadline, $email) {
        $stmt = $this->pdo->prepare("INSERT INTO tasks (name, description, status, deadline, assignee_email) VALUES (:name, :desc, 'available', :deadline, :email)");
        $stmt->execute([':name' => $name, ':desc' => $description, ':deadline' => $deadline, ':email' => $email]);
    }

    public function getTasksByStatus($status) {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE status = :status");
        $stmt->execute([':status' => $status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateTaskStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE tasks SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function deleteTask($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function close() {
        $this->pdo = null;
    }

    // Реєстрація з ШИФРУВАННЯМ пароля
    public function registerUser($name, $email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT); // Шифруємо пароль
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, 'user')");
        try {
            $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hash]);
            return true;
        } catch (\PDOException $e) {
            return false; // Email вже існує
        }
    }

    // Авторизація з перевіркою хешу
    public function loginUser($email, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        // Перевіряємо пароль
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // Оновлення профілю
    public function updateProfile($id, $name) {
        $stmt = $this->pdo->prepare("UPDATE users SET name = :name WHERE id = :id");
        $stmt->execute([':name' => $name, ':id' => $id]);
    }
}
?>