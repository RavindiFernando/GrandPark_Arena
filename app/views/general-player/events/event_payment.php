<?php
// First require the Composer autoloader
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';

// Get the event ID from the data passed by the controller
$eventId = $data['eventId'];

// Store event ID in session for use after payment
$_SESSION['event_id'] = $eventId;

// Fetch event details to get the payment amount
$eventModel = new M_Event();
$event = $eventModel->getEventById($eventId);

if (!$event) {
    echo "Error: Event not found";
    exit;
}

// Get the payment amount from the event
$total = $event->payment;

// Set your Stripe secret key using the full namespace
$stripe_secret_key = STRIPE_SECRET_KEY; // defined in app/config/config.local.php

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
                "unit_amount" => $total * 100, // Convert to cents for Stripe
                "product_data" => [
                    "name" => "GPA Event Booking: " . $event->event_type,
                    "description" => "Date: " . $event->date . " | Time: " . substr($event->time_from, 0, 5) . " - " . substr($event->time_to, 0, 5)
                ]
            ]
        ]]
    ]);

    // Redirect to Stripe Checkout
    header("Location: " . $checkout_session->url);
} catch (Exception $e) {
    echo "Error creating checkout session: " . $e->getMessage();
}
