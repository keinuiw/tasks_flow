<?php
namespace App;

use DOMDocument;

class XmlLogger {
    private $filename;

    public function __construct($filename = 'project_log.xml') {
        $this->filename = $filename;
    }

    // 1. Використання DOM для створення та запису в XML (аналог гостьової книги)
    public function addLog($author, $message) {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;

        // Перевіряємо, чи існує XML-документ
        if (file_exists($this->filename)) {
            $dom->load($this->filename);
            $root = $dom->documentElement; // Отримуємо кореневий елемент
        } else {
            // Якщо не існує, створюємо кореневий елемент "logs" (замість users)
            $root = $dom->createElement('logs');
            $dom->appendChild($root);
        }

        // Створюємо новий запис
        $logNode = $dom->createElement('log');
        
        $authorNode = $dom->createElement('author', htmlspecialchars($author));
        $messageNode = $dom->createElement('message', htmlspecialchars($message));
        $dateNode = $dom->createElement('date', date('Y-m-d H:i:s'));

        $logNode->appendChild($authorNode);
        $logNode->appendChild($messageNode);
        $logNode->appendChild($dateNode);

        $root->appendChild($logNode);

        // Зберігаємо файл
        $dom->save($this->filename);
    }

    // 2. Використання SAX для читання XML і генерації HTML-таблиці
    public function renderLogsAsTable() {
        if (!file_exists($this->filename)) {
            return "<p>Журнал подій порожній.</p>";
        }

        $html = "<table border='1' cellpadding='5' style='border-collapse: collapse; width: 100%; margin-bottom: 20px;'>
                    <tr style='background-color: #f4f4f4;'>
                        <th>Автор</th>
                        <th>Повідомлення</th>
                        <th>Дата</th>
                    </tr>";

        // Глобальні змінні для SAX-обробників (в PHP SAX складно працює з ООП напряму)
        global $currentTag, $currentLog;
        $currentLog = [];

        // Функція-обробник початкових тегів
        $startElement = function($parser, $name, $attrs) use (&$html, &$currentTag) {
            $currentTag = strtolower($name);
            if ($currentTag == 'log') {
                $html .= "<tr>";
            }
        };

        // Функція-обробник кінцевих тегів
        $endElement = function($parser, $name) use (&$html, &$currentTag) {
            if (strtolower($name) == 'log') {
                $html .= "</tr>";
            }
            $currentTag = "";
        };

        // Функція-обробник текстового вмісту
        $characterData = function($parser, $data) use (&$html, &$currentTag) {
            $data = trim($data);
            if (!empty($data) && in_array($currentTag, ['author', 'message', 'date'])) {
                $html .= "<td>{$data}</td>";
            }
        };

        // Створюємо парсер
        $xmlParser = xml_parser_create();
        
        // Реєструємо функції-обробники
        xml_set_element_handler($xmlParser, $startElement, $endElement);
        xml_set_character_data_handler($xmlParser, $characterData);

        // Запускаємо парсер
        $data = file_get_contents($this->filename);
        if (!xml_parse($xmlParser, $data, true)) {
            $html .= "<tr><td colspan='3'>Помилка XML: " . xml_error_string(xml_get_error_code($xmlParser)) . "</td></tr>";
        }

        $html .= "</table>";

        return $html;
    }
}
?>