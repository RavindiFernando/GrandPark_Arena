<?php
class Academypayment extends Controller {
    private $academyPaymentModel;

    public function __construct() {
        $this->academyPaymentModel = $this->model('M_AcademyPayment');
    }

    public function index() {
        $currentMonth = date('F');
        $paidPayments = $this->academyPaymentModel->getPaidPayments($currentMonth);
        $pendingPayments = $this->academyPaymentModel->getPendingPayments($currentMonth);

        $data = [
            'paidPayments' => $paidPayments,
            'pendingPayments' => $pendingPayments
        ];

        $this->view('manager/academy/payment', $data);
    }

    public function filterPayments() {
        $month = $_POST['month'] ?? date('F');
        
        $paidPayments = $this->academyPaymentModel->getPaidPayments($month);
        $pendingPayments = $this->academyPaymentModel->getPendingPayments($month);

        $data = [
            'paidPayments' => $paidPayments,
            'pendingPayments' => $pendingPayments
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
