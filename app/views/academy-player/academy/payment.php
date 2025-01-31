<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';

$total = isset($_GET['total']) ? $_GET['total'] : 0;
$_SESSION['cart_total'] = $total;

$_SESSION['cart_items'] = isset($_SESSION['cart_items']) ? $_SESSION['cart_items'] : [];

// Set your Stripe secret key
$stripe_secret_key = "sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg";

\Stripe\Stripe::setApiKey($stripe_secret_key);

// Get cart total amount
if (isset($_SESSION['cart_total'])) {
    $total_amount = (int) $_SESSION['cart_total'] * 100; // Convert to cents for Stripe
} else {
    die("Error: Cart total not found.");
}

try {
    // Store checkout data in session
    $_SESSION['checkout_data'] = [
        'cart_items' => $_SESSION['cart_items'],
        'total_amount' => $_SESSION['cart_total']
    ];

    $checkout_session = \Stripe\Checkout\Session::create([
        "mode" => "payment",
        "success_url" => URLROOT . "/Cart/paymentSuccess?session_id={CHECKOUT_SESSION_ID}",
        "cancel_url" => URLROOT . "/Cart",
        "line_items" => [
            [
                "quantity" => 1,
                "price_data" => [
                    "currency" => "lkr",
                    "unit_amount" => $total_amount,
                    "product_data" => [
                        "name" => "GPA Academy Store Purchase",
                        "description" => "Grand Park Arena | Academy Store Items"
                    ]
                ]
            ]
        ],
        "metadata" => [
            "user_id" => $_SESSION['user_id'],
            "purchase_date" => date('Y-m-d H:i:s')
        ]
    ]);

    // Redirect to Stripe Checkout
    http_response_code(303);
    header("Location: " . $checkout_session->url);
} catch (Exception $e) {
    echo "Error creating checkout session: " . $e->getMessage();
}
