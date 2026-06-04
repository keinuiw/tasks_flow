<?php

$host = '127.0.0.1';
$port = 8080;

// Створюємо TCP/IP сокет
$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
socket_set_option($socket, SOL_SOCKET, SO_REUSEADDR, 1);
socket_bind($socket, $host, $port);
socket_listen($socket);

$clients = [$socket];
$users = [];

echo "WebSocket сервер TaskFlow запущено на ws://$host:$port\n";
echo "Очікування підключень...\n";

while (true) {
    $changed = $clients;
    $null = null;
    socket_select($changed, $null, $null, 0, 10);

    // 1. Обробка нових підключень
    if (in_array($socket, $changed)) {
        $socket_new = socket_accept($socket);
        $clients[] = $socket_new;
        
        $header = socket_read($socket_new, 1024);
        perform_handshake($header, $socket_new, $host, $port);
        
        $found_socket = array_search($socket, $changed);
        unset($changed[$found_socket]);
    }

    // 2. Обробка повідомлень
    foreach ($changed as $changed_socket) {
        $bytes = @socket_recv($changed_socket, $buf, 2048, 0);
        
        // Якщо клієнт відключився
        if ($bytes == 0) {
            $idx = array_search($changed_socket, $clients);
            unset($clients[$idx]);
            
            $client_id = spl_object_id($changed_socket);
            unset($users[$client_id]);
            
            socket_close($changed_socket);
            continue;
        }

        // Декодуємо повідомлення
        $received_text = unmask($buf);
        $data = json_decode($received_text);

        if ($data) {
            $client_id = spl_object_id($changed_socket);

            // Реєстрація користувача
            if ($data->type === 'register') {
                $users[$client_id] = $data->my_id;
                echo "Підключився користувач: {$data->my_id}\n";
            } 
            // Приватне повідомлення (тет-а-тет)
            elseif ($data->type === 'message') {
                $response = json_encode([
                    'from_name' => $data->from_name,
                    'date' => date('Y-m-d H:i:s'), 
                    'message' => $data->message
                ]);
                $response_text = mask($response);

                foreach ($clients as $client) {
                    if ($client != $socket) {
                        $cid = spl_object_id($client);
                        
                        // Відправляємо тільки отримувачу та самому собі
                        if (isset($users[$cid]) && ($users[$cid] == $data->to_id || $client == $changed_socket)) {
                            @socket_write($client, $response_text, strlen($response_text));
                        }
                    }
                }
            }
        }
    }
}

// --- НИЗЬКОРІВНЕВІ ФУНКЦІЇ ДЛЯ WEBSOCKET ---

function perform_handshake($receved_header, $client_conn, $host, $port) {
    $headers = array();
    $lines = preg_split("/\r\n/", $receved_header);
    foreach($lines as $line) {
        $line = rtrim($line);
        if(preg_match('/\A(\S+): (.*)\z/', $line, $matches)){
            $headers[$matches[1]] = $matches[2];
        }
    }
    if (!isset($headers['Sec-WebSocket-Key'])) return;
    
    $secKey = $headers['Sec-WebSocket-Key'];
    $secAccept = base64_encode(pack('H*', sha1($secKey . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11')));
    $upgrade  = "HTTP/1.1 101 Web Socket Protocol Handshake\r\n" .
                "Upgrade: websocket\r\n" .
                "Connection: Upgrade\r\n" .
                "WebSocket-Origin: $host\r\n" .
                "WebSocket-Location: ws://$host:$port/websocket/server.php\r\n".
                "Sec-WebSocket-Accept:$secAccept\r\n\r\n";
    socket_write($client_conn, $upgrade, strlen($upgrade));
}

function unmask($text) {
    $length = ord($text[1]) & 127;
    if($length == 126) {
        $masks = substr($text, 4, 4);
        $data = substr($text, 8);
    } elseif($length == 127) {
        $masks = substr($text, 10, 4);
        $data = substr($text, 14);
    } else {
        $masks = substr($text, 2, 4);
        $data = substr($text, 6);
    }
    $text_unmasked = "";
    for ($i = 0; $i < strlen($data); ++$i) {
        $text_unmasked .= $data[$i] ^ $masks[$i%4];
    }
    return $text_unmasked;
}

function mask($text) {
    $b1 = 0x80 | (0x1 & 0x0f);
    $length = strlen($text);
    if($length <= 125)
        $header = pack('CC', $b1, $length);
    elseif($length > 125 && $length < 65536)
        $header = pack('CCn', $b1, 126, $length);
    else
        $header = pack('CCNN', $b1, 127, $length);
    return $header.$text;
}
?>