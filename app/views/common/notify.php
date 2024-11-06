<?php
// Sample notifications array
$notifications = [
    "New message from Admin",
    "Your profile was updated successfully",
    "Reminder: Your subscription expires soon",
    "New comment on your post"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="../../../public/css/common/notify/notify.css">
</head>
<body>
    <div class="notification-container">
        <h2>Notifications</h2>
        <?php foreach ($notifications as $notification): ?>
            <div class="notification">
                <span class="notification-text"><?php echo htmlspecialchars($notification); ?></span>
                <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
