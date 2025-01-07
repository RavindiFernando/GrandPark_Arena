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
            padding: 20px;
            background: #1a1f2c;
            color: #f4f4f4;
            height: 100vh;
        }

        .chat-container {
            display: flex;
            width: 85%;
            height: 80vh;
            margin: 0 auto;
            background: #242a38;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
            margin-top: 20px;
        }

        .sidebar {
            width: 35%;
            background: #2c3344;
            border-right: 1px solid #3a4156;
            display: flex;
            flex-direction: column;
        }

        .search-container {
            padding: 15px;
            background: #2c3344;
            border-bottom: 1px solid #3a4156;
        }

        .search-input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 20px;
            background: #343b4f;
            color: #fff;
            font-size: 14px;
        }

        .search-input:focus {
            outline: none;
            background: #3f4760;
        }

        .chat-list {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
        }

        .chat-list-item {
            padding: 15px 20px;
            margin: 5px 0;
            border-radius: 12px;
            background: #343b4f;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .chat-list-item:hover {
            background: #3f4760;
            transform: translateX(5px);
        }

        .chat-list-item.active {
            background: #4a5472;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: #566083;
            border-radius: 50%;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
            color: white;
        }

        .chat-main {
            width: 65%;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            padding: 20px;
            background: #2c3344;
            border-bottom: 1px solid #3a4156;
        }

        .chat-header h3 {
            margin: 0;
            font-size: 1.2rem;
            color: #fff;
        }

        .chat-box {
            flex: 1;
            padding: 20px;
            background: #242a38;
            overflow-y: auto;
        }

        .message {
            max-width: 75%;
            margin: 15px 0;
            padding: 12px 20px;
            border-radius: 18px;
        }

        .sent-message {
            background: #4CAF50;
            margin-left: auto;
            border-bottom-right-radius: 5px;
            color: white;
        }

        .received-message {
            background: #3a4156;
            margin-right: auto;
            border-bottom-left-radius: 5px;
            color: white;
        }

        .chat-form {
            padding: 20px;
            background: #2c3344;
            display: flex;
            gap: 15px;
        }

        .chat-input {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 25px;
            background: #343b4f;
            color: #fff;
            font-size: 15px;
        }

        .chat-input:focus {
            outline: none;
            background: #3f4760;
        }

        .send-btn {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .send-btn:hover {
            background: #45a049;
            transform: scale(1.05);
        }

        .message-time {
            font-size: 0.75rem;
            opacity: 0.8;
            margin-top: 5px;
        }

        .message-status {
            font-size: 0.7rem;
            color: #fff;
            margin-top: 4px;
            text-align: right;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #242a38;
        }

        ::-webkit-scrollbar-thumb {
            background: #3a4156;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #4a5472;
        }
    </style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="chat-container">
        <div class="sidebar">
            <div class="search-container">
                <input type="text" id="searchInput" class="search-input" placeholder="Search...">
            </div>
            <div class="chat-list">
                <?php foreach ($data['users'] as $user): ?>
                    <div class="chat-list-item" data-id="<?php echo isset($user->playerId) ? $user->playerId : $user->userId; ?>">
                        <div class="user-avatar">
                            <?php
                            if ($_SESSION['user_role'] === 'Coach') {
                                echo substr($user->firstName ?? '', 0, 1);
                            } else {
                                echo substr($user->name ?? '', 0, 1);
                            }
                            ?>
                        </div>
                        <span class="user-name">
                            <?php
                            if ($_SESSION['user_role'] === 'Coach') {
                                echo isset($user->firstName) ? $user->firstName . ' ' . $user->lastName : '';
                            } else {
                                echo $user->name ?? '';
                            }
                            ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>

        <div class="chat-main">
            <div class="chat-header">
                <h3 id="selected-user-name">Select a chat to start messaging</h3>
            </div>
            <div class="chat-box" id="chatBox"></div>
            <form class="chat-form" id="messageForm">
                <input type="text" class="chat-input" placeholder="Type your message..." required disabled>
                <button type="submit" class="send-btn">Send</button>
            </form>
        </div>
    </div>

    <script>
        function loadChattedUsers() {
            fetch(`<?php echo URLROOT; ?>/chat/getChattedUsers`)
                .then(response => response.json())
                .then(users => {
                    updateChatList(users);
                });
        }

        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();

            if (searchTerm.length > 0) {
                fetch(`<?php echo URLROOT; ?>/chat/searchCoaches?term=${searchTerm}`)
                    .then(response => response.json())
                    .then(coaches => updateChatList(coaches));
            } else {
                loadChattedUsers();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const chatBox = document.getElementById('chatBox');
            const messageForm = document.getElementById('messageForm');
            const messageInput = messageForm.querySelector('.chat-input');
            const selectedUserName = document.getElementById('selected-user-name');
            let currentReceiverId = null;

            function handleChatSelection(item) {
                document.querySelectorAll('.chat-list-item').forEach(i => {
                    i.classList.remove('active');
                });
                item.classList.add('active');
                currentReceiverId = item.getAttribute('data-id');
                selectedUserName.textContent = item.querySelector('.user-name').textContent;
                messageInput.disabled = false;
                loadMessages();
            }


            function createMessageElement(message, isOwnMessage) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${isOwnMessage ? 'sent-message' : 'received-message'}`;

    const contentDiv = document.createElement('div');
    contentDiv.className = 'message-content';
    contentDiv.textContent = message.message;

    const timeDiv = document.createElement('div');
    timeDiv.className = 'message-time';
    timeDiv.textContent = new Date(message.timestamp).toLocaleTimeString();

    if (isOwnMessage) {
        const statusDiv = document.createElement('div');
        statusDiv.className = 'message-status';
        // Convert string '1' to number for proper comparison
        statusDiv.textContent = parseInt(message.is_read) === 1 ? 'Read' : 'Unread';
        messageDiv.appendChild(statusDiv);
    }

    messageDiv.appendChild(contentDiv);
    messageDiv.appendChild(timeDiv);

    return messageDiv;
}



            function loadMessages() {
    if (!currentReceiverId) return;
    
    fetch(`<?php echo URLROOT; ?>/chat/messages?receiver_id=${currentReceiverId}`)
        .then(response => response.json())
        .then(messages => {
            chatBox.innerHTML = '';
            messages.forEach(message => {
                const isOwnMessage = message.sender_id === '<?php echo $_SESSION['user_id']; ?>';
                const messageElement = createMessageElement(message, isOwnMessage);
                chatBox.appendChild(messageElement);
            });
            chatBox.scrollTop = chatBox.scrollHeight;
            
            // Force refresh messages to update read status
            setTimeout(loadMessages, 1000);
        });
}




            document.getElementById('searchInput').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const isCoach = '<?php echo $_SESSION['user_role']; ?>' === 'Coach';

                if (searchTerm.length > 0) {
                    const searchEndpoint = isCoach ? 'searchPlayers' : 'searchCoaches';

                    fetch(`<?php echo URLROOT; ?>/chat/${searchEndpoint}?term=${searchTerm}`)
                        .then(response => response.json())
                        .then(users => {
                            const chatList = document.querySelector('.chat-list');
                            chatList.innerHTML = users.map(user => `
                    <div class="chat-list-item" data-id="${isCoach ? user.playerId : user.coachId}">
                        <div class="user-avatar">
                            ${isCoach ? user.firstName.charAt(0) : user.name.charAt(0)}
                        </div>
                        <span class="user-name">
                            ${isCoach ? user.firstName + ' ' + user.lastName : user.name}
                        </span>
                    </div>
                `).join('');

                            document.querySelectorAll('.chat-list-item').forEach(item => {
                                item.addEventListener('click', () => handleChatSelection(item));
                            });
                        });
                }
            });


            document.querySelectorAll('.chat-list-item').forEach(item => {
                item.addEventListener('click', () => handleChatSelection(item));
            });

            messageForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!currentReceiverId) return;

                const formData = new FormData();
                formData.append('receiver_id', currentReceiverId);
                formData.append('message', messageInput.value);

                fetch('<?php echo URLROOT; ?>/chat/sendMessage', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            messageInput.value = '';
                            loadMessages();
                        }
                    });
            });

            setInterval(() => {
                if (currentReceiverId) {
                    loadMessages();
                }
            }, 3000);
        });
    </script>
</body>

</html>