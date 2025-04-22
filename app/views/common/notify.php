

<style> 
    body {
    background: #1a1a1a;
    color: #ffffff;
    font-family: 'Inter', sans-serif;
    overflow-x: hidden;
     overflow-y: auto;
}




.notification-container {
    max-width: 1500px;
    margin: 80px auto 30px;
    padding: 280px;
    /* Add these properties for scrolling */
    max-height: calc(100vh - 150px); /* Subtract navbar and margins */
    overflow-y: auto; /* Enable vertical scrolling */
    /* Hide scrollbar but maintain functionality */
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
    width: 500%;
}

.notification-container::-webkit-scrollbar {
    display: none;
}

.notification-container::-webkit-scrollbar-track {
    background: #2d2d2d;
    border-radius: 10px;
}

.notification-container::-webkit-scrollbar-thumb {
    background: #FF6B6B;
    border-radius: 10px;
}

.notification-container::-webkit-scrollbar-thumb:hover {
    background: #FF4757;
}

.notification-container h2 {
    font-size: 36px;
    background: white;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-align: center;
    margin-bottom: 40px;
}

.notification {
    background: #2d2d2d;
    border-radius: 15px;
    margin: 25px 0;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    transition: transform 0.3s ease;
    display: flex;
    align-items: flex-start;
    gap: 20px;
}


.notification:hover {
    transform: translateY(-5px);
}

.notification-image {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 15px;
}

.notification-content {
    flex: 1;
    padding: -10px;
}

.notification-text {
    color: #e0e0e0;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 15px;
}

.notification-compact {
    padding: 15px;
}

.notification-compact .notification-content {
    padding: 15px;
}

.notification-compact .notification-text {
    margin-bottom: 10px;
}


.read-more {
    color: #FF6B6B;
    text-decoration: none;
    font-weight: 500;
    display: inline-block;
    margin-left: 10px;
}

.close-btn {
    background: linear-gradient(45deg, #FF6B6B, #FF4757);
    color: white;
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    margin: 15px;
    transition: transform 0.3s ease;
}

.close-btn:hover {
    transform: rotate(90deg);
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(-20px); }
    to { opacity: 1; transform: translateX(0); }
}

.notification {
    animation: slideIn 0.5s ease forwards;
}

@media (max-width: 768px) {
    .notification-container {
        padding: 15px;
    }

    .notification {
        flex-direction: column;
    }

    .notification-image {
        width: 100%;
        height: 200px;
    }

    .notification-container h2 {
        font-size: 28px;
    }
}


</style>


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
            <!--<button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>-->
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
