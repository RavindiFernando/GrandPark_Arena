<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager']);

    // Initialize arrays
    $paidPayments = $data['paidPayments'] ?? [];
    $pendingPayments = $data['pendingPayments'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Academy Payment History</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/academy/payment.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/footer.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include APPROOT. '/views/components/navbar.php'; ?>
    <header class="header">
        <h1>Monthly Academy Membership Fee Payment History</h1>
    </header>

    <section class="filters-section">
        <div class="filters">
            <label for="year-select">Select year  →</label>
            <select id="year-select" class="dropdown">
                <?php
                    $currentYear = date('Y');
                    for($year = $currentYear - 2; $year <= $currentYear + 2; $year++) {
                        echo "<option value='$year'" . ($year == $currentYear ? ' selected' : '') . ">$year</option>";
                    }
                ?>
            </select>

            <label for="month-select">Select month →</label>
            <select id="month-select" class="dropdown">
                <?php
                    $months = ['January', 'February', 'March', 'April', 'May', 'June', 
                              'July', 'August', 'September', 'October', 'November', 'December'];
                    $currentMonth = date('n') - 1; // 0-based index
                    foreach($months as $index => $month) {
                        $selected = ($index == $currentMonth) ? 'selected' : '';
                        echo "<option value='$month' $selected>$month</option>";
                    }
                ?>
            </select>
        </div>
    </section>

    <div class="tabs">
        <button class="tab active" id="paid-tab">Paid</button>
        <button class="tab" id="pending-tab">Pending</button>
    </div>

    <table class="history-table" id="paid-table">
        <thead>
            <tr>
                <th>Player ID</th>
                <th>Name</th>
                <th>Payment Date</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Transaction ID</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($paidPayments)): ?>
                <?php foreach ($paidPayments as $payment): ?>
                    <tr>
                        <td><?php echo $payment->playerId; ?></td>
                        <td><?php echo $payment->firstName . ' ' . $payment->lastName; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($payment->payment_date)); ?></td>
                        <td>Rs. <?php echo number_format($payment->amount, 2); ?></td>
                        <td><?php echo $payment->payment_method; ?></td>
                        <td><?php echo $payment->transaction_id; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No paid payments found for this month</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="history-table" id="pending-table" style="display: none;">
        <thead>
            <tr>
                <th>Player ID</th>
                <th>Name</th>
                <th>Due Date</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($pendingPayments)): ?>
                <?php foreach ($pendingPayments as $payment): ?>
                    <tr>
                        <td><?php echo $payment->playerId; ?></td>
                        <td><?php echo $payment->firstName . ' ' . $payment->lastName; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($payment->payment_date)); ?></td>
                        <td>Rs. <?php echo number_format($payment->amount, 2); ?></td>
                        <td><?php echo $payment->payment_status; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No pending payments found for this month</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php include APPROOT. '/views/components/footer.php'; ?>
    <script src="/GPA-FrontEnd/public/js/manager/academy/payment.js"></script>
</body>
</html>
