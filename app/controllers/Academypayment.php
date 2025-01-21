<?php
class Academypayment extends Controller {
    private $paymentModel;

    public function __construct() {
        $this->paymentModel = $this->model('M_AcademyPayment');
    }

    public function index() {
        $currentMonth = date('F'); // Gets current month name
        
        // Set the current month as selected in the dropdown
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('month-select').value = '$currentMonth';
            });
        </script>";
        
        $paidPayments = $this->paymentModel->getPaymentsByMonth($currentMonth);
        $pendingPayments = $this->paymentModel->getPendingPayments($currentMonth);
    
        $data = [
            'paidPayments' => $paidPayments,
            'pendingPayments' => $pendingPayments,
            'currentMonth' => $currentMonth
        ];
    
        $this->view('manager/academy/payment', $data);
    }
    
    
    public function filterPayments() {
        header('Content-Type: application/json');
        
        if(isset($_POST['month'])) {
            $month = $_POST['month'];
            $paidPayments = $this->paymentModel->getPaymentsByMonth($month);
            $pendingPayments = $this->paymentModel->getPendingPayments($month);
            
            echo json_encode([
                'paid' => $paidPayments,
                'pending' => $pendingPayments
            ]);
        }
        exit();
    }
    
}
