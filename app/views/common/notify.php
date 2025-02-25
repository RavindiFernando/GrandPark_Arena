<?php
$notifications = [
    [
        "description" => str_repeat("Profile update details. ", 15),
        "image" => "/GPA-FrontEnd/public/images/grand-park-arena.png"
    ],
    [
        "description" => str_repeat("Please renew your subscription to avoid interruption. ", 20),
        "image" => "/GPA-FrontEnd/public/images/netBooking.jpg"
    ],
    [
        "description" => str_repeat("Your arena booking has been confirmed! ", 20),
        "image" => "/GPA-FrontEnd/public/images/arena.jpg"
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/common/notify/notify.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
</head>
<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'admin');
    </script> -->
</div>
    <div class="notification-container">
        <h2>Notifications</h2>
        <?php if (isset($data['notifications']) && !empty($data['notifications'])): ?>
    <?php foreach ($data['notifications'] as $notification): ?>
        <div class="notification">
            <?php if (!empty($notification->image)): ?>
                <img src="/GPA-FrontEnd/<?php echo htmlspecialchars($notification->image); ?>" alt="Notification Image" class="notification-image">
            <?php endif; ?>
            <div class="notification-content">
                <p class="notification-text">
                    <?php 
                    $short_text = substr($notification->description, 0, 100);
                    echo htmlspecialchars($short_text);
                    if (strlen($notification->description) > 100) {
                        echo '<span class="ellipsis">...</span> <a href="#" class="read-more">Read More</a>';
                    }
                    ?>
                    <span class="full-text" style="display: none;"><?php echo htmlspecialchars($notification->description); ?></span>
                </p>
            </div>
            <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No notifications found.</p>
<?php endif; ?>

    </div>
    <script>
        document.querySelectorAll('.read-more').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const parent = link.closest('.notification-text');
                parent.querySelector('.ellipsis').style.display = 'none';
                parent.querySelector('.full-text').style.display = 'inline';
                link.style.display = 'none';
            });
        });
    </script>
</body>
</html>
