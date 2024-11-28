<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Layout</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/events/homepage.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<?php include APPROOT. '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'manager'); 
    </script> -->
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1>Events Management</h1>
            <p>Welcome, manage your requests and refunds efficiently.</p>
        </header>

        <div class="dashboard-content">
            <div class="card">
                <i class="fas fa-list-alt"></i>
                <h2>View Requests</h2>
                <p>See all booking requests and manage their status.</p>
                <button id="booking1" class="btn" onclick="window.location.href='<?php echo URLROOT; ?>/ManagerEvent/v_index'">Go to Requests</button>

            </div>

            <div class="card">
                <i class="fas fa-money-bill-wave"></i>
                <h2>View Refunds</h2>
                <p>Review refund requests and process them as needed.</p>
                <a href="../../../views/manager/events/page5/page5.php" class="btn">Go to Refunds</a>
            </div>
        </div>
    </div>
</body>
</html>
