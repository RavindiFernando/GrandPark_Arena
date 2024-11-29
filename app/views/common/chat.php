<?php
// Start a session to store chat messages
session_start();

// Initialize chat messages if not already set
if (!isset($_SESSION['chat_messages'])) {
    $_SESSION['chat_messages'] = [];
}

// Handle form submission to send a message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $message = trim($_POST['message']);
    $sender = $_POST['sender']; // Either "player" or "coach"

    if (!empty($message)) {
        $_SESSION['chat_messages'][] = [
            'sender' => $sender,
            'text' => htmlspecialchars($message),
            'timestamp' => date('h:i A')
        ];
    }
}

// Clear chat session if requested
if (isset($_POST['clear_chat'])) {
    $_SESSION['chat_messages'] = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player-Coach Chat</title>
    <style>
        /* General body styling */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #000; /* Pure black background */
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Chat container */
        .chat-container {
            width: 450px;
            max-width: 100%;
            background: #1e1e1e; /* Dark gray container background */
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            
            
        }

        /* Chat header */
        .chat-header {
            background: linear-gradient(90deg, #6a11cb, #2575fc); /* Purple to blue gradient */
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #333;
        }

        .chat-header h2 {
            margin: 0;
            color: #fff;
            font-size: 20px;
        }

        /* Chat box */
        .chat-box {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            background: #1e1e1e; /* Match the container background */
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .message {
            max-width: 75%;
            padding: 10px 15px;
            border-radius: 20px;
            font-size: 14px;
            word-wrap: break-word;
            position: relative;
        }

        /* Player messages */
        .player-message {
            background: #34c759; /* Green for player */
            color: white;
            align-self: flex-start;
        }

        /* Coach messages */
        .coach-message {
            background: #007aff; /* Blue for coach */
            color: white;
            align-self: flex-end;
        }

        /* Timestamp styling */
        .timestamp {
            font-size: 10px;
            color: #ddd;
            position: absolute;
            bottom: -18px;
            right: 15px;
        }

        /* Placeholder for no messages */
        .no-messages {
            text-align: center;
            font-size: 14px;
            color: #aaa;
        }

        /* Chat footer */
        .chat-footer {
            display: flex;
            background: #111;
            padding: 10px;
            border-top: 1px solid #333;
        }

        .chat-form {
            display: flex;
            flex: 1;
            align-items: center;
            gap: 10px;
        }

        .chat-select {
            padding: 10px;
            border: none;
            background: #444;
            color: #fff;
            border-radius: 5px;
        }

        .chat-input {
            flex: 1;
            padding: 12px;
            font-size: 14px;
            border: none;
            border-radius: 10px;
            background: #333;
            color: #fff;
        }

        .chat-input::placeholder {
            color: #aaa;
        }

        .send-btn,
        .clear-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .send-btn {
            background: #28a745; /* Green for send button */
        }

        .clear-btn {
            background: #e74c3c; /* Red for clear button */
        }

        .send-btn:hover {
            background: #218838;
        }

        .clear-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'coach');
 </script> -->
</div> 
    <div class="chat-container">
        <header class="chat-header">
            <h2>Player-Coach Chat</h2>
        </header>
        <div class="chat-box">
            <?php if (!empty($_SESSION['chat_messages'])): ?>
                <?php foreach ($_SESSION['chat_messages'] as $message): ?>
                    <div class="message <?php echo $message['sender'] === 'player' ? 'player-message' : 'coach-message'; ?>">
                        <p><?php echo $message['text']; ?></p>
                        <span class="timestamp"><?php echo $message['timestamp']; ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-messages">No messages yet. Start the conversation!</p>
            <?php endif; ?>
        </div>
        <footer class="chat-footer">
            <form method="POST" class="chat-form">
                <select name="sender" class="chat-select">
                    <option value="player">Player</option>
                    <option value="coach">Coach</option>
                </select>
                <input type="text" name="message" class="chat-input" placeholder="Type your message..." required>
                <button type="submit" class="send-btn">Send</button>
                <button type="submit" name="clear_chat" class="clear-btn">Clear</button>
            </form>
        </footer>
    </div>
</body>
</html>
