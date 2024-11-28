<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Academy Payment History</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/academy/payment.css">
    <link rel="stylesheet" href="/GPA-FrontEnd//public/css/components/footer.css">
</head>
<body>
<?php include APPROOT. '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'manager');
</script> -->
    <header class="header">
        <h1>Monthly Academy Membership Fee Payment History</h1>
    </header>

    <section class="filters-section">
        <div class="filters">
            <label for="month-select">Select a month and age category to view →</label>
            <select id="month-select" class="dropdown">
               <option value="January">January</option>
               <option value="February">February</option>
               <option value="March">March</option>
               <option value="April">April</option>
               <option value="May">May</option>
               <option value="June">June</option>
               <option value="July">July</option>
               <option value="August">August</option>
               <option value="September">September</option>
               <option value="October">October</option>
               <option value="November">November</option>
               <option value="December">December</option>
                
            </select>
            <select id="age-select" class="dropdown">
                <option value="Under 13">Under 13</option>
                <option value="Under 15">Under 15</option>
                <option value="Under 17">Under 17</option>
            </select>
        </div>
    </section>

    <div class="tabs">
        <button class="tab active" id="paid-tab">Paid</button>
        <button class="tab" id="pending-tab">Pending</button>
    </div>

    <table class="history-table">
        <thead>
            <tr>
                <th>Player ID</th>
                <th>Name</th>
                <th>Payment Date</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>22000941</td>
                <td>Abinaia Kuganesan</td>
                <td>14/08/2024</td>
                <td>Rs. 2300.00</td>
            </tr>
            <tr>
                <td>22000941</td>
                <td>Abinaia Kuganesan</td>
                <td>14/08/2024</td>
                <td>Rs. 2300.00</td>
            </tr>
            <tr>
                <td>22000941</td>
                <td>Abinaia Kuganesan</td>
                <td>14/08/2024</td>
                <td>Rs. 2300.00</td>
            </tr>
            <tr>
                <td>22000941</td>
                <td>Abinaia Kuganesan</td>
                <td>14/08/2024</td>
                <td>Rs. 2300.00</td>
            </tr>
        </tbody>
    </table>
</body>
<?php include APPROOT. '/views/components/footer.php'; ?>
</html>
