<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';

class AcademyFee extends Controller {
    private $academyPaymentModel;

    public function __construct() {
        $this->academyPaymentModel = $this->model('M_AcademyPayment');
    }

    public function getFeeAmount() {
        header('Content-Type: application/json');
        
        try {
            if (!isset($_SESSION['user_id'])) {
                echo json_encode(['error' => 'User not logged in']);
                return;
            }
            
            $playerId = $_SESSION['user_id'];
            $ageCategory = $this->academyPaymentModel->getPlayerAgeCategory($playerId);
            
            if (!$ageCategory) {
                echo json_encode(['error' => 'Age category not found for your player profile. Please contact administration.']);
                return;
            }
            
            $feeAmount = $this->academyPaymentModel->getFeeAmountByCategory($ageCategory);
            
            if ($feeAmount === null) {
                echo json_encode(['error' => 'Fee amount not defined for your age category: ' . $ageCategory . '. Please contact administration.']);
                return;
            }
            
            echo json_encode([
                'amount' => $feeAmount,
                'age_category' => $ageCategory
            ]);
        } catch (Exception $e) {
            echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
        }
    }
    
    
    public function createCheckoutSession() {
        header('Content-Type: application/json');
        
        $jsonData = file_get_contents('php://input');
        $postData = json_decode($jsonData, true);

        // Verify the amount matches the player's category fee
        $playerId = $_SESSION['user_id'];
        $ageCategory = $this->academyPaymentModel->getPlayerAgeCategory($playerId);
        $correctFeeAmount = $this->academyPaymentModel->getFeeAmountByCategory($ageCategory);
        
        if ($postData['amount'] != $correctFeeAmount) {
            echo json_encode(['error' => 'Invalid payment amount']);
            return;
        }

        \Stripe\Stripe::setApiKey('sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg');

        try {
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'lkr',
                        'unit_amount' => $postData['amount'] * 100,
                        'product_data' => [
                            'name' => 'Academy Fee - ' . $postData['payment_month'] . ' ' . $postData['payment_year'],
                        ],
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'metadata' => [
                   'payment_month' => $postData['payment_month'],
                'payment_year' => $postData['payment_year'],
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
        // Existing code remains the same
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
                'payment_year' => $session->metadata->payment_year,
                'amount' => $session->metadata->amount,
                'payment_date' => date('Y-m-d H:i:s'),
                'payment_method' => 'Stripe',
                'transaction_id' => $session->payment_intent,
                'payment_status' => 'Completed'
            ];

            if ($this->academyPaymentModel->addPayment($paymentData)) {
                redirect('pages/payfee');
            }
        }
    }

    public function getPaidMonths() {
        header('Content-Type: application/json');
        
        try {
            if (!isset($_SESSION['user_id'])) {
                echo json_encode(['error' => 'User not logged in']);
                return;
            }
            
            $playerId = $_SESSION['user_id'];
            $year = isset($_GET['year']) ? $_GET['year'] : date('Y');
            
            $paidMonths = $this->academyPaymentModel->getPaidMonths($playerId, $year);
            
            echo json_encode([
                'paidMonths' => $paidMonths
            ]);
        } catch (Exception $e) {
            echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
        }
    }


    public function getPendingPayments() {
        if (!isLoggedIn()) {
            echo json_encode(['error' => 'User not logged in']);
            return;
        }
        
        $playerId = $_SESSION['user_id'];
        $currentYear = date('Y');
        $currentMonth = date('n');
        
        $pendingPayments = $this->academyPaymentModel->getPendingPayments($playerId, $currentYear, $currentMonth);
        
        header('Content-Type: application/json');
        echo json_encode(['pendingPayments' => $pendingPayments]);
    }
    
    
}
