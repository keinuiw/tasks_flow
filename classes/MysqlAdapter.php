<?php
namespace App;

require_once 'DatabaseAdapterInterface.php';

class MysqlAdapter implements DatabaseAdapterInterface {
    public function addTask($name, $description, $deadline, $email) { echo "MySQL: Завдання додано"; }
    public function getTasksByStatus($status) { return []; }
    public function updateTaskStatus($id, $status) { echo "MySQL: Статус оновлено"; }
    public function deleteTask($id) { echo "MySQL: Завдання видалено"; }
    public function close() {}
}
?>