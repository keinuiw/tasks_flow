<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Приватний чат задачі</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .chat-container { max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px; border-radius: 5px; }
        #chat-box { height: 300px; border: 1px solid #ccc; overflow-y: scroll; padding: 10px; margin-bottom: 15px; background: #f9f9f9; }
        .msg { margin-bottom: 10px; padding: 8px; border-bottom: 1px solid #eee; }
        .date { font-size: 0.8em; color: #888; }
        .sender { font-weight: bold; color: #0056b3; }
        input[type="text"] { padding: 8px; margin-bottom: 10px; width: calc(100% - 20px); }
        button { padding: 10px; width: 100%; background: #0056b3; color: white; border: none; cursor: pointer; }
        button:hover { background: #004494; }
    </style>
</head>
<body>

<div class="chat-container">
    <h2>Чат команди</h2>
    
    <div id="login-section">
        <input type="text" id="myId" placeholder="Ваш ID (напр. dev1)">
        <input type="text" id="myName" placeholder="Ваше ім'я (напр. Розробник)">
        <button onclick="connect()">Підключитися до чату</button>
    </div>
    
    <div id="message-section" style="display:none;">
        <div id="chat-box"></div>
        <input type="text" id="toId" placeholder="Кому відправити (ID, напр. pm1)">
        <input type="text" id="msgText" placeholder="Введіть повідомлення...">
        <button onclick="sendMessage()">Надіслати</button>
    </div>
</div>

<script>
    let conn;

    function connect() {
        let myId = document.getElementById('myId').value;
        let myName = document.getElementById('myName').value;
        
        if (!myId || !myName) {
            alert("Введіть ваш ID та ім'я!");
            return;
        }

        // Підключаємося до нашого сервера
        conn = new WebSocket('ws://127.0.0.1:8080');
        
        conn.onopen = function(e) {
            conn.send(JSON.stringify({ type: 'register', my_id: myId }));
            document.getElementById('login-section').style.display = 'none';
            document.getElementById('message-section').style.display = 'block';
        };

        conn.onmessage = function(e) {
            let data = JSON.parse(e.data);
            let chatBox = document.getElementById('chat-box');
            
            chatBox.innerHTML += `
                <div class="msg">
                    <span class="sender">${data.from_name}</span> 
                    <span class="date">[${data.date}]:</span><br>
                    ${data.message}
                </div>
            `;
            chatBox.scrollTop = chatBox.scrollHeight;
        };

        conn.onerror = function(e) {
            alert("Помилка! Переконайтеся, що файл server.php запущено в консолі.");
        };
    }

    function sendMessage() {
        let toId = document.getElementById('toId').value;
        let myName = document.getElementById('myName').value;
        let msgText = document.getElementById('msgText').value;

        if (!toId || !msgText) return;

        let payload = {
            type: 'message',
            to_id: toId,
            from_name: myName,
            message: msgText
        };

        conn.send(JSON.stringify(payload));
        document.getElementById('msgText').value = ''; 
    }
</script>
</body>
</html>