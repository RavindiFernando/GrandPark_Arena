<?php
class Payment extends Controller {
    public function __construct() {
        $this->paymentModel = $this->model('PaymentModel');
    }

    public function index() {
        $total = isset($_GET['total']) ? $_GET['total'] : null;
        $_SESSION['cart_total'] = $total;
        
        $data = [
            'total' => $total
        ];

        $this->view('general-player/sessions/payment', $data);
    }

    public function processPayment() {
        // Handle Stripe payment processing here
    }

    public function success() {
        // Handle successful payment
        $this->view('academy-player/academy/payment-success');
    }

    public function cancel() {
        // Handle cancelled payment
        redirect('Cart');
    }
}
