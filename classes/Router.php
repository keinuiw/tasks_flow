<?php
namespace App;

class Router {
    private static $instance = null;
    private $routes = [];

    // Приватний конструктор забороняє створення через new
    private function __construct() {}

    // Метод для отримання єдиного екземпляра (Singleton)
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Router();
        }
        return self::$instance;
    }

    // Реєстрація маршруту (URL -> Контролер та Метод)
    public function addRoute($url, $controller, $method) {
        $this->routes[$url] = [
            'controller' => $controller,
            'method' => $method
        ];
    }

    // Виконання маршруту
    public function dispatch($url) {
        // Отримуємо чистий шлях без GET-параметрів
        $path = parse_url($url, PHP_URL_PATH);
        
        // Дістаємо тільки кінцевий файл з URL (наприклад, index.php або cart.php)
        $route = basename($path);
        
        // Якщо шлях закінчується на папку (без .php) або він порожній, перенаправляємо на index.php
        if ($route === '' || $route === '/' || strpos($path, '.php') === false) {
            $route = 'index.php';
        }

        if (array_key_exists($route, $this->routes)) {
            $controllerName = "\\App\\Controllers\\" . $this->routes[$route]['controller'];
            $methodName = $this->routes[$route]['method'];

            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                if (method_exists($controller, $methodName)) {
                    $controller->$methodName();
                } else {
                    die("Метод $methodName не знайдено в контролері $controllerName");
                }
            } else {
                die("Контролер $controllerName не знайдено");
            }
        } else {
            echo "<h2>404 - Сторінку не знайдено</h2>";
            echo "<p>Спроба перейти за маршрутом: <strong>" . htmlspecialchars($route) . "</strong></p>";
        }
    }
}
?>