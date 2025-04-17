<?php
require_once APPROOT . '/helpers/NotifyLK.php';

class SMSNotification extends Controller {
    private $notifyLK;
    
    public function __construct() {
        $this->notifyLK = new NotifyLK();
    }
    
    public function sendBookingConfirmation($privateSessionId, $phone, $bookingDetails) {
        // Prepare message
        $message = "Your booking #" . $privateSessionId . " has been confirmed!\n" . 
                   "Date: " . $bookingDetails['date'] . "\n" .
                   "Time: " . $bookingDetails['startTime'] . "\n" . 
                   "Venue: " . $bookingDetails['venue'] . "\n" .
                   "Amount Paid: Rs. " . $bookingDetails['totalAmount'];
        
        // Send SMS
        $result = $this->notifyLK->sendSMS($phone, $message);
        
        return $result;
    }
}