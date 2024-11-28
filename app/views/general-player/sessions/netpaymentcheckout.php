<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/paymentcheckout.css">
  <title>Payment Form</title>
</head>
<body>
  <div class="payment-form">
    <form>
      <div class="form-group">
        <label for="card-name">Name on Card</label>
        <input type="text" id="card-name" placeholder="Name on Card" required>
      </div>

      <div class="form-group">
        <label for="card-number">Card Number</label>
        <input type="text" id="card-number" placeholder="Card Number" required>
      </div>

      <div class="form-row">
        <div class="form-group small">
          <label for="cvc">CVC</label>
          <input type="text" id="cvc" placeholder="ex. 311" required>
        </div>
        <div class="form-group small">
          <label for="expiration-month">Expiration</label>
          <div class="expiration">
            <input type="text" id="expiration-month" placeholder="MM" required>
            <input type="text" id="expiration-year" placeholder="YYYY" required>
          </div>
        </div>
      </div>

      <div class="total">
        <span>Total: Rs.3000</span>
      </div>
      <a href="<?php echo URLROOT; ?>/pages/netBookingConfirmation">
      <button type="submit" class="btn-pay">Pay »</button>
      </a>
    </form>
  </div>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
