<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player-Coach Chat</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #000428, #004e92);
            color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .chat-container {
            width: 450px;
            max-width: 100%;
            background: #1c1f26;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-header {
            background: #252a34;
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #2c2f38;
        }

        .receiver-select {
            background: #252a34;
            padding: 10px;
            border-bottom: 1px solid #2c2f38;
        }

        .chat-select {
            width: 100%;
            padding: 8px;
            background: #1c1f26;
            color: #f4f4f4;
            border: 1px solid #444;
            border-radius: 5px;
        }

        .chat-box {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            max-height: 400px;
            background: #1c1f26;
        }

        .message {
            max-width: 75%;
            padding: 12px 18px;
            margin-bottom: 15px;
            border-radius: 20px;
            position: relative;
        }

        .player-message {
            background: #4CAF50;
            color: white;
            align-self: flex-start;
        }

        .coach-message {
            background: #007BFF;
            color: white;
            align-self: flex-end;
            margin-left: auto;
        }

        .chat-footer {
            background: #252a34;
            padding: 10px;
            border-top: 1px solid #2c2f38;
        }

        .chat-form {
            display: flex;
            gap: 10px;
        }

        .chat-input {
            flex: 1;
            padding: 12px;
            border: 1px solid #444;
            border-radius: 10px;
            background: #1c1f26;
            color: #f4f4f4;
        }

        .send-btn {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="chat-container">
        <header class="chat-header">
            <h2>Player-Coach Chat</h2>
        </header>


        <div class="receiver-select">
            <select id="receiverSelect" class="chat-select">
                <?php foreach ($data['users'] as $user): ?>
                    <option value="<?php echo $user->userId; ?>"><?php echo $user->email; ?> (<?php echo ucfirst($user->userType); ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>



        <div class="chat-box" id="chatBox">
            <!-- Messages will be dynamically loaded here -->
        </div>

        <footer class="chat-footer">
            <form class="chat-form" id="messageForm">
                <input type="text" class="chat-input" placeholder="Type your message..." required>
                <button type="submit" class="send-btn">Send</button>
            </form>
        </footer>
    </div>

    <style>
        .chat-box {
            display: flex;
            flex-direction: column;
            padding: 20px;
            height: 400px;
            overflow-y: auto;
        }

        .message {
            max-width: 70%;
            margin-bottom: 20px;
            padding: 10px 15px;
            border-radius: 15px;
            position: relative;
        }

        .sent-message {
            background: #4CAF50;
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 5px;
        }

        .received-message {
            background: #007BFF;
            color: white;
            align-self: flex-start;
            border-bottom-left-radius: 5px;
        }

        .message-time {
            font-size: 0.7em;
            opacity: 0.8;
            margin-top: 5px;
            text-align: right;
        }

        .message-sender {
            font-size: 0.8em;
            font-weight: bold;
            margin-bottom: 5px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatBox = document.getElementById('chatBox');
            const messageForm = document.getElementById('messageForm');
            const messageInput = messageForm.querySelector('.chat-input');
            const receiverSelect = document.getElementById('receiverSelect');
            let currentReceiverId = receiverSelect.value;

            function createMessageElement(message, isOwnMessage) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${isOwnMessage ? 'sent-message' : 'received-message'}`;

                const senderDiv = document.createElement('div');
                senderDiv.className = 'message-sender';
                senderDiv.textContent = isOwnMessage ? 'You' : message.sender_name;

                const contentDiv = document.createElement('div');
                contentDiv.className = 'message-content';
                contentDiv.textContent = message.message;

                const timeDiv = document.createElement('div');
                timeDiv.className = 'message-time';
                timeDiv.textContent = new Date(message.timestamp).toLocaleTimeString();

                messageDiv.appendChild(senderDiv);
                messageDiv.appendChild(contentDiv);
                messageDiv.appendChild(timeDiv);

                return messageDiv;
            }

            function loadMessages() {
                fetch(`<?php echo URLROOT; ?>/chat/getMessages?receiver_id=${currentReceiverId}`)
                    .then(response => response.json())
                    .then(messages => {
                        chatBox.innerHTML = '';
                        messages.forEach(message => {
                            const isOwnMessage = message.sender_id === '<?php echo $_SESSION['user_id']; ?>';
                            const messageElement = createMessageElement(message, isOwnMessage);
                            chatBox.appendChild(messageElement);
                        });
                        chatBox.scrollTop = chatBox.scrollHeight;
                    });
            }

            messageForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const message = messageInput.value.trim();
                if (!message) return;

                const formData = new FormData();
                formData.append('sender_id', '<?php echo $_SESSION["user_id"]; ?>');

                formData.append('receiver_id', receiverSelect.value);


                formData.append('message', messageInput.value);
                formData.append('sender_type', '<?php echo $_SESSION["user_role"]; ?>');

                fetch('<?php echo URLROOT; ?>/chat/sendMessage', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: new URLSearchParams(formData)
})

                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            messageInput.value = '';
                            loadMessages();
                        }
                    });
            });

            receiverSelect.addEventListener('change', function() {
                currentReceiverId = this.value;
                loadMessages();
            });

            loadMessages();
            setInterval(loadMessages, 3000);
        });
    </script>

</body>

</html>