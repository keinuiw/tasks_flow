<?php
namespace App\Controllers;

use App\SqliteAdapter;
use App\LoggingDbDecorator;
use App\XmlLogger;
use App\CartPage;

class CartController {
    private $db;

    public function __construct() {
        $logger = new XmlLogger();
        $sqliteAdapter = new SqliteAdapter();
        $this->db = new LoggingDbDecorator($sqliteAdapter, $logger);
    }

    public function index() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_task'])) {
            $taskId = $_POST['task_id'];
            $this->db->deleteTask($taskId);
            header("Location: cart.php");
            exit();
        }

        $myTasks = $this->db->getTasksByStatus('taken');
        $page = new CartPage("Мої завдання", $myTasks);
        $page->render();
    }
}
?>