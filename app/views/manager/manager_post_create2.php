<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<?php
// Sample notifications array with images and long content
$notifications = [
    [
        "description" => str_repeat("Profile update details. ", 15),
        "image" => "../../../public/images/grand-park-arena.png"
    ],
    [
        "description" => str_repeat("Please renew your subscription to avoid interruption. ", 20),
        "image" => "" // No image for this notification
    ],
    [
        "description" => str_repeat("Please renew your subscription to avoid interruption. ", 20),
        "image" => "../../../public/images/arena.jpg"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="../../../public/css/manager/manager_post_create2.css">
</head>
<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>
    <div class="notification-container">
        <h2>Notifications</h2>
        <?php foreach ($notifications as $notification): ?>
            <div class="notification">
                <?php if (!empty($notification['image'])): ?>
                    <img src="<?php echo htmlspecialchars($notification['image']); ?>" alt="Notification Image" class="notification-image">
                <?php endif; ?>
                <div class="notification-content">
                    <p class="notification-text"><?php echo htmlspecialchars($notification['description']); ?></p>
                </div>
                <!--<button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>-->
                <div class="button-container">
                <button class="edit">Edit</button>
                <button class="delete">Delete</button>
            </div>
            </div>

        <?php endforeach; ?>
    </div>
</body>
</html>
