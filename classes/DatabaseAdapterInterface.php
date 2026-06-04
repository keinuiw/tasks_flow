<?php
namespace App;

interface DatabaseAdapterInterface {
    public function addTask($name, $description, $deadline, $email);
    public function getTasksByStatus($status);
    public function updateTaskStatus($id, $status);
    public function deleteTask($id);

    public function registerUser($name, $email, $password);
    public function loginUser($email, $password);
    public function updateProfile($id, $name);

    public function close();
}
?>