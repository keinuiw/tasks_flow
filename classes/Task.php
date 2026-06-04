<?php
namespace App;

require_once 'EstimationStrategy.php';

// Базовий абстрактний клас завдання
abstract class Task {
    public $id;
    public $name;
    public $description;
    protected $estimationStrategy;

    public function __construct($id, $name, $description, EstimationStrategyInterface $strategy) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->estimationStrategy = $strategy;
    }

    // Делегуємо розрахунок часу патерну Стратегія
    public function getEstimatedHours($baseHours) {
        return $this->estimationStrategy->calculateEstimate($baseHours);
    }

    abstract public function getType();
}

// Конкретний тип: Нова фіча
class FeatureTask extends Task {
    public function getType() { return "Новий функціонал"; }
}

// Конкретний тип: Помилка (Баг)
class BugTask extends Task {
    public function getType() { return "Виправлення помилки"; }
}

// ПАТЕРН ФАБРИКА (Factory)
class TaskFactory {
    public static function createTask($type, $id, $name, $description) {
        if ($type === 'bug') {
            // Для багів автоматично підкидаємо відповідну стратегію
            return new BugTask($id, $name, $description, new BugEstimationStrategy());
        } else {
            // Для звичайних задач - просту стратегію
            return new FeatureTask($id, $name, $description, new SimpleEstimationStrategy());
        }
    }
}
?>