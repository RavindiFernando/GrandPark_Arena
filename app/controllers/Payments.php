<?php
class Payments extends Controller {
    private $paymentModel;

    public function __construct() {
        $this->paymentModel = $this->model('Payment');
    }

    public function history($month = null) {
        if (!$month) {
            $month = date('F'); // Current month if none specified
        }

        $data = [
            'paidPayments' => $this->paymentModel->getPaidPayments($month),
            'pendingPayments' => $this->paymentModel->getPendingPayments($month)
        ];

        $this->view('manager/academy/payment', $data);
    }

    public function getPaymentsByMonth() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $month = $_POST['month'];
            
            $data = [
                'paidPayments' => $this->paymentModel->getPaidPayments($month),
                'pendingPayments' => $this->paymentModel->getPendingPayments($month)
            ];

            echo json_encode($data);
            exit;
        }
    }
}
