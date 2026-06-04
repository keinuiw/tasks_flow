<?php
namespace App\Controllers;

require_once 'classes/Task.php';
require_once 'classes/Security.php'; // Підключаємо клас безпеки

use App\TaskFactory;
use App\SqliteAdapter;
use App\LoggingDbDecorator;
use App\XmlLogger;
use App\TasksPage;
use App\Security;

class TaskController {
    private $db;
    private $logger;

    public function __construct() {
        $this->logger = new XmlLogger();
        $sqliteAdapter = new SqliteAdapter();
        $this->db = new LoggingDbDecorator($sqliteAdapter, $this->logger);
    }

    public function index() {
        $message = "";

        // 1. ЗАХИСТ: Перевіряємо CSRF-токен перед створенням завдання
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_task'])) {
            if (!isset($_POST['csrf_token']) || !Security::verifyToken($_POST['csrf_token'])) {
                die("Помилка безпеки: Недійсний CSRF-токен!");
            }

            $name = $_POST['name'];
            $desc = $_POST['description'];
            $email = $_POST['email'];
            $deadline = $_POST['deadline'];

            $isEmailValid = preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email);
            if ($isEmailValid) {
                $this->db->addTask($name, $desc, $deadline, $email);
                
                // Очищаємо кеш після додавання нового завдання, щоб воно відразу з'явилося!
                if (file_exists('cache/tasks.json')) unlink('cache/tasks.json');
                
                header("Location: index.php");
                exit();
            } else {
                $message = "<div style='color:red;'>Помилка валідації e-mail!</div>";
            }
        }

        // Обробка "Взяти в роботу"
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['take_task'])) {
            $taskId = $_POST['task_id'];
            $this->db->updateTaskStatus($taskId, 'taken');
            if (file_exists('cache/tasks.json')) unlink('cache/tasks.json'); // Очищаємо кеш
            header("Location: index.php");
            exit();
        }

        // 2. КЕШУВАННЯ РЕЗУЛЬТАТІВ
        $cacheFile = 'cache/tasks.json';
        $cacheLifeTime = 60; // Кеш живе 60 секунд
        $availableTasks = [];

        // Створюємо папку кешу, якщо її немає
        if (!is_dir('cache')) mkdir('cache');

        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheLifeTime) {
            // ЧИТАЄМО З КЕШУ (Без запиту до БД!)
            $availableTasks = json_decode(file_get_contents($cacheFile), true);
            $message .= "<div style='color:blue; font-size:12px;'>*Дані завантажено з кешу</div>";
        } else {
            // ЧИТАЄМО З БАЗИ ДАНИХ
            $rawTasks = $this->db->getTasksByStatus('available');
            
            // Використовуємо Фабрику та Стратегію
            foreach ($rawTasks as $taskData) {
                $type = (stripos($taskData['name'], 'помилка') !== false || stripos($taskData['name'], 'bug') !== false) ? 'bug' : 'feature';
                $taskObj = TaskFactory::createTask($type, $taskData['id'], $taskData['name'], $taskData['description']);
                $taskData['type_label'] = $taskObj->getType();
                $taskData['estimated_hours'] = $taskObj->getEstimatedHours(10);
                $availableTasks[] = $taskData;
            }

            // ЗБЕРІГАЄМО В КЕШ
            file_put_contents($cacheFile, json_encode($availableTasks));
        }

        $page = new TasksPage("Дошка завдань", $availableTasks, $message, $this->logger);
        $page->render();
    }
}
?>