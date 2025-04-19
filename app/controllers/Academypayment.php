<?php
class Academypayment extends Controller {
    private $academyPaymentModel;

    public function __construct() {
        $this->academyPaymentModel = $this->model('M_AcademyPayment');
    }

    public function index() {
        $currentMonth = date('F');
        $currentYear = date('Y');
        $paidPayments = $this->academyPaymentModel->getPaidPaymentsByMonthYear($currentMonth, $currentYear);
        $pendingPayments = $this->academyPaymentModel->getPendingPaymentsByMonthYear($currentMonth, $currentYear);

        $data = [
            'paidPayments' => $paidPayments,
            'pendingPayments' => $pendingPayments
        ];

        $this->view('manager/academy/payment', $data);
    }

    public function filterPayments() {
        $month = $_POST['month'] ?? date('F');
        $year = $_POST['year'] ?? date('Y');
        
        $paidPayments = $this->academyPaymentModel->getPaidPaymentsByMonthYear($month, $year);
        $pendingPayments = $this->academyPaymentModel->getPendingPaymentsByMonthYear($month, $year);

        $data = [
            'paidPayments' => $paidPayments,
            'pendingPayments' => $pendingPayments
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function getPaymentsByMonth() {
        // Get the month and year from the POST request
        $month = isset($_POST['month']) ? $_POST['month'] : date('F');
        $year = isset($_POST['year']) ? $_POST['year'] : date('Y');
        
        // Validate inputs
        if (!$month || !$year) {
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Month and year are required',
                'paidPayments' => [],
                'pendingPayments' => []
            ]);
            return;
        }
        
        // Get payments from the model
        $paidPayments = $this->academyPaymentModel->getPaidPaymentsByMonthYear($month, $year);
        $pendingPayments = $this->academyPaymentModel->getPendingPaymentsByMonthYear($month, $year);
        
        // Return the filtered data
        header('Content-Type: application/json');
        echo json_encode([
            'paidPayments' => $paidPayments,
            'pendingPayments' => $pendingPayments
        ]);
    }
}
