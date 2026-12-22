<?php
class NotifyLK {
    private $apiKey;
    private $userId;
    private $sandbox;

    public function __construct() {
        // Use test credentials for sandbox/test mode
        $this->apiKey = NOTIFYLK_API_KEY; // defined in app/config/config.local.php
        $this->userId = '29392';      // Replace with your actual User ID
        $this->sandbox = true;                // Set to true for test mode
    }

    public function sendSMS($phone, $message) {
        // Format the phone number
        $phone = $this->formatPhoneNumber($phone);
        
        // API endpoint - use sandbox for testing
        $url = $this->sandbox 
            ? 'https://api.notify.lk/api/v1/send-sandbox' 
            : 'https://api.notify.lk/api/v1/send';
        
        // Prepare data
        $data = [
            'user_id' => $this->userId,
            'api_key' => $this->apiKey,
            'sender_id' => 'NotifyDEMO', // Use your registered sender ID or default
            'to' => $phone,
            'message' => $message
        ];
        
        // Send the request
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }
    
    private function formatPhoneNumber($phone) {
        // Remove any non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Remove leading zero if present
        if (substr($phone, 0, 1) === '0') {
            $phone = substr($phone, 1);
        }
        
        // Add Sri Lanka country code if not already present
        if (substr($phone, 0, 2) !== '94') {
            $phone = '94' . $phone;
        }
        
        return $phone;
    }
}