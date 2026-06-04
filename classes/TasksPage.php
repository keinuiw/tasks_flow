<?php
namespace App;

require_once 'Page.php';

class TasksPage extends Page {
    private $tasks;
    private $message;
    private $xmlLogger;

    public function __construct($title, $tasks, $message = "", $xmlLogger = null) {
        parent::__construct($title);
        $this->tasks = $tasks;
        $this->message = $message;
        $this->xmlLogger = $xmlLogger;
    }

    public function renderBody() {
        echo $this->message;
        
        // Отримуємо токен
        $csrfToken = \App\Security::getToken();

        echo "<h3>{$this->t['create_task']}</h3>";
        echo "<form method='POST' action='index.php' style='border:1px solid #ccc; padding:15px; margin-bottom:20px;'>
                <input type='hidden' name='csrf_token' value='{$csrfToken}'>
                
                <label>{$this->t['name']}: <input type='text' name='name' required></label><br><br>
                <label>{$this->t['desc']}: <input type='text' name='description' required></label><br><br>
                <label>{$this->t['email']}: <input type='text' name='email' required placeholder='test@mail.com'></label><br><br>
                <label>{$this->t['deadline']} (dd/mm/yyyy): <input type='text' name='deadline' required placeholder='25/12/2024'></label><br><br>
                <button type='submit' name='create_task'>{$this->t['btn_create']}</button>
              </form>";

        echo "<hr>";
        echo "<h2>Журнал проєкту (XML)</h2>";
        
        // Форма додавання логу
        echo "<form method='POST' action='index.php' style='margin-bottom: 20px;'>
                <label>Ім'я: <input type='text' name='author' required></label>
                <label>Повідомлення: <input type='text' name='log_message' required></label>
                <button type='submit' name='add_log'>Додати запис</button>
              </form>";

        // Виведення HTML-таблиці з XML (через SAX)
        if ($this->xmlLogger) {
            echo $this->xmlLogger->renderLogsAsTable();
        }
        echo "<hr>";

        echo "<h2>{$this->t['available_tasks']}</h2>";
        
        // Передаємо PHP-масив у JavaScript-формат JSON
        $tasksJson = json_encode($this->tasks, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

        // --- ПОЧАТОК VUE.JS КОМПОНЕНТА ---
        echo "
        <script src='https://unpkg.com/vue@3/dist/vue.global.js'></script>

        <div id='vue-app'>
            <input type='text' v-model='searchQuery' placeholder='Живий пошук завдань...' style='width: 100%; padding: 10px; margin-bottom: 20px; font-size: 16px; border: 1px solid #ccc; border-radius: 4px;'>

            <p v-if='filteredTasks.length === 0'>Завдань не знайдено.</p>

            <div class='task-card' v-for='task in filteredTasks' :key='task.id'>
                <p>
                    <strong>{{ task.name }}</strong> 
                    <span :style=\"{ backgroundColor: task.type_label === 'Виправлення помилки' ? 'red' : 'green', color: 'white', padding: '2px 5px', borderRadius: '3px', fontSize: '12px' }\">
                        {{ task.type_label }}
                    </span>
                </p>
                <p>{{ task.description }}</p>
                <p style='font-size: 14px; color: #666;'>
                    Дедлайн: {{ task.deadline }} | Виконавець: {{ task.assignee_email }} <br>
                    <em>Оцінка часу: {{ task.estimated_hours }} год.</em>
                </p>
                
                <form method='POST' action='index.php'>
                    <input type='hidden' name='csrf_token' value='{$csrfToken}'>
                    <input type='hidden' name='task_id' :value='task.id'>
                    <button type='submit' name='take_task'>{$this->t['btn_take']}</button>
                </form>
            </div>
        </div>

        <script>
            const { createApp } = Vue;
            
            createApp({
                data() {
                    return {
                        searchQuery: '', // Стан для пошуку
                        tasks: {$tasksJson} // Наші дані з PHP бекенду
                    }
                },
                computed: {
                    // Реактивна функція фільтрації
                    filteredTasks() {
                        if (this.searchQuery === '') return this.tasks;
                        const query = this.searchQuery.toLowerCase();
                        return this.tasks.filter(task => 
                            task.name.toLowerCase().includes(query) || 
                            task.description.toLowerCase().includes(query)
                        );
                    }
                }
            }).mount('#vue-app');
        </script>
        ";
        // --- КІНЕЦЬ VUE.JS КОМПОНЕНТА ---
    }
}
?>