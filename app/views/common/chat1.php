<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player-Coach Chat</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        .chat-box > * {
            direction: ltr; /* This keeps the content left-to-right */
        }

        .message {
            max-width: 50%;
            margin: 15px 0;
            padding: 12px 20px;
            border-radius: 18px;
        }

        .sent-message {
            background: linear-gradient(135deg, rgba(11, 165, 73, 0.15), rgba(76, 175, 80, 0.05));
            backdrop-filter: blur(8px);
            margin-left: auto;
            border: 1px solid rgba(76, 175, 80, 0.2);
        }

        .received-message {
            background: linear-gradient(135deg, rgba(106, 117, 110, 0.15), rgba(76, 175, 80, 0.05));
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

        .unread-dot {
            width: 8px;
            height: 8px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            margin-left: auto;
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
    </style>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="chat-wrapper">
        <div class="chat-container">
            <div class="sidebar">
                <div class="search-container">
                    <input type="text" id="searchInput" class="search-input" placeholder="Search Coaches">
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
                    <input type="text" class="chat-input" placeholder="Type your message here." required disabled>
                    <button type="submit" class="send-btn">Send</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatBox = document.getElementById('chatBox');
        const messageForm = document.getElementById('messageForm');
        const messageInput = messageForm.querySelector('.chat-input');
        const selectedUserName = document.getElementById('selected-user-name');
        let currentReceiverId = null;
        let lastMessageTimestamp = null; // Track the last message timestamp

        document.querySelectorAll('.chat-list-item').forEach(item => {
            item.addEventListener('click', function () {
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

        function loadMessages() {
            if (!currentReceiverId) return;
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

                    // Update last message timestamp
                    if (messages.length > 0) {
                        lastMessageTimestamp = messages[messages.length - 1].timestamp;
                    }
                });
        }

        messageForm.addEventListener('submit', function (e) {
            e.preventDefault(); // Prevent default form submission
            if (!currentReceiverId) return; // Ensure a receiver is selected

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
                        messageInput.value = ''; // Clear input after sending
                        loadMessages(); // Load messages to update chat
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });

        setInterval(() => {
            if (currentReceiverId) {
                fetch(`<?php echo URLROOT; ?>/chat/getMessages?receiver_id=${currentReceiverId}`)
                    .then(response => response.json())
                    .then(messages => {
                        // Check if there are new messages
                        if (messages.length > 0 && new Date(messages[messages.length - 1].timestamp) > new Date(lastMessageTimestamp)) {
                            loadMessages(); // Load new messages
                        }
                    });
            }
        }, 3000);
    });

    const searchInput = document.getElementById('searchInput');

    searchInput.addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase();
        const chatItems = document.querySelectorAll('.chat-list-item');

        chatItems.forEach(item => {
            const userName = item.querySelector('.user-name').textContent.toLowerCase();
            const userType = item.querySelector('.user-type')?.textContent.toLowerCase() || '';

            if (userName.includes(searchTerm) || userType.includes(searchTerm)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>