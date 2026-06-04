<?php
namespace App;

abstract class Page {
    protected $title;
    protected $lang; // Поточна мова
    public $t;       // Масив зі словником (доступний для спадкоємців)

    public function __construct($title) {
        $this->title = $title;
        $this->initLanguage();
    }

    // Ініціалізація багатомовності та Cookies
    private function initLanguage() {
        // Якщо користувач натиснув перемикач мови (GET-параметр ?lang=en)
        if (isset($_GET['lang']) && in_array($_GET['lang'], ['uk', 'en'])) {
            $this->lang = $_GET['lang'];
            // Зберігаємо вибір у Cookie на 30 днів
            setcookie('lang', $this->lang, time() + (86400 * 30), "/"); 
        } else {
            // Якщо GET немає, беремо з Cookie. Якщо Cookie немає - за замовчуванням 'uk'
            $this->lang = isset($_COOKIE['lang']) ? $_COOKIE['lang'] : 'uk';
        }

        // Підключаємо файл словника
        $langFile = __DIR__ . "/../lang/{$this->lang}.php";
        if (file_exists($langFile)) {
            $this->t = require $langFile;
        } else {
            $this->t = []; 
        }
    }

    // 1. «Шапка» сторінки з перемикачем мов
    public function renderHeader() {
        echo "<!DOCTYPE html>
        <html lang='{$this->lang}'>
        <head>
            <meta charset='UTF-8'>
            <title>{$this->title}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .task-card { border: 1px solid #ccc; padding: 15px; margin-bottom: 10px; border-radius: 5px;}
                nav { margin-bottom: 20px; padding: 10px; background: #f4f4f4; display: flex; justify-content: space-between; align-items: center;}
                nav a { margin-right: 15px; text-decoration: none; color: #333; font-weight: bold;}
                .lang-switch a { padding: 5px 10px; background: #ddd; border-radius: 3px; font-size: 14px;}
                .lang-switch a:hover { background: #ccc; }
            </style>
        </head>
        <body>";

        echo "<nav>
            <div>
                <a href='index.php'>{$this->t['board']}</a>
                <a href='cart.php'>{$this->t['cart']}</a>
            </div>
            <div style='display:flex; align-items:center; gap: 15px;'>";
                
        // Якщо користувач увійшов - показуємо профіль і вихід
        if (isset($_SESSION['user_id'])) {
            echo "<span>Привіт, {$_SESSION['user_name']}</span>
                  <a href='profile.php'>Мій профіль</a>
                  <a href='logout.php'>Вийти</a>";
        } else {
            echo "<a href='login.php'>Увійти</a>";
        }

        echo "  <div class='lang-switch'>
                    <a href='?lang=uk'>UK</a>
                    <a href='?lang=en'>EN</a>
                </div>
            </div>
        </nav>
        <h1>{$this->title}</h1>";
    }

    // 2. Тіло сторінки (абстрактний метод)
    abstract public function renderBody();

    // 3. «Підвал» сторінки
    public function renderFooter() {
        // Реєструємо відвідування
        \App\Counter::tick();
        $stats = \App\Counter::getStats();

        echo "<hr>
              <footer style='text-align: center; color: #888; font-size: 12px; padding: 20px;'>
                 <p>TaskFlow SaaS &copy; 2026. Всі права захищено.</p>
                 <p>Статистика сайту: Переглядів (Хітів): <strong>{$stats['hits']}</strong> | Унікальних відвідувачів: <strong>{$stats['unique_hosts']}</strong></p>
              </footer>
              </body></html>";
    }

    public function render() {
        $this->renderHeader();
        $this->renderBody();
        $this->renderFooter();
    }
}
?>