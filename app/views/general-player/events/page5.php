<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player','General-Player'])
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page5/page5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <title>Document</title>
</head>
<body>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Get the 'eventId' from the URL
    const urlParams = new URLSearchParams(window.location.search);
    const eventId = urlParams.get('eventId'); // Get the eventId from the URL

    // Check if eventId is available
    if (eventId) {
        // Set the hidden input field with the eventId
        document.querySelector('input[name="eventId"]').value = eventId;

        // Update the form action dynamically with the eventId in the URL
        const form = document.querySelector('form');
        form.action = `../../../controllers/EventController/deleteEvent?eventId=${eventId}`;
    } else {
        console.log("No eventId found in the URL.");
    }
});
</script>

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
        <form action="../../../controllers/EventController/deleteEvent" method="POST">
            <input type="hidden" name="eventId"> <!-- This value will be populated by JS -->
            <div class="button-container" id="button-container3">
                <div class="button-data" data-text="Submit" data-variant="secondary"> </div>
            </div>
        </form>
    </div>
</div>

<script src="/GPA-FrontEnd/public/js/general-player/events/page5/page5.js"></script>
<script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>

</body>
</html>
