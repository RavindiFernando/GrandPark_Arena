<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Chat System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
        }

        .chat-container {
            display: flex;
            height: 500px;
            width: 700px;
            margin: auto;
            margin-top: 100px;
            border: 2px solid #fff;
        }

        .sidebar {
            width: 25%;
            color: #fff;
            padding: 20px;
            display: flex;
            flex-direction: column;
            background-color: #000;
        }

        .search-bar {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-bar input {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 20px;
        }

        .search-bar i {
            margin-left: 10px;
            color: #666;
        }

        .chat-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .chat-item {
            display: flex;
            align-items: center;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 10px;
            cursor: pointer;
        }

        .chat-item.active {
            background-color: #6E6E6E;
        }

        .chat-item img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .chat-info {
            flex: 1;
        }

        .chat-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .last-message {
            font-size: 0.9em;
            color: #ccc;
        }

        .chat-window {
            flex: 1;
            display: flex;
            flex-direction: column;
            background-color: #f4f4f4;
            border-left: 2px solid #ccc;
        }

        .chat-header {
            display: flex;
            align-items: center;
            padding: 20px;
            background-color: #4B4B4B;
            color: #fff;
        }

        .chat-header img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .user-info {
            flex: 1;
        }

        .messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background-color: #ffffff;
        }

        .message {
            margin-bottom: 15px;
        }

        .message p {
            padding: 10px;
            border-radius: 10px;
            display: inline-block;
            background-color: #6E6E6E;
        }

        .message.received p {
            background-color: #e4e4e4;
        }

        .message.sent p {
            background-color: #858383;
            color: #fff;
            align-self: flex-end;
        }

        .time {
            font-size: 0.8em;
            color: #666;
            margin-top: 5px;
        }

        .input-bar {
            display: flex;
            padding: 10px;
            background-color: #fff;
            border-top: 2px solid #ccc;
        }

        .input-bar button {
            background: none;
            border: none;
            font-size: 1.5em;
            margin-right: 10px;
            cursor: pointer;
            color: #666;
        }

        .input-bar input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 20px;
            outline: none;
        }

        
    .chat-container {
        height: 83vh;  /* Increased from 85vh */
        width: 95vw;   /* Increased from 85vw */
        max-width: 1400px; /* Increased from 1200px */
        margin: 15px auto;
        border-radius: 8px;
        box-shadow: 0 8px 32px rgba(0, 78, 146, 0.3);
        overflow: hidden;
        margin-left: 70px;
    }

    /* Adjust sidebar width for better proportions */
    .sidebar {
        width: 28%;
    }

    /* Increase message container space */
    .messages {
        padding: 30px;
        height: calc(100% - 140px); /* Ensures proper scrolling space */
    }

    /* Larger input area */
    .input-bar {
        padding: 25px;
    }

    .input-bar input {
        padding: 18px 25px;
        font-size: 15px;
    }


    </style>
</head>
<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
</div> 
    <div class="chat-container">
        <div class="sidebar">
            <div class="search-bar">
                <input type="text" placeholder="Search..." />
                <i class="fas fa-search"></i>
            </div>
            <ul class="chat-list">
                <li class="chat-item active">
                    <img src="https://via.placeholder.com/40" alt="User 1">
                    <div class="chat-info">
                        <span class="chat-name">Vajira Perera</span>
                        <span class="last-message">Hey! What's up?</span>
                    </div>
                </li>
                <li class="chat-item">
                    <img src="https://via.placeholder.com/40" alt="User 2">
                    <div class="chat-info">
                        <span class="chat-name">Kavin Fernando</span>
                        <span class="last-message">See you tomorrow!</span>
                    </div>
                </li>
            </ul>
        </div>
        <div class="chat-window">
            <div class="chat-header">
                <img src="https://via.placeholder.com/40" alt="Chat User">
                <div class="user-info">
                    <span class="name">Vajira Perera</span>
                    <span class="status">Online</span>
                </div>
            </div>
            <div class="messages">
                <div class="message received">
                    <p>Hello! How are you?</p>
                    <span class="time">10:00 AM</span>
                </div>
                <div class="message sent">
                    <p>I'm good, thanks! You?</p>
                    <span class="time">10:05 AM</span>
                </div>
            </div>
            <div class="input-bar">
                <button><i class="fas fa-paperclip"></i></button>
                <input type="text" placeholder="Type a message...">
                <button><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
</body>
</html>
