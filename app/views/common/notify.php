<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        
        body {
            background: #0f0f0f;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .notification-container {
            max-width: 1000px;
            margin: 70px auto 40px;
            padding: 20px;
        }

        .notification-container h2 {
            font-size: 36px;
            color: #ffffff;
            text-align: center;
            margin-bottom: 50px;
            font-weight: 600;
            letter-spacing: 1px;
            position: relative;
            text-transform: uppercase;
        }

        .notification-container h2:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, rgba(255,255,255,0), #ffffff, rgba(255,255,255,0));
            margin: 16px auto 0;
        }

        .notification {
            background: #1a1a1a;
            border-radius: 12px;
            margin: 30px 0;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            display: flex;
            align-items: flex-start;
            position: relative;
            border: 1px solid #2a2a2a;
        }

        .notification:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            border: 1px solid #3a3a3a;
        }

        .notification:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: #ffffff;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .notification:hover:before {
            opacity: 0.7;
        }

        .notification-image {
            width: 200px;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s ease;
        }

        .notification:hover .notification-image {
            filter: brightness(1.1);
        }

        .notification-content {
            flex: 1;
            padding: 28px 32px;
        }

        .notification-text {
            color: #f0f0f0;
            font-size: 16px;
            line-height: 1.8;
            margin: 0;
            font-weight: 300;
        }

        .read-more {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            display: inline-block;
            margin-left: 8px;
            position: relative;
            padding: 2px 4px;
            transition: all 0.2s ease;
        }

        .read-more:after {
            content: '';
            position: absolute;
            width: 100%;
            height: 1px;
            bottom: 0;
            left: 0;
            background-color: #ffffff;
            transition: all 0.3s ease;
        }

        .read-more:hover:after {
            height: 2px;
        }

        .read-more:hover {
            text-shadow: 0 0 8px rgba(255,255,255,0.5);
        }

        .ellipsis {
            opacity: 0.7;
        }

        .close-btn {
            background: rgba(60, 60, 60, 0.7);
            color: white;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin: 16px;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
            z-index: 2;
        }

        .close-btn:hover {
            background: #ffffff;
            color: #0f0f0f;
            transform: rotate(90deg);
        }

        .no-notifications {
            text-align: center;
            padding: 60px 0;
            color: #9e9e9e;
            font-style: italic;
            background: #1a1a1a;
            border-radius: 12px;
            margin: 40px 0;
            border: 1px dashed #333;
        }

        .no-notifications i {
            display: block;
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notification {
            animation: fadeInUp 0.5s ease forwards;
            animation-delay: calc(var(--animation-order) * 0.1s);
            opacity: 0;
        }

        @media (max-width: 768px) {
            .notification-container {
                padding: 15px;
                margin-top: 40px;
            }

            .notification {
                flex-direction: column;
            }

            .notification-image {
                width: 100%;
                height: 180px;
            }

            .notification-container h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="notification-container">
        <h2>Notifications</h2>
        <?php if (isset($data['notifications']) && !empty($data['notifications'])): ?>
            <?php $animation_order = 0; ?>
            <?php foreach ($data['notifications'] as $notification): ?>
                <div class="notification" style="--animation-order: <?php echo $animation_order++; ?>">
                    <?php if (!empty($notification->image)): ?>
                        <img src="/GPA-FrontEnd/<?php echo htmlspecialchars($notification->image); ?>" alt="Notification Image" class="notification-image">
                    <?php endif; ?>
                    <div class="notification-content">
                        <p class="notification-text">
                            <?php 
                            $short_text = substr($notification->description, 0, 120);
                            echo htmlspecialchars($short_text);
                            if (strlen($notification->description) > 120) {
                                echo '<span class="ellipsis">...</span> <a href="#" class="read-more">Read more</a>';
                            }
                            ?>
                            <span class="full-text" style="display: none;"><?php echo htmlspecialchars($notification->description); ?></span>
                        </p>
                    </div>
                    <button class="close-btn" onclick="this.parentElement.style.display='none';"><i class="fas fa-times"></i></button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-notifications">
                <i class="fas fa-bell-slash"></i>
                No notifications found.
            </div>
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