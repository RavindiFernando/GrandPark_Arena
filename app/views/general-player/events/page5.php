<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../../public/css/general-player/events/page5/page5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <title>Document</title>
</head>
<body>
<!--
<script>
    // Retrieve the data when needed in page5.php
const storedSessionData = localStorage.getItem('sessionData');

if (storedSessionData) {
    const sessionDetails = JSON.parse(decodeURIComponent(storedSessionData));
    console.log("Retrieved session details:", sessionDetails);
    // Use sessionDetails as needed in your code
}

    </script>
-->

<script>
document.addEventListener('DOMContentLoaded', () => {
    const storedSessionData = localStorage.getItem('sessionData');
    if (storedSessionData) {
        const sessionDetails = JSON.parse(decodeURIComponent(storedSessionData));
        const container = document.getElementById('session-details-container');
        if (container) {
            const sessionHTML = `
                <div>
                    <p><strong>Date:</strong> ${sessionDetails.date}</p>
                    <p><strong>Time:</strong> ${sessionDetails.time}</p>
                    <p><strong>Venue:</strong> ${sessionDetails.venue}</p>
                </div>
            `;
            container.innerHTML = sessionHTML;
        } else {
            console.error("Session details container not found.");
        }
    } else {
        console.log("No session data found in local storage.");
    }
});

    </script>



<!--

<div class="cancelationContainer">
    <h2 class="cancelTitle">Confirm Cancellation!</h2>
    <p class="cancelSubtitle">Are you sure you want to permanently cancel this session?</p>

   
    <div id="session-details-container">
       
    </div>

    <div class="sessionDetails">
        <div class="sessionDate">Sunday <br> 11 Aug 24</div>
        <div class="sessionTime">10:00 - 11:00</div>
        <div class="sessionVenue">Net A</div>
        <div class="sessionInstructor"></div>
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
-->



<div class="cancelationContainer">
        <h2 class="cancelTitle">Cancellation!</h2>
        
        <div id="session-details-container">
            <!-- Session details will appear here -->
        </div>
        <b><p class="cancelSubtitle">Are you sure you want to permanently cancel this session?</p></b>
        <label for="cancelReason" class="reasonLabel">Please let us know why you're cancelling?</label>
        <textarea id="cancelReason" class="cancelReasonInput" rows="2"></textarea>
        <div class="but">
        <div class="button-container" id="button-container2">
                <div class="button-data" data-text="Back" data-variant="primary"> </div>
                
            </div> 
            <br>
        <div class="button-container" id="button-container3">
                <div class="button-data" data-text="Submit" data-variant="secondary"> </div>
                
            </div>
    </div>






<script src="../../../../public/js/general-player/events/page5/page5.js"></script>
<script type="module" src="../../../../public/js/components/buttons.js"></script>
    
</body>
</html>