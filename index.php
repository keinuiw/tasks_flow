<?php
session_start(); 

// Підключаємо всі необхідні файли
require_once 'classes/DatabaseAdapterInterface.php';
require_once 'classes/SqliteAdapter.php'; // Або Database.php, як у вас названо
require_once 'classes/LoggingDbDecorator.php';
require_once 'classes/XmlLogger.php';
require_once 'classes/Page.php';
require_once 'classes/TasksPage.php';
require_once 'classes/CartPage.php';
// --- ДОДАНІ ФАЙЛИ ---
require_once 'classes/AuthPage.php';
require_once 'classes/Controllers/AuthController.php';

require_once 'classes/Counter.php';
// --------------------
require_once 'classes/Controllers/TaskController.php';
require_once 'classes/Controllers/CartController.php';
require_once 'classes/Router.php';

use App\Router;

// Отримуємо єдиний екземпляр Роутера (Singleton)
$router = Router::getInstance();

// Реєструємо маршрути
$router->addRoute('index.php', 'TaskController', 'index');
$router->addRoute('cart.php', 'CartController', 'index');

// --- ДОДАНІ МАРШРУТИ ---
$router->addRoute('login.php', 'AuthController', 'login');
$router->addRoute('logout.php', 'AuthController', 'logout');
$router->addRoute('profile.php', 'AuthController', 'profile');
// -----------------------

// Отримуємо поточний URL і передаємо його Роутеру
$requestUrl = $_SERVER['REQUEST_URI'];
$router->dispatch($requestUrl);
?>