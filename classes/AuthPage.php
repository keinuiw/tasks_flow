<?php
namespace App;

require_once 'Page.php';

class AuthPage extends Page {
    private $message;
    private $isProfile;

    public function __construct($title, $message = "", $isProfile = false) {
        parent::__construct($title);
        $this->message = $message;
        $this->isProfile = $isProfile;
    }

    public function renderBody() {
        echo $this->message;

        if ($this->isProfile) {
            // СТОРІНКА ПРОФІЛЮ (Редагування)
            echo "<h2>Привіт, {$_SESSION['user_name']}!</h2>";
            echo "<p>Ваша роль: {$_SESSION['user_role']}</p>";
            echo "<form method='POST' action='profile.php' style='border:1px solid #ccc; padding:15px; max-width:400px;'>
                    <label>Нове ім'я: <input type='text' name='name' value='{$_SESSION['user_name']}' required></label><br><br>
                    <button type='submit' name='update_profile'>Оновити профіль</button>
                  </form>";
        } else {
            // СТОРІНКА ВХОДУ ТА РЕЄСТРАЦІЇ
            echo "<div style='display: flex; gap: 20px;'>
                <form method='POST' action='login.php' style='border:1px solid #ccc; padding:15px; width:300px;'>
                    <h3>Вхід</h3>
                    <label>E-mail: <input type='email' name='email' required></label><br><br>
                    <label>Пароль: <input type='password' name='password' required></label><br><br>
                    <button type='submit' name='login'>Увійти</button>
                </form>

                <form method='POST' action='login.php' style='border:1px solid #ccc; padding:15px; width:300px;'>
                    <h3>Реєстрація</h3>
                    <label>Ім'я: <input type='text' name='name' required></label><br><br>
                    <label>E-mail: <input type='email' name='email' required></label><br><br>
                    <label>Пароль: <input type='password' name='password' required></label><br><br>
                    <button type='submit' name='register'>Зареєструватися</button>
                </form>
            </div>";
        }
    }
}
?>