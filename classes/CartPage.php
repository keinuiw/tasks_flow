<?php

namespace App;

require_once 'Page.php';

class CartPage extends Page {
    private $myTasks;

    public function __construct($title, $myTasks) {
        parent::__construct($title);
        $this->myTasks = $myTasks;
    }

    public function renderBody() {
        echo "<h2>Мої взяті завдання</h2>";
        
        if (empty($this->myTasks)) {
            echo "<p>Ви ще не взяли жодного завдання. <a href='index.php'>Перейти до списку завдань</a>.</p>";
        } else {
            foreach ($this->myTasks as $task) {
                echo "<div class='task-card'>";
                echo "<p><strong>{$task['name']}</strong>: {$task['description']}</p>";
                // Додаємо форму для видалення завдання
                echo "<form method='POST' action='cart.php'>
                        <input type='hidden' name='task_id' value='{$task['id']}'>
                        <button type='submit' name='delete_task' style='color:red;'>Видалити</button>
                      </form>";
                echo "</div>";
            }
        }
    }
}
?>