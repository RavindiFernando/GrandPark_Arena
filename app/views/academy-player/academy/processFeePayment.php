<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';

$amount = isset($_POST['amount']) ? $_POST['amount'] : 0;
$month = isset($_POST['month']) ? $_POST['month'] : '';

// Set Stripe secret key
\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

try {
    // Store payment data in session
    $_SESSION['fee_payment_data'] = [
        'amount' => $amount,
        'month' => $month
    ];

    $checkout_session = \Stripe\Checkout\Session::create([
        "mode" => "payment",
        "success_url" => URLROOT . "/AcademyFee/paymentSuccess?session_id={CHECKOUT_SESSION_ID}",
        "cancel_url" => URLROOT . "/AcademyFee/payfee",
        "line_items" => [
            [
                "quantity" => 1,
                "price_data" => [
                    "currency" => "lkr",
                    "unit_amount" => $amount * 100, // Convert to cents
                    "product_data" => [
                        "name" => "GPA Academy Monthly Fee",
                        "description" => "Monthly Fee Payment for " . ucfirst($month)
                    ]
                ]
            ]
        ],
        "metadata" => [
            "user_id" => $_SESSION['user_id'],
            "month" => $month,
            "payment_date" => date('Y-m-d H:i:s')
        ]
    ]);

    // Redirect to Stripe Checkout
    http_response_code(303);
    header("Location: " . $checkout_session->url);
} catch (Exception $e) {
    echo "Error creating checkout session: " . $e->getMessage();
}
