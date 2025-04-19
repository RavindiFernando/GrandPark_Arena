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
    
    public function recordPhysicalPayment() {
        // Check if request is POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            return;
        }
        
        // Get form data
        $playerId = $_POST['player_id'] ?? '';
        $paymentMonth = $_POST['payment_month'] ?? '';
        $paymentYear = $_POST['payment_year'] ?? '';
        $amount = $_POST['amount'] ?? '';
        $paymentDate = $_POST['payment_date'] ?? date('Y-m-d');
        $paymentMethod = $_POST['payment_method'] ?? 'Cash';
        $transactionId = $_POST['transaction_id'] ?? '';
        
        // Validate required fields
        if (empty($playerId) || empty($paymentMonth) || empty($paymentYear) || empty($amount)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            return;
        }
        
        // Prepare payment data
        $paymentData = [
            'player_id' => $playerId,
            'payment_month' => $paymentMonth,
            'payment_year' => $paymentYear,
            'amount' => $amount,
            'payment_date' => $paymentDate,
            'payment_method' => $paymentMethod,
            'transaction_id' => $transactionId
        ];
        
        // Add payment to database
        $success = $this->academyPaymentModel->addPayment($paymentData);
        
        // Return response
        header('Content-Type: application/json');
        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Payment recorded successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to record payment']);
        }
    }
}
