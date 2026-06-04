<?php
namespace App;

class Counter {
    private static $file = 'cache/counter.json';

    public static function tick() {
        if (strpos($_SERVER['REQUEST_URI'], 'favicon.ico') !== false) {
            return; 
        }

        if (!is_dir('cache')) mkdir('cache');

        $data = ['hits' => 0, 'unique_hosts' => 0, 'ips' => []];
        if (file_exists(self::$file)) {
            $data = json_decode(file_get_contents(self::$file), true);
        }

        // Збільшуємо загальну кількість переглядів (хіти)
        $data['hits']++;

        // Перевіряємо унікальних відвідувачів за IP
        $ip = $_SERVER['REMOTE_ADDR'];
        if (!in_array($ip, $data['ips'])) {
            $data['ips'][] = $ip;
            $data['unique_hosts']++;
        }

        file_put_contents(self::$file, json_encode($data));
    }

    public static function getStats() {
        if (file_exists(self::$file)) {
            return json_decode(file_get_contents(self::$file), true);
        }
        return ['hits' => 0, 'unique_hosts' => 0];
    }
}
?>