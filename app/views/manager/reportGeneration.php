<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Reports</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/reportGeneration.css?v=<?php echo time(); ?>">
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <!-- <script>
        localStorage.setItem('userRole', 'manager');
    </script> -->
    <div class="reports-page">
        <header>
            <h3>Generate Reports</h3>
            <p>Select and generate reports to monitor and analyze operations effectively.</p>
        </header>
        <br/>
        <div class="reports-grid">
            <!-- Academy Reports -->
            <div class="report-box">
                <h4>Academy Reports</h4>
                <ul>
                    <li>
                        <span>Monthly Fees Report</span>
                        <button class="btn-generate" data-report="monthlyFees">Generate</button>
                    </li>
                    <li>
                        <span>Kits & Equipment Purchasing Report</span>
                        <button class="btn-generate" data-report="kitsPurchasing">Generate</button>
                    </li>
                    <li>
                        <span>New Registration Report</span>
                        <button class="btn-generate" data-report="newRegistration">Generate</button>
                    </li>
                </ul>
            </div>

            <!-- Session-Related Reports -->
            <div class="report-box">
                <h4>Session-Related Reports</h4>
                <ul>
                    <li>
                        <span>Private Sessions Report</span>
                        <button class="btn-generate" data-report="privateSessions">Generate</button>
                    </li>
                    <li>
                        <span>New General Player Registration Report</span>
                        <button class="btn-generate" data-report="generalPlayerRegistration">Generate</button>
                    </li>
                </ul>
            </div>

            <!-- Events Reports -->
            <div class="report-box">
                <h4>Events Reports</h4>
                <ul>
                    <li>
                        <span>Event Booking & Income Report</span>
                        <button class="btn-generate" data-report="eventBooking">Generate</button>
                    </li>
                </ul>
            </div>

            <!-- Tournaments Reports 
            <div class="report-box">
                <h4>Tournaments Reports</h4>
                <ul>
                    <li>
                        <span>Total number of tournaments & teams</span>
                        <button class="btn-generate" data-report="eventBooking">Generate</button>
                    </li>
                </ul>
            </div> -->
        </div>
    </div>

    <script>
        // Example: Handle button click to fetch report
        document.querySelectorAll('.btn-generate').forEach(button => {
            button.addEventListener('click', () => {
                const reportType = button.getAttribute('data-report');
                alert(`Generating ${reportType} report...`);
                // TODO: Add AJAX request or navigation to fetch the respective report
            });
        });
    </script>
</body>

</html>
