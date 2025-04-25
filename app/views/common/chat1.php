<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player-Coach Chat</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #000;
            color: #f4f4f4;
            min-height: 100vh;
        }

        .chat-wrapper {
            padding: 20px;
            margin-top: 20px;
            margin-left: 35px;
        }

        .chat-container {
            display: flex;
            width: 95%;
            height: 80vh;
            margin: 0 auto;
            background: #000;
            backdrop-filter: blur(10px);
            border: 1px solid #fff;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-left: 50px;

        }

        .chat-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: none;
            z-index: -1;
        }

        .sidebar {
            width: 26%;
            background: #000;
            backdrop-filter: blur(8px);
            border-right: 1px solid #fff;
        }

        .chat-list {
            padding: 10px;
        }

        .chat-list-item {
            padding: 6px 7px;
            margin: 5px 0;
            border-radius: 12px;
            background: #000;
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid #fff;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .chat-list-item:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(5px);
        }

        .chat-list-item.active {
            background: rgba(243, 33, 33, 0.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border: 1px solid brown;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
            border: 2px solid rgba(255, 255, 255, 0.1);
        }

        .chat-main {
            width: 75%;
            display: flex;
            flex-direction: column;
            background: #000;
            backdrop-filter: blur(8px);
        }

        .chat-header {
            padding: 2px;
            background: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid #fff;
            width: 1800px;
            margin-left: 10px;

        }

        .chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            direction: rtl;
        }

        .chat-box>* {
            direction: ltr;
            /* This keeps the content left-to-right */
        }

        .message {
            display: block;
            max-width: 50%;
            min-width: 100px;
            margin: 5px 0;
            padding: 10px 10px;
            border-radius: 18px;
            word-wrap: break-word;
            width: fit-content;
        }

        .sent-message {
            background: linear-gradient(135deg, rgba(205, 216, 210, 0.06), rgba(253, 253, 253, 0.13));
            backdrop-filter: blur(8px);
            margin-left: auto;
            border: 1px solid rgba(76, 175, 80, 0.2);
        }


        .received-message {
            background: linear-gradient(135deg, rgba(23, 23, 23, 0.79), rgba(175, 96, 76, 0.22));
            backdrop-filter: blur(8px);
            margin-right: auto;
            border: 1px solid hsla(210, 2.00%, 39.20%, 0.20);
        }


        .chat-form {
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            display: flex;
            gap: 15px;
            width: 1000px;
        }

        .chat-input {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .chat-input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .send-btn {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        .send-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: scale(1.05);
        }

        .search-container {
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);

        }

        .search-input {
            width: 95%;
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 14px;
            border: 1px solid #fff;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .user-type {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 2px;
        }

    

        .message-time {
            font-size: 0.75rem;
            opacity: 0.8;
            margin-top: 5px;
        }

        .message-status {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.8);
        }

        ::-webkit-scrollbar {
            width: 6px;
            position: absolute;
            right: 0;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
            font-size: 17px;
        }

        .search-results {
            max-height: 300px;
            overflow-y: auto;
            background: rgba(0, 0, 0, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            margin-top: 5px;
            display: none;
            position: absolute;
            width: 95%;
            z-index: 100;
        }

        .search-result-item {
            padding: 10px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .search-result-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .search-result-item:last-child {
            border-bottom: none;
        }

        .search-container {
            position: relative;
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
        }

        .unread-badge {
    background-color: #f44336;
    color: white;
    border-radius: 50%;
    min-width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    margin-left: auto;
    padding: 2px;
}

    </style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="chat-wrapper">
        <div class="chat-container">
            <div class="sidebar">
                <div class="search-container">
                    <input type="text" id="searchInput" class="search-input"
                    placeholder="<?php 
            if ($_SESSION['user_role'] === 'Coach') {
                echo 'Search Players';
            } elseif ($_SESSION['user_role'] === 'Academy-Player') {
                echo 'Search Coaches from your Age Category';
            } else {
                echo 'Search Coaches';
            }
        ?>">

                    <div id="searchResults" class="search-results"></div>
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
                            <?php if (isset($user->unread_count) && $user->unread_count > 0): ?>
                                <div class="unread-badge"><?php echo $user->unread_count; ?></div>
                            <?php endif; ?>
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
                    <input type="text" class="chat-input" placeholder="Type your message here." required disabled>
                    <button type="submit" class="send-btn">Send</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatBox = document.getElementById('chatBox');
            const messageForm = document.getElementById('messageForm');
            const messageInput = messageForm.querySelector('.chat-input');
            const selectedUserName = document.getElementById('selected-user-name');
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            let currentReceiverId = null;
            let searchTimeout = null;

            // Handle existing chat selection
            document.querySelectorAll('.chat-list-item').forEach(item => {
                item.addEventListener('click', function() {
                    selectChatUser(this);
                });
            });

            function selectChatUser(element) {
                document.querySelectorAll('.chat-list-item').forEach(i => {
                    i.classList.remove('active');
                });
                element.classList.add('active');
                currentReceiverId = element.getAttribute('data-id');
                selectedUserName.textContent = element.querySelector('.user-name').textContent;
                messageInput.disabled = false;
                loadMessages();
            }

            // Search functionality
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.trim();

                // Clear previous timeout
                if (searchTimeout) {
                    clearTimeout(searchTimeout);
                }

                if (searchTerm.length < 2) {
                    searchResults.style.display = 'none';
                    return;
                }

                // Set a timeout to avoid too many requests
                searchTimeout = setTimeout(() => {
                    fetch(`<?php echo URLROOT; ?>/chat/search?term=${encodeURIComponent(searchTerm)}`)
                        .then(response => response.json())
                        .then(data => {
                            searchResults.innerHTML = '';

                            if (data.length === 0) {
                                searchResults.innerHTML = '<div class="search-result-item">No results found</div>';
                            } else {
                                data.forEach(result => {
                                    const resultItem = document.createElement('div');
                                    resultItem.className = 'search-result-item';

                                    // Format display text based on user role
                                    if ('<?php echo $_SESSION['user_role']; ?>' === 'Coach') {
                                        // For coaches searching players
                                        resultItem.textContent = `${result.firstName} ${result.lastName} (${result.playerType})`;
                                        resultItem.setAttribute('data-id', result.playerId);
                                        resultItem.setAttribute('data-name', `${result.firstName} ${result.lastName}`);
                                    } else {
                                        // For players searching coaches
                                        resultItem.textContent = `${result.name} `;
                                        resultItem.setAttribute('data-id', result.coachId);
                                        resultItem.setAttribute('data-name', result.name);
                                    }

                                    resultItem.addEventListener('click', function() {
                                        const userId = this.getAttribute('data-id');
                                        const userName = this.getAttribute('data-name');

                                        // Check if this user is already in the chat list
                                        let existingChatItem = null;
                                        document.querySelectorAll('.chat-list-item').forEach(item => {
                                            if (item.getAttribute('data-id') === userId) {
                                                existingChatItem = item;
                                            }
                                        });

                                        if (existingChatItem) {
                                            // If user already exists in chat list, select it
                                            selectChatUser(existingChatItem);
                                        } else {
                                            // If user doesn't exist in chat list, create a new chat item
                                            const newChatItem = document.createElement('div');
                                            newChatItem.className = 'chat-list-item';
                                            newChatItem.setAttribute('data-id', userId);

                                            const avatar = document.createElement('div');
                                            avatar.className = 'user-avatar';
                                            avatar.textContent = userName.charAt(0);

                                            const userInfo = document.createElement('div');
                                            userInfo.className = 'user-info';

                                            const userNameSpan = document.createElement('span');
                                            userNameSpan.className = 'user-name';
                                            userNameSpan.textContent = userName;

                                            userInfo.appendChild(userNameSpan);

                                            // Add user type for coaches viewing players
                                            if ('<?php echo $_SESSION['user_role']; ?>' === 'Coach') {
                                                const userType = document.createElement('span');
                                                userType.className = 'user-type';
                                                userType.textContent = result.playerType;
                                                userInfo.appendChild(userType);
                                            }

                                            newChatItem.appendChild(avatar);
                                            newChatItem.appendChild(userInfo);

                                            newChatItem.addEventListener('click', function() {
                                                selectChatUser(this);
                                            });

                                            document.querySelector('.chat-list').appendChild(newChatItem);
                                            selectChatUser(newChatItem);
                                        }

                                        // Clear search
                                        searchInput.value = '';
                                        searchResults.style.display = 'none';
                                    });

                                    searchResults.appendChild(resultItem);
                                });
                            }

                            searchResults.style.display = 'block';
                        })
                        .catch(error => {
                            console.error('Error searching:', error);
                        });
                }, 300);
            });


            // Hide search results when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.style.display = 'none';
                }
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

            function loadMessages() {
    if (!currentReceiverId) return;
    
    fetch(`<?php echo URLROOT; ?>/chat/getMessages?receiver_id=${currentReceiverId}`)
        .then(response => response.json())
        .then(messages => {
            // Clear chat box and add messages
            chatBox.innerHTML = '';
            
            messages.forEach(message => {
                const isOwnMessage = message.sender_id === '<?php echo $_SESSION['user_id']; ?>';
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${isOwnMessage ? 'sent-message' : 'received-message'}`;
                messageDiv.innerHTML = `
                    <div class="message-content">${message.message}</div>
                    <div class="message-time">${new Date(message.timestamp).toLocaleTimeString()}</div>
                    ${isOwnMessage ? `<div class="message-status">${message.is_read ? 'Read' : 'Unread'}</div>` : ''}
                `;
                chatBox.appendChild(messageDiv);
            });
            
            // Scroll to bottom and refresh unread counts
            chatBox.scrollTop = chatBox.scrollHeight;
            refreshUnreadCounts();
        })
        .catch(error => console.error('Error loading messages:', error));
}

// Simple function to refresh unread counts
function refreshUnreadCounts() {
    // Find all chat items with unread badges
    document.querySelectorAll('.chat-list-item').forEach(item => {
        if (item.getAttribute('data-id') === currentReceiverId) {
            // Remove unread badge from current chat
            const badge = item.querySelector('.unread-badge');
            if (badge) badge.remove();
        }
    });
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