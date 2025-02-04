<?php
// First require the Composer autoloader
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';

// Get the event ID from the data passed by the controller
$eventId = $data['eventId'];

// Set your Stripe secret key using the full namespace
$stripe_secret_key = "sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg";

// Initialize Stripe with full namespace reference
\Stripe\Stripe::setApiKey($stripe_secret_key);

try {
    // Create checkout session using full namespace
    $checkout_session = \Stripe\Checkout\Session::create([
        "mode" => "payment",
        "success_url" => URLROOT . "/EventController/paymentSuccess?session_id={CHECKOUT_SESSION_ID}",
        "cancel_url" => URLROOT . "/EventController/Bookinghistory",
        "line_items" => [[
            "quantity" => 1,
            "price_data" => [
                "currency" => "lkr",
                "unit_amount" => $total * 100,
                "product_data" => [
                    "name" => "GPA Event Booking",
                    "description" => "Grand Park Arena | Event Booking Payment"
                ]
            ]
        ]]
    ]);

    // Redirect to Stripe Checkout
    header("Location: " . $checkout_session->url);
} catch (Exception $e) {
    echo "Error creating checkout session: " . $e->getMessage();
}
