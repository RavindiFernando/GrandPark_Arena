<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Management System</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/academy/managerhomepage.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/calendar.css"> <!-- Add calendar stylesheet -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
<!--         <script>
            localStorage.setItem('userRole', 'manager');
        </script> -->
    </div>
    <div class="dashboard-container">
        <div class="header">
            <img src="/GPA-FrontEnd/public/images/academy/image.png" alt="Background Image" class="header-image">
            <div class="header-content">
                <h1>Welcome to GPA Academy Management System</h1>
                <p>04/08/2024</p>
            </div>
        </div>

        <div class="menu-container">
            <div class="menu-item">

                <img src="/GPA-FrontEnd/public/images/academy/admin1.png" alt="Schedule">
                <a href="<?php echo URLROOT; ?>/pages/manageracschedule">
                    <button class="btn">Update Schedule</button>
                </a>
            </div>
            <div class="menu-item">
                <img src="/GPA-FrontEnd/public/images/academy/managerhomepageicon2.png" alt="Payments">
                <a href="<?php echo URLROOT; ?>/pages/paymenthistory">
                    <button class="btn">View Payments</button>
                </a>
            </div>
            <div class="menu-item">
                <img src="/GPA-FrontEnd/public/images/academy/managerhomepageicon3.png" alt="Inventory">
                <a href="<?php echo URLROOT; ?>/inventory">
                    <button class="btn">Manage Inventory</button>
                </a>
            </div>

            <div class="menu-item">
                <img src="/GPA-FrontEnd/public/images/academy/managerhomepageicon4.png" alt="Orders">
                <a href="<?php echo URLROOT; ?>/pages/managerorderhistory">
                    <button class="btn">View Orders</button>
                </a>
            </div>
        </div>


        <div class="calendar-container">
            <?php include APPROOT . '/views/components/calendar.php'; ?>
        </div>
    </div>

    <script src="/GPA-FrontEndpublic/js/admin/academy/adminhomepage.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/calendar.js"></script> <!-- Add calendar script -->
</body>

</html>