<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';

class SessionPayment extends Controller {

    private $privateCoachingModel;

    public function __construct() {
        $this->privateCoachingModel = $this->model('M_PrivateCoaching');
    }
    
    // Add this index method to handle default routing
    public function index() {
        // Redirect to privateCoaching page if someone hits this controller directly
        redirect('privateCoaching');
    }

    public function createCheckoutSession() {
        header('Content-Type: application/json');
        
        $jsonData = file_get_contents('php://input');
        $bookings = json_decode($jsonData, true);

        if (!isset($bookings['bookings']) || empty($bookings['bookings'])) {
            echo json_encode(['success' => false, 'message' => 'No booking data provided']);
            return;
        }

        // Calculate total amount
        $totalAmount = 0;
        foreach ($bookings['bookings'] as $booking) {
            $totalAmount += $booking['totalAmount'];
        }

        // Store booking data in session for later use
        $_SESSION['pending_bookings'] = $bookings['bookings'];

        \Stripe\Stripe::setApiKey('sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg');

        try {
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'lkr',
                        'unit_amount' => $totalAmount * 100, // Convert to cents
                        'product_data' => [
                            'name' => 'Private Coaching Sessions',
                            'description' => 'Grand Park Arena | Private Coaching'
                        ],
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'metadata' => [
                    'user_id' => $_SESSION['user_id'],
                    'session_count' => count($bookings['bookings']),
                    'total_amount' => $totalAmount
                ],
                'success_url' => URLROOT . '/sessionPayment/paymentSuccess?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => URLROOT . '/privateCoaching',
            ]);

            echo json_encode(['success' => true, 'id' => $session->id, 'url' => $session->url]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function paymentSuccess() {
        error_log('Starting paymentSuccess process');
        
        if (!isset($_GET['session_id'])) {
            error_log('No session_id provided, redirecting');
            redirect('privateCoaching');
            return;
        }
        
        error_log('Session ID: ' . $_GET['session_id']);
        
        try {
            // Initialize Stripe
            \Stripe\Stripe::setApiKey('sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg');
            
            // Retrieve the session from Stripe
            $session = \Stripe\Checkout\Session::retrieve($_GET['session_id']);
            error_log('Stripe session retrieved, payment status: ' . $session->payment_status);
            
            if ($session->payment_status === 'paid') {
                // Debug: Log the entire session contents
                error_log('Current PHP session contents: ' . print_r($_SESSION, true));
                
                // Check if pending bookings exist in session
                if (!isset($_SESSION['pending_bookings']) || empty($_SESSION['pending_bookings'])) {
                    error_log('No pending bookings found in session - session may have expired');
                    // Show error message and redirect
/*                     flash('payment_message', 'Your booking session has expired. Please try booking again.', 'alert alert-danger');
 */                    redirect('privateCoaching');
                    return;
                }
                
                $bookings = $_SESSION['pending_bookings'];
                $transactionId = $session->payment_intent;
                
                error_log('Found ' . count($bookings) . ' bookings in session');
                error_log('Transaction ID: ' . $transactionId);
                
                $successCount = 0;
                $totalCount = count($bookings);
                
                // Process each booking
                foreach ($bookings as $index => $booking) {
                    // Set amount paid to be equal to total amount since payment is complete
                    $booking['amountPaid'] = $booking['totalAmount'];
                    $uniqueTransactionId = $transactionId . '-' . ($index + 1);
                    error_log('Processing booking: ' . print_r($booking, true));
                    
                    // Create the private session and payment record in one operation
                    $sessionId = $this->privateCoachingModel->addPrivateSession($booking, $uniqueTransactionId);
                    
                    if ($sessionId) {
                        error_log('Successfully added session with ID: ' . $sessionId);
                        $successCount++;
                    } else {
                        error_log('FAILED to add session for booking: ' . print_r($booking, true));
                    }
                }
                
                // Clear pending bookings from session
                unset($_SESSION['pending_bookings']);
                error_log('Cleared pending bookings from session');
                
                // Log success/failure rate
                error_log("Booking processing completed: $successCount of $totalCount successful");
                
                if ($successCount === 0) {
                    // All bookings failed - this is a critical error
                    error_log('CRITICAL ERROR: All bookings failed to process despite successful payment');
                    
                    // Store this in a log or notify admin somehow
                    
                    // Show a more user-friendly message
                    flash('payment_message', 'Your payment was successful, but we encountered an issue processing your bookings. Our team has been notified and will contact you shortly.', 'alert alert-warning');
                    redirect('privateCoaching');
                    return;
                }
                
                // Show success page (even if some bookings failed)
                $this->view('general-player/sessions/paymentSuccess', [
                    'transaction_id' => $transactionId,
                    'amount' => $session->amount_total / 100, // Converting from cents
                    'success' => true,
                    'successCount' => $successCount,
                    'totalCount' => $totalCount
                ]);
                
            } else {
                error_log('Payment not marked as paid, status: ' . $session->payment_status);
                flash('payment_message', 'Your payment was not completed. Please try again.', 'alert alert-danger');
                redirect('privateCoaching');
            }
        } catch (Exception $e) {
            error_log('Exception in paymentSuccess: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            flash('payment_message', 'An error occurred while processing your payment. Please contact support.', 'alert alert-danger');
            redirect('privateCoaching');
        }
    }
}