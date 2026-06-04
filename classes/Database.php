<?php
namespace App;
use \PDO;
use \PDOException;

class Database {
    private $pdo;

    public function __construct($filename = 'pm_tools.db') {
        try {
            // 1. З'єднання за допомогою PDO
            $this->pdo = new PDO("sqlite:" . $filename);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 2. Створення транзакції в конструкторі
            $this->pdo->beginTransaction();

            // Створення таблиці (додали нові поля: deadline, email)
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                description TEXT NOT NULL,
                status TEXT DEFAULT 'available',
                deadline TEXT,
                assignee_email TEXT
            )");

            // Перевіряємо, чи порожня таблиця, щоб заповнити її початковими даними
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM tasks");
            if ($stmt->fetchColumn() == 0) {
                // 3. Повторювані вставки з використанням підготовлених запитів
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
            // Фіксуємо транзакцію (пакет змін)
            $this->pdo->commit();

        } catch (PDOException $e) {
            // Якщо помилка - відкочуємо транзакцію
            if ($this->pdo && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            // 4. Відстеження помилок через PDOException (виводимо повідомлення у браузер)
            die("Помилка БД. Неможливо створити базу даних. Код: " . $e->getCode() . ". Деталі: " . $e->getMessage());
        }
    }

    // Додавання нового завдання (підготовлений запит)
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
    // Закриття з'єднання для PDO
    public function close() {
        $this->pdo = null;
    }
}
?>