<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/vendor/autoload.php';
require_once APPROOT . '/controllers/SMSNotification.php';
class SessionPayment extends Controller {

    private $privateCoachingModel;

    public function __construct() {
        $this->privateCoachingModel = $this->model('M_PrivateCoaching');
    }
    
    public function index() {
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
        if (!isset($_GET['session_id'])) {
            redirect('privateCoaching');
            return;
        }
        
        try {
            // Initialize Stripe
            \Stripe\Stripe::setApiKey('sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg');
            
            // Retrieve the session from Stripe
            $session = \Stripe\Checkout\Session::retrieve($_GET['session_id']);
            
            if ($session->payment_status === 'paid') {
                // Check if pending bookings exist in session
                if (!isset($_SESSION['pending_bookings']) || empty($_SESSION['pending_bookings'])) {
                    /* flash('payment_message', 'Your booking session has expired. Please try booking again.', 'alert alert-danger'); */
                    redirect('privateCoaching');
                    return;
                }
                
                $bookings = $_SESSION['pending_bookings'];
                $transactionId = $session->payment_intent;

                // Load required models
                $playerModel = $this->model('M_Player');
                $smsNotification = new SMSNotification();
                
                $successCount = 0;
                $failedBookings = [];
                $skippedBookings = [];
                $totalCount = count($bookings);
                
                // Process each booking independently
                foreach ($bookings as $index => $booking) {
                    try {
                        // Set amount paid to total amount
                        $booking['amountPaid'] = $booking['totalAmount'];
                        
                        // Create a unique transaction ID for each booking
                        $uniqueTransactionId = substr($transactionId, 0, 80) . '-' . ($index + 1);
                        
                        // Check if slot is already booked
                        $db = new Database();
                        $db->query('SELECT COUNT(*) as count FROM privateSession 
                                  WHERE date = :date AND startTime = :startTime 
                                  AND venue = :venue AND status NOT IN ("Completed", "Cancelled")');
                        $db->bind(':date', $booking['date']);
                        $db->bind(':startTime', $booking['startTime']);
                        $db->bind(':venue', $booking['venue']);
                        $db->execute();
                        $result = $db->single();
                        
                        if ($result && isset($result->count) && $result->count > 0) {
                            // Slot is already booked - mark as skipped
                            $skippedBookings[] = $booking;
                            continue;
                        }
                        
                        // Process this booking with its own transaction ID
                        $sessionId = $this->privateCoachingModel->addPrivateSession($booking, $uniqueTransactionId);
                        
                        if ($sessionId) {
                            $successCount++;

                            // Send SMS notification if session was created successfully
                            $player = $playerModel->getPlayerById($booking['playerId']);
                            
                            if ($player && isset($player->contactNumber)) {
                                // Send confirmation SMS
                                $smsResult = $smsNotification->sendBookingConfirmation(
                                    $sessionId,
                                    $player->contactNumber,
                                    $booking
                                );
                            }
                        } else {
                            $failedBookings[] = [
                                'booking' => $booking,
                                'error' => 'Failed to process booking'
                            ];
                        }
                        
                    } catch (Exception $e) {
                        $failedBookings[] = [
                            'booking' => $booking,
                            'error' => $e->getMessage()
                        ];
                    }
                }
                
                // Clear pending bookings from session
                unset($_SESSION['pending_bookings']);
                
                // Handle results
                if ($successCount === 0 && count($skippedBookings) === 0) {
                    // All bookings failed - critical error
                    flash('payment_message', 'Your payment was successful, but we encountered an issue processing your bookings. Our team has been notified and will contact you shortly.', 'alert alert-warning');
                    redirect('privateCoaching');
                    return;
                }
                
                // Show success page with appropriate message
                $viewData = [
                    'transaction_id' => $transactionId,
                    'amount' => $session->amount_total / 100, // Converting from cents
                    'success' => true,
                    'successCount' => $successCount,
                    'totalCount' => $totalCount,
                    'skippedCount' => count($skippedBookings)
                ];
                
                // If there were skipped bookings, add a message
                if (!empty($skippedBookings)) {
                    $viewData['skipped_message'] = 'Some of your requested slots were already booked and could not be processed.';
                }
                
                $this->view('general-player/sessions/paymentSuccess', $viewData);
                
            } else {
                flash('payment_message', 'Your payment was not completed. Please try again.', 'alert alert-danger');
                redirect('privateCoaching');
            }
        } catch (Exception $e) {
            flash('payment_message', 'An error occurred while processing your payment. Please contact support.', 'alert alert-danger');
            redirect('privateCoaching');
        }
    }
}