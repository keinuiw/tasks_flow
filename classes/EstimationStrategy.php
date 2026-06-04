<?php
namespace App;

// Інтерфейс Стратегії
interface EstimationStrategyInterface {
    public function calculateEstimate($baseHours);
}

// Стратегія для звичайних задач (стандартний час)
class SimpleEstimationStrategy implements EstimationStrategyInterface {
    public function calculateEstimate($baseHours) {
        return $baseHours; // Скільки замовили, стільки й робимо
    }
}

// Стратегія для багів (потребує більше часу на пошук причини)
class BugEstimationStrategy implements EstimationStrategyInterface {
    public function calculateEstimate($baseHours) {
        return $baseHours * 1.5; // Додаємо 50% часу на дебагінг
    }
}
?>