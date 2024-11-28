<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<?php
// Sample notifications array (in a real app, fetch this from the database)
$notifications = [
    [
        "description" => str_repeat("Profile update details. ", 15),
        "image" => "/GPA-FrontEnd/public/images/grand-park-arena.png",
        "target" => "general-player"
    ],
    [
        "description" => str_repeat("Please renew your subscription to avoid interruption. ", 20),
        "image" => "/GPA-FrontEnd/public/images/netBooking.jpg",
        "target" => "all"
    ],
    [
        "description" => str_repeat("Your arena booking has been confirmed! ", 20),
        "image" => "/GPA-FrontEnd/public/images/arena.jpg",
        "target" => "coach"
    ]
];

// Handle form submission (simulate adding notification)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newDescription = $_POST['description'];
    $newTarget = $_POST['target'];
    // Handle file upload or other image logic here

    // In a real app, save the notification to the database
    // For now, append to the array (not persistent)
    $notifications[] = [
        "description" => $newDescription,
        "image" => "", // Placeholder for uploaded image path
        "target" => $newTarget
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notifications</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/manageNotifications.css">
</head>
<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>

    <br/>
    <br/>
    <div class="notification-container">
        <h2>Manage Notifications</h2>
        
        <!-- Form to Add New Notification -->
        <form method="POST" class="notification-form">
            <textarea name="description" placeholder="Notification Description" required></textarea>
            <select name="target">
                <option value="all">All</option>
                <option value="general-player">General Player</option>
                <option value="academy-player">Academy Player</option>
                <option value="coach">Coach</option>
                <option value="guest">Guest</option>
            </select>
            <button type="submit">Add Notification</button>
        </form>

        <?php foreach ($notifications as $index => $notification): ?>
            <div class="notification">
                <?php if (!empty($notification['image'])): ?>
                    <img src="<?php echo htmlspecialchars($notification['image']); ?>" alt="Notification Image" class="notification-image">
                <?php endif; ?>
                <div class="notification-content">
                    <p class="notification-text">
                        <?php 
                        $short_text = substr($notification['description'], 0, 100); 
                        echo htmlspecialchars($short_text); 
                        if (strlen($notification['description']) > 100) {
                            echo '<span class="ellipsis">...</span> <a href="#" class="read-more">Read More</a>';
                        }
                        ?>
                        <span class="full-text" style="display: none;"><?php echo htmlspecialchars($notification['description']); ?></span>
                    </p>
                    <p class="target-info">Target: <?php echo ucfirst($notification['target']); ?></p>
                </div>
                <!-- Edit and Delete Buttons -->
                <button class="edit-btn" onclick="editNotification(<?php echo $index; ?>)">Edit</button>
                <button class="delete-btn" onclick="deleteNotification(<?php echo $index; ?>)">Delete</button>
            </div>
        <?php endforeach; ?>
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

        function editNotification(index) {
            alert('Edit functionality is under development!'); // Placeholder for editing logic
        }

        function deleteNotification(index) {
            alert('Delete functionality is under development!'); // Placeholder for deletion logic
        }
    </script>
</body>
</html>
