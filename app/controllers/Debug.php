<?php
class Debug extends Controller {
   
    public function process() {
        // Enable direct output
        header('Content-Type: text/html');
        
        echo "<h1>Processing Test Bookings</h1>";
        echo "<pre>";
        
        // Create test bookings if none exist
        if (!isset($_SESSION['pending_bookings']) || empty($_SESSION['pending_bookings'])) {
            echo "Creating test bookings...\n";
            
            // Create sample test data
            $_SESSION['pending_bookings'] = [
                [
                    'playerId' => 'P0010',
                    'coachId' => 'C001',
                    'date' => '2025-04-30',
                    'startTime' => '14:00:00',
                    'endTime' => '15:00:00',
                    'venue' => 'Net A',
                    'status' => 'Upcoming',
                    'type' => 'Private Coaching',
                    'totalAmount' => 2500.00,
                    'amountPaid' => 2500.00
                ],
                [
                    'playerId' => 'P0010',
                    'coachId' => 'C001',
                    'date' => '2025-04-30',
                    'startTime' => '15:00:00',
                    'endTime' => '16:00:00',
                    'venue' => 'Net A',
                    'status' => 'Upcoming',
                    'type' => 'Private Coaching',
                    'totalAmount' => 2500.00,
                    'amountPaid' => 2500.00
                ]
            ];
        }
        
        $bookings = $_SESSION['pending_bookings'];
        $testTransactionId = 'TEST-TRANS-' . time();
        
        echo "Found " . count($bookings) . " bookings to process\n";
        echo "Using test transaction ID: " . $testTransactionId . "\n\n";
        
        // Process each booking individually with detailed output
        $successCount = 0;
        $failedBookings = [];
        
        foreach ($bookings as $index => $booking) {
            echo "======= PROCESSING BOOKING #" . ($index + 1) . " =======\n";
            echo "Booking details:\n";
            print_r($booking);
            
            // Create a unique transaction ID for each booking
            $uniqueTransactionId = $testTransactionId . '-' . ($index + 1);
            echo "Using transaction ID: " . $uniqueTransactionId . "\n";
            
            try {
                // Direct database operations for clarity
                $db = new Database();
                
                // Generate a unique reference code
                $bookingRef = 'REF-' . uniqid() . '-' . rand(1000, 9999);
                echo "Generated booking reference: " . $bookingRef . "\n";
                
                // Check if this slot is already booked
                $db->query('SELECT COUNT(*) as count FROM privateSession 
                           WHERE date = :date AND startTime = :startTime 
                           AND venue = :venue AND status NOT IN ("Completed", "Cancelled")');
                $db->bind(':date', $booking['date']);
                $db->bind(':startTime', $booking['startTime']);
                $db->bind(':venue', $booking['venue']);
                $db->execute();
                $result = $db->single();
                
                if ($result && isset($result->count) && $result->count > 0) {
                    echo "ERROR: This slot is already booked!\n";
                    $failedBookings[] = $booking;
                    continue;
                }
                
                echo "Slot is available. Proceeding with insertion...\n";
                
                // Insert private session
                $query = 'INSERT INTO privateSession (coachId, playerId, date, startTime, venue, status, type, totalAmount, amountPaid, referenceCode) 
                         VALUES (:coachId, :playerId, :date, :startTime, :venue, :status, :type, :totalAmount, :amountPaid, :referenceCode)';
                
                echo "Using query: " . $query . "\n";
                $db->query($query);
                
                $db->bind(':coachId', $booking['coachId']);
                $db->bind(':playerId', $booking['playerId']);
                $db->bind(':date', $booking['date']);
                $db->bind(':startTime', $booking['startTime']);
                $db->bind(':venue', $booking['venue']);
                $db->bind(':status', $booking['status']);
                $db->bind(':type', $booking['type']);
                $db->bind(':totalAmount', $booking['totalAmount']);
                $db->bind(':amountPaid', $booking['amountPaid']);
                $db->bind(':referenceCode', $bookingRef);
                
                echo "All parameters bound.\n";
                
                $result = $db->execute();
                if (!$result) {
                    echo "ERROR inserting private session: PDO error\n";
                    
                    // Try to get error info
                    try {
                        $errorInfo = $db->stmt->errorInfo();
                        echo "PDO Error Info: " . print_r($errorInfo, true) . "\n";
                    } catch (Exception $e) {
                        echo "Couldn't get PDO error: " . $e->getMessage() . "\n";
                    }
                    
                    $failedBookings[] = $booking;
                    continue;
                }
                
                echo "Private session inserted successfully\n";
                
                // Get the generated ID
                $db->query('SELECT privateSessionId FROM privateSession WHERE referenceCode = :referenceCode');
                $db->bind(':referenceCode', $bookingRef);
                $db->execute();
                $sessionResult = $db->single();
                
                if (!$sessionResult || !isset($sessionResult->privateSessionId)) {
                    echo "ERROR: Failed to retrieve the generated session ID\n";
                    $failedBookings[] = $booking;
                    continue;
                }
                
                $privateSessionId = $sessionResult->privateSessionId;
                echo "Retrieved privateSessionId: " . $privateSessionId . "\n";
                
                // Get the highest payment ID - FIXED VERSION
                $db->query('SELECT MAX(CAST(SUBSTRING(paymentId, 4) AS UNSIGNED)) as maxId FROM sessionPayment');
                $db->execute();
                $maxResult = $db->single();
                
                // Generate the next payment ID
                $nextId = 1;
                if ($maxResult && isset($maxResult->maxId) && $maxResult->maxId > 0) {
                    $nextId = $maxResult->maxId + 1;
                }
                
                // Format the payment ID with leading zeros
                $paymentId = 'PAY' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
                echo "Generated payment ID: " . $paymentId . "\n";
                
                // Insert payment record WITH explicit payment ID
                $paymentQuery = 'INSERT INTO sessionPayment (paymentId, privateSessionId, playerId, amount, paymentDate, paymentStatus, transactionId) 
                            VALUES (:paymentId, :privateSessionId, :playerId, :amount, :paymentDate, :paymentStatus, :transactionId)';
                
                echo "Using payment query: " . $paymentQuery . "\n";
                $db->query($paymentQuery);
                
                $db->bind(':paymentId', $paymentId);
                $db->bind(':privateSessionId', $privateSessionId);
                $db->bind(':playerId', $booking['playerId']);
                $db->bind(':amount', $booking['totalAmount']);
                $db->bind(':paymentDate', date('Y-m-d H:i:s'));
                $db->bind(':paymentStatus', 'Completed');
                $db->bind(':transactionId', $uniqueTransactionId);
                
                echo "All payment parameters bound. Payment ID = " . $paymentId . "\n";
                
                $paymentResult = $db->execute();
                if (!$paymentResult) {
                    echo "ERROR inserting payment record: PDO error\n";
                    
                    // Try to get error info
                    try {
                        $errorInfo = $db->stmt->errorInfo();
                        echo "PDO Error Info: " . print_r($errorInfo, true) . "\n";
                    } catch (Exception $e) {
                        echo "Couldn't get PDO error: " . $e->getMessage() . "\n";
                    }
                    
                    $failedBookings[] = $booking;
                    continue;
                }
                
                echo "Payment record inserted successfully\n";
                $successCount++;
                
            } catch (Exception $e) {
                echo "EXCEPTION: " . $e->getMessage() . "\n";
                echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
                $failedBookings[] = $booking;
            }
            
            echo "======= FINISHED PROCESSING BOOKING #" . ($index + 1) . " =======\n\n";
        }
        
        // Summary
        echo "SUMMARY:\n";
        echo "Total bookings: " . count($bookings) . "\n";
        echo "Successful: " . $successCount . "\n";
        echo "Failed: " . count($failedBookings) . "\n";
        
        if (!empty($failedBookings)) {
            echo "\nFAILED BOOKINGS:\n";
            foreach ($failedBookings as $index => $booking) {
                echo "Failed booking #" . ($index + 1) . ":\n";
                print_r($booking);
            }
        }
        
        echo "</pre>";
        
        // Add a link to go back to the debug page
        echo "<a href='/GPA-FrontEnd/debug/log'>Back to Debug Log</a>";
    }
}