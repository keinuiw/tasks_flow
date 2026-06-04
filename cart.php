<?php
session_start(); 

require_once 'classes/DatabaseAdapterInterface.php';
require_once 'classes/SqliteAdapter.php';
require_once 'classes/LoggingDbDecorator.php';
require_once 'classes/XmlLogger.php';
require_once 'classes/Counter.php';
require_once 'classes/CartPage.php';

// Використовуємо нові класи з нашого простору імен
use App\SqliteAdapter;
use App\LoggingDbDecorator;
use App\XmlLogger;
use App\CartPage;

// Правильна ініціалізація бази даних з логуванням (Патерни Адаптер + Декоратор)
$logger = new XmlLogger();
$sqliteAdapter = new SqliteAdapter();
$db = new LoggingDbDecorator($sqliteAdapter, $logger);

// Обробка натискання кнопки "Видалити"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_task'])) {
    $taskId = $_POST['task_id'];
    $db->deleteTask($taskId); // Видаляємо запис з БД
    header("Location: cart.php");
    exit();
}

// Отримуємо взяті завдання
$myTasks = $db->getTasksByStatus('taken');
$db->close();

// Рендеримо сторінку
$page = new CartPage("Мої завдання", $myTasks);
$page->render();
?>