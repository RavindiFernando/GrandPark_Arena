<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../../public/css/general-player/events/page5/page5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <title>Document</title>
</head>
<body>
<?php
// Accept and process the JSON data sent via Fetch
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    // Access the details
    $date = $data['date'];
    $time = $data['time'];
    $type = $data['type'];
    $venue = $data['venue'];
    $status = $data['status'];
    $paymentStatus = $data['paymentStatus'];
    $payment = $data['payment'];

    // Example: echo or store these details in the database
    echo json_encode([
        'success' => true,
        'message' => "Data received: $date, $time, $type, $venue, $status, $paymentStatus, $payment"
    ]);
} else {
    // Prepare an error message
    $errorMessage = "No data received.";
    
    // Log the raw input for debugging
    error_log("Received data: " . file_get_contents('php://input')); // Logs to the PHP error log

    // Send error message as JSON response
    echo json_encode([
        'success' => false,
        'message' => $errorMessage,
        'rawInput' => file_get_contents('php://input') // Optionally include raw input for more context
    ]);
}
?>




<div class="cancelationModal"  >
    <div class="cancelationContainer">
        <h2 class="cancelTitle">Confirm Cancellation!</h2>
        <p class="cancelSubtitle">Are you sure you want to permanently cancel this session?</p>

        <div class="sessionDetails">
            <div class="sessionDate">Sunday <br> 11 Aug 24</div>
            <div class="sessionTime">10:00 - 11:00</div>
            <div class="sessionVenue">Net A</div>
            <div class="sessionInstructor">Vajira Sampath</div>
        </div>

        <p class="cancelPolicy">
            Once cancelled, this time slot will be made available to others. Depending on our cancellation policy, charges may apply.
        </p>

        <div class="paymentInfo">
            <div class="amountPaid">Amount Paid: <span class="amountValue">Rs. 3000.00</span></div>
            <div class="refundableAmount">Refundable Amount: <span class="amountValue">Rs. 3000.00</span></div>
        </div>

        <label for="cancelReason" class="reasonLabel">Please let us know why you're cancelling?</label>
        <textarea id="cancelReason" class="cancelReasonInput" rows="2"></textarea>

        <p class="policyDetails">
            <small>* Cancellations made at least 2 days in advance will be fully refunded. If cancelled less than 2 days before the session, a 30% fee will apply.</small>
        </p>

       <!-- <div class="cancelButtons">
            <button class="backButton" onclick="closeModal()">Back</button>
            <button class="confirmCancelButton">Cancel</button>
        </div>-->
        <div class="but">
        <div class="button-container" id="button-container2">
                <div class="button-data" data-text="Back" data-variant="primary"> </div>
                
            </div> 
            <br>
        <div class="button-container" id="button-container3">
                <div class="button-data" data-text="Submit" data-variant="secondary"> </div>
                
            </div>
            </div>
    </div>
</div>





<script src="../../../../public/js/general-player/events/page5/page5.js"></script>
<script type="module" src="../../../../public/js/components/buttons.js"></script>
    
</body>
</html>