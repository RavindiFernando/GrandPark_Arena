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
            width: 95%;
            height: 90vh;
            margin: 0 auto;
            background: #242a38;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }

        .sidebar {
            width: 35%;
            background: #2c3344;
            border-right: 1px solid #3a4156;
        }

        .chat-list {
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
        }

        .received-message {
            background: #3a4156;
            margin-right: auto;
            border-bottom-left-radius: 5px;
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
            font-size: 0.75rem;
            color: #d4d4d4;
        }

        /* Custom scrollbar */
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

        .user-info {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .user-type {
            font-size: 12px;
            color: #8a94a7;
            margin-top: 2px;
        }


        .chat-list-item.unread {
            background: #3a4156;
        }

        .unread-dot {
            width: 8px;
            height: 8px;
            background: #4CAF50;
            border-radius: 50%;
            margin-left: auto;
        }
    </style>

</head>

<body>
    <div class="chat-container">
        <div class="sidebar">
            <div class="search-container">
                <input type="text" id="searchInput" class="search-input" placeholder="Search...">
            </div>

            <div class="chat-list">
                <?php foreach ($data['users'] as $user): ?>
                    <div class="chat-list-item" data-id="<?php echo $user->userId; ?>">
                        <div class="user-avatar">
                            <?php echo substr($_SESSION['user_role'] === 'Coach' ? $user->firstName : $user->name, 0, 1); ?>
                        </div>
                        <div class="user-info">
                            <span class="user-name">
                                <?php echo isset($user->firstName) ? $user->firstName . ' ' . $user->lastName : $user->name; ?>
                            </span>
                            <?php if ($_SESSION['user_role'] === 'Coach'): ?>
                                <span class="user-type"><?php echo $user->playerType; ?></span>
                            <?php endif; ?>
                        </div>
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
        document.addEventListener('DOMContentLoaded', function() {
            const chatBox = document.getElementById('chatBox');
            const messageForm = document.getElementById('messageForm');
            const messageInput = messageForm.querySelector('.chat-input');
            const selectedUserName = document.getElementById('selected-user-name');
            let currentReceiverId = null;

            document.querySelectorAll('.chat-list-item').forEach(item => {
                item.addEventListener('click', function() {
                    document.querySelectorAll('.chat-list-item').forEach(i => {
                        i.classList.remove('active');
                    });
                    this.classList.add('active');
                    currentReceiverId = this.getAttribute('data-id');
                    selectedUserName.textContent = this.querySelector('.user-name').textContent;
                    messageInput.disabled = false;
                    loadMessages();
                });
            });


            function createMessageElement(message, isOwnMessage) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${isOwnMessage ? 'sent-message' : 'received-message'}`;

                const contentDiv = document.createElement('div');
                contentDiv.className = 'message-content';
                contentDiv.textContent = message.message;

                const timeDiv = document.createElement('div');
                timeDiv.className = 'message-time';
                timeDiv.textContent = new Date(message.timestamp).toLocaleTimeString();

                const statusDiv = document.createElement('div');
                statusDiv.className = `message-status ${message.is_read ? '' : 'unread'}`;
                statusDiv.textContent = message.is_read ? 'Read' : 'Unread';

                messageDiv.appendChild(contentDiv);
                messageDiv.appendChild(timeDiv);
                if (isOwnMessage) {
                    messageDiv.appendChild(statusDiv);
                }

                return messageDiv;
            }
            const searchInput = document.getElementById('searchInput');
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value;
                const userRole = '<?php echo $_SESSION['user_role']; ?>';
                const endpoint = userRole === 'Coach' ? '/chat/searchPlayers' : '/chat/searchCoaches';

                fetch(`<?php echo URLROOT; ?>${endpoint}?term=${searchTerm}`)
                    .then(response => response.json())
                    .then(users => {
                        const chatList = document.querySelector('.chat-list');
                        chatList.innerHTML = '';
                        users.forEach(user => {
                            const userElement = createUserElement(user);
                            // Add click event listener to new elements
                            userElement.addEventListener('click', function() {
                                document.querySelectorAll('.chat-list-item').forEach(i => {
                                    i.classList.remove('active');
                                });
                                this.classList.add('active');
                                currentReceiverId = this.getAttribute('data-id');
                                selectedUserName.textContent = this.querySelector('.user-name').textContent;
                                messageInput.disabled = false;
                                loadMessages();
                            });
                            chatList.appendChild(userElement);
                        });
                    });
            });

            function createUserElement(user) {
    console.log('User data:', user); // Debug line to check data
    
    const div = document.createElement('div');
    div.className = 'chat-list-item';
    if(user.unread_count > 0) {
        div.classList.add('unread');
    }
    div.setAttribute('data-id', user.playerId || user.coachId);
    
    const avatar = document.createElement('div');
    avatar.className = 'user-avatar';
    avatar.textContent = (user.firstName ? user.firstName[0] : user.name[0]);
    
    const userInfo = document.createElement('div');
    userInfo.className = 'user-info';
    
    const nameSpan = document.createElement('span');
    nameSpan.className = 'user-name';
    nameSpan.textContent = user.firstName ? `${user.firstName} ${user.lastName}` : user.name;
    
    const typeSpan = document.createElement('span');
    typeSpan.className = 'user-type';
    typeSpan.textContent = user.playerType || '';
    
    userInfo.appendChild(nameSpan);
    userInfo.appendChild(typeSpan);
    div.appendChild(avatar);
    div.appendChild(userInfo);
    
    // Make the dot more visible with updated CSS
    if(user.unread_count > 0) {
        const unreadDot = document.createElement('div');
        unreadDot.className = 'unread-dot';
        unreadDot.style.cssText = `
            width: 10px;
            height: 10px;
            background: #4CAF50;
            border-radius: 50%;
            margin-left: auto;
            margin-right: 10px;
            display: block;
        `;
        div.appendChild(unreadDot);
    }
    
    return div;
}



            function loadMessages() {
                if (!currentReceiverId) return;

                console.log('Loading messages for receiver:', currentReceiverId);

                fetch(`<?php echo URLROOT; ?>/chat/getMessages?receiver_id=${currentReceiverId}`)
                    .then(response => response.json())
                    .then(messages => {
                        console.log('Received messages:', messages);
                        chatBox.innerHTML = '';
                        messages.forEach(message => {
                            const isOwnMessage = message.sender_id === '<?php echo $_SESSION['user_id']; ?>';
                            const messageElement = createMessageElement(message, isOwnMessage);
                            chatBox.appendChild(messageElement);
                        });
                        chatBox.scrollTop = chatBox.scrollHeight;
                    })
                    .catch(error => console.error('Error loading messages:', error));
            }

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