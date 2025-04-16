<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Fee Payment</title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/academy-player/academy/payfee.css">
    <script src="https://js.stripe.com/v3/"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>

    <div class="payment-container">
        <form class="payment-form" id="paymentForm">
            <h2>Monthly Fee Payment</h2>
            <div class="form-group">
                <label for="player-id">Player ID</label>
                <input type="text" id="player-id" value="<?php echo $_SESSION['user_id']; ?>" readonly>
            </div>
            
            <div class="form-group">
                <label for="age-category">Age Category</label>
                <input type="text" id="age-category" readonly>
            </div>
            
            <div class="form-group">
                <label for="payment-year">Select Year</label>
                <select id="payment-year" name="year" required>
                    <?php
                    $currentYear = date('Y');
                    $previousYear = $currentYear - 1;
                    ?>
                    <option value="<?php echo $currentYear; ?>"><?php echo $currentYear; ?></option>
                    <option value="<?php echo $previousYear; ?>"><?php echo $previousYear; ?></option>
                </select>
            </div>

            <div class="form-group">
                <label for="payment-month">Select Month</label>
                <select id="payment-month" name="month" required>
                    <option value="">Choose month</option>
                    <?php
                    $months = [
                        'January',
                        'February',
                        'March',
                        'April',
                        'May',
                        'June',
                        'July',
                        'August',
                        'September',
                        'October',
                        'November',
                        'December'
                    ];
                    $currentMonth = date('n');

                    foreach ($months as $key => $month):
                        $monthNum = $key + 1;
                        $disabled = ($payment_year == $currentYear && $monthNum > $currentMonth) ? 'disabled' : '';
                        ?>
                        <option value="<?php echo strtolower($month); ?>" <?php echo $disabled; ?>><?php echo $month; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="amount">Amount (Rs.)</label>
                <input type="number" 
                       id="amount" 
                       name="amount" 
                       readonly>
                <small class="form-text">Fee amount is set based on your age category</small>
            </div>

            <button type="submit" class="pay-btn">Proceed to Payment</button>
        </form>
    </div>

    <!-- Add this to the script section -->
<script>
    const URLROOT = '<?php echo URLROOT; ?>';
    const stripe = Stripe('pk_test_51Qk0xIK6OliV3Y3adYgSucbO8sc7at5ROFs8ByAqH4vOYVRZQrkvHlF5QFYpir1AXxxqx3Kf89EYxCRUjp9bYTck00vc4EMoNC');
    
    // Track paid months
    let paidMonths = [];
    
    // Function to fetch and update paid months
    async function updatePaidMonths() {
        const year = document.getElementById('payment-year').value;
        try {
            const response = await fetch(`${URLROOT}/academyfee/getPaidMonths?year=${year}`);
            
            if (!response.ok) {
                console.error('Server returned status:', response.status);
                return;
            }
            
            const data = await response.json();
            
            if (data.error) {
                console.error('API Error:', data.error);
                return;
            }
            
            paidMonths = data.paidMonths;
            updateMonthOptions();
        } catch (error) {
            console.error('Error fetching paid months:', error);
        }
    }
    
    // Function to update month options based on paid months
    function updateMonthOptions() {
        const monthSelect = document.getElementById('payment-month');
        const selectedYear = document.getElementById('payment-year').value;
        const currentYear = new Date().getFullYear();
        const currentMonth = new Date().getMonth(); // 0-based index
        
        // Get all month options
        const monthOptions = monthSelect.options;
        
        // Start from index 1 to skip the "Choose month" option
        for (let i = 1; i < monthOptions.length; i++) {
            const monthValue = monthOptions[i].value;
            
            // Disable if month is already paid
            const isPaid = paidMonths.includes(monthValue);
            
            // Disable future months in current year
            const isFutureMonth = (selectedYear == currentYear && i - 1 > currentMonth);
            
            monthOptions[i].disabled = isPaid || isFutureMonth;
            
            // Add visual indication for paid months
            if (isPaid) {
                monthOptions[i].text = monthOptions[i].text + ' (Paid)';
            } else {
                // Reset text if not paid (in case of year change)
                monthOptions[i].text = monthOptions[i].text.replace(' (Paid)', '');
            }
        }
    }
    
    document.addEventListener('DOMContentLoaded', async function() {
        try {
            const response = await fetch(`${window.location.origin}/gpa-frontend/academyfee/getFeeAmount`);
            
            if (!response.ok) {
                console.error('Server returned status:', response.status);
                alert('Failed to load fee information. Please try again later or contact administration.');
                return;
            }
            
            const data = await response.json();
            
            if (data.error) {
                console.error('API Error:', data.error);
                alert(data.error);
                // Disable the submit button since we can't proceed without a valid fee
                document.querySelector('.pay-btn').disabled = true;
                return;
            }
            
            document.getElementById('amount').value = data.amount;
            document.getElementById('age-category').value = data.age_category;
            
            // Fetch paid months for initial load
            await updatePaidMonths();
        } catch (error) {
            console.error('Error fetching fee amount:', error);
            alert('Failed to load fee information. Please try again later or contact administration.');
            // Disable the submit button
            document.querySelector('.pay-btn').disabled = true;
        }
    });

    document.getElementById('paymentForm').addEventListener('submit', async function (e) {
        e.preventDefault();

        const paymentData = {
            payment_month: document.getElementById('payment-month').value,
            payment_year: document.getElementById('payment-year').value,
            amount: parseFloat(document.getElementById('amount').value)
        };

        try {
            const response = await fetch(`${URLROOT}/academyfee/createCheckoutSession`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(paymentData)
            });

            const session = await response.json();
            
            if (session.error) {
                alert(session.error);
                return;
            }

            if (session.id) {
                const result = await stripe.redirectToCheckout({
                    sessionId: session.id
                });

                if (result.error) {
                    alert(result.error.message);
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Payment processing failed');
        }
    });

    document.getElementById('payment-year').addEventListener('change', function () {
        // Update paid months when year changes
        updatePaidMonths();
    });
</script>

</body>

</html>
