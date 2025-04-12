<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';

class SessionPayment extends Controller {
    private $sessionPaymentModel;

    public function __construct() {
        $this->sessionPaymentModel = $this->model('M_SessionPayment');
    }

    public function createCheckoutSession() {
        header('Content-Type: application/json');
        
        $jsonData = file_get_contents('php://input');
        $postData = json_decode($jsonData, true);

        \Stripe\Stripe::setApiKey('sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg');

        try {
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'lkr',
                        'unit_amount' => $postData['amount'] * 100,
                        'product_data' => [
                            'name' => 'Academy Fee - ' . $postData['payment_month'],
                        ],
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'metadata' => [
                    'payment_month' => $postData['payment_month'],
                    'amount' => $postData['amount']
                ],
                'success_url' => URLROOT . '/academyfee/paymentSuccess?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => URLROOT . '/pages/payfee',
            ]);

            echo json_encode(['id' => $session->id]);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function paymentSuccess() {
        if (!isset($_GET['session_id'])) {
            redirect('pages/payfee');
            return;
        }

        \Stripe\Stripe::setApiKey('sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg');
        $session = \Stripe\Checkout\Session::retrieve($_GET['session_id']);

        if ($session->payment_status === 'paid') {
            $paymentData = [
                'player_id' => $_SESSION['user_id'],
                'payment_month' => $session->metadata->payment_month,
                'amount' => $session->metadata->amount,
                'payment_date' => date('Y-m-d H:i:s'),
                'payment_method' => 'Stripe',
                'transaction_id' => $session->payment_intent,
                'payment_status' => 'Completed'
            ];

            if ($this->M_SessionPayment->addPayment($paymentData)) {
                redirect('pages/payfee');
            }
        }
    }
}
