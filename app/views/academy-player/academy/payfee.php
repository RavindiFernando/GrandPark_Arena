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
                <label for="payment-month">Select Month</label>
                <select id="payment-month" name="month" required>
                    <option value="">Choose month</option>
                    <?php
                    $months = ['January', 'February', 'March', 'April', 'May', 'June', 
                              'July', 'August', 'September', 'October', 'November', 'December'];
                    foreach($months as $month):
                    ?>
                    <option value="<?php echo strtolower($month); ?>"><?php echo $month; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="amount">Amount (Rs.)</label>
                <input type="number" id="amount" name="amount" required>
            </div>
            <button type="submit" class="pay-btn">Proceed to Payment</button>
        </form>
    </div>

    <script>
        
    const URLROOT = '<?php echo URLROOT; ?>';

        const stripe = Stripe('pk_test_51Qk0xIK6OliV3Y3adYgSucbO8sc7at5ROFs8ByAqH4vOYVRZQrkvHlF5QFYpir1AXxxqx3Kf89EYxCRUjp9bYTck00vc4EMoNC');

document.getElementById('paymentForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const paymentData = {
        payment_month: document.getElementById('payment-month').value,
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

    </script>
</body>
</html>
