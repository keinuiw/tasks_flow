<?php
namespace App;

require_once 'DatabaseAdapterInterface.php';
require_once 'XmlLogger.php';

class LoggingDbDecorator implements DatabaseAdapterInterface {
    private $dbAdapter;
    private $logger;

    public function __construct(DatabaseAdapterInterface $dbAdapter, XmlLogger $logger) {
        $this->dbAdapter = $dbAdapter;
        $this->logger = $logger;
    }

    public function addTask($name, $description, $deadline, $email) {
        // Додаємо логіку ПЕРЕД викликом бази даних
        $this->logger->addLog("Система", "Додано нове завдання: {$name} для {$email}");
        
        // Викликаємо реальний метод бази даних
        $this->dbAdapter->addTask($name, $description, $deadline, $email);
    }

    public function getTasksByStatus($status) {
        return $this->dbAdapter->getTasksByStatus($status);
    }

    public function updateTaskStatus($id, $status) {
        $this->logger->addLog("Система", "Змінено статус завдання ID {$id} на '{$status}'");
        $this->dbAdapter->updateTaskStatus($id, $status);
    }

    public function deleteTask($id) {
        $this->logger->addLog("Система", "Видалено завдання ID {$id}");
        $this->dbAdapter->deleteTask($id);
    }

    // --- НОВІ МЕТОДИ АВТОРИЗАЦІЇ ---

    public function registerUser($name, $email, $password) {
        $result = $this->dbAdapter->registerUser($name, $email, $password);
        if ($result) {
            $this->logger->addLog("Система", "Зареєстровано нового користувача: {$email}");
        }
        return $result;
    }

    public function loginUser($email, $password) {
        $user = $this->dbAdapter->loginUser($email, $password);
        if ($user) {
            $this->logger->addLog("Система", "Користувач {$email} увійшов у систему");
        }
        return $user;
    }

    public function updateProfile($id, $name) {
        $this->logger->addLog("Система", "Користувач ID {$id} оновив профіль (нове ім'я: {$name})");
        return $this->dbAdapter->updateProfile($id, $name);
    }

    public function close() {
        $this->dbAdapter->close();
    }
}
?>