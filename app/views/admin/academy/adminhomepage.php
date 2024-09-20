<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Management System</title>
    <link rel="stylesheet" href="../../../../public/css/admin/academy/adminhomepage.css">
    <link rel="stylesheet" href="../../../../public/css/components/calendar.css"> <!-- Add calendar stylesheet -->
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <img src="../../../../public/images/academy/image.png" alt="Background Image" class="header-image">
            <div class="header-content">
                <h1>Welcome to GPA Academy Management System</h1>
                <p>04/08/2024</p>
                <p>Sunday</p>
                <p>22.03.15 p.m.</p>
            </div>
        </div>

        <div class="menu-container">
            <div class="menu-item">
                <img src="../../../../public/images/academy/admin1.png" alt="Schedule">
                <button class="btn">Update Schedule</button>
            </div>
            <div class="menu-item">
                <img src="../../../../public/images/academy/admin1.png" alt="Payments">
                <button class="btn">View Payments</button>
            </div>
            <div class="menu-item">
                <img src="../../../../public/images/academy/admin1.png" alt="Inventory">
                <button class="btn">Manage Inventory</button>
            </div>
            <div class="menu-item">
                <img src="../../../../public/images/academy/admin1.png" alt="Orders">
                <button class="btn">View Orders</button>
            </div>
        </div>
        
        <!-- Include the calendar component here -->
        <div class="calendar-container">
            <?php include '../../components/calendar.php'; ?>
        </div>
    </div>

    <script src="../../../../public/js/admin/academy/adminhomepage.js"></script>
    <script src="../../../../public/js/components/calendar.js"></script> <!-- Add calendar script -->
</body>
</html>
