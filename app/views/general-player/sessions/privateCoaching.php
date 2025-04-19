<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Coaching</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/sessions/privateCoaching.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/calendar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <script>

        const userId = <?php echo isset($_SESSION['user_id']) ? json_encode($_SESSION['user_id']) : 'null'; ?>;
    </script>

    <header class="header-background">
        <img src="/GPA-FrontEnd/public/images/privateCoaching1.jpg" alt="Background Image">
        <div class="header-text">
            <h2>PRIVATE COACHING</h2>
            <!-- <p>The Club Cricket Academy have an unrivalled team of dynamic, experienced coaches with a huge amount of relevant and current coaching experience in the game.</p> -->
        </div>
    </header>
        <div class="selects-container">
            <div class="select-group">
                <div class="venue-select-group">
                <label for="venue-select">Net:</label>
                <select id="venue-select">
                <option value="" disabled selected style="font-size: 15px;">- Select -</option>
<!--                     <option value="Net A - Machine" style="font-size: 15px;">Net A (With Bowling Machine)</option>
 -->                    <option value="Net A">Net A</option>
                    <option value="Net B">Net B</option>
                    <option value="Net C">Net C</option>
                    <option value="Net D">Net D</option>
                </select>
                </div>
                <div class="coach-select-group">               
                <label for="coach-select">Coach:</label>
                <select id="coach-select">
                <option value="" disabled selected>- Select -</option>
                    <?php foreach ($data['coaches'] as $coach): ?>
                        <option value="<?php echo $coach->coachId; ?>" 
                                data-name="<?php echo htmlspecialchars($coach->name); ?>"
                                data-specialties="<?php echo htmlspecialchars($coach->specialties); ?>"
                                data-rate="<?php echo $coach->chargePerHour; ?>"
                                data-image="<?php echo htmlspecialchars($coach->image); ?>">
                                <?php echo htmlspecialchars($coach->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                </div>
            </div>
            <div class="coach-card">
                <img src="${coachImage}" alt="${coachName}">
                <div class="coach-card-details">
                    <h4>${coachName}</h4>
                    <p><strong>Specialty:</strong> ${coachSpecialties}</p>
                    <p><strong>Charge:</strong> Rs. ${coachRate}/hr</p>
                </div>
            </div>
            </div>
 
    <!-- Container for calendar and booking details -->
    <div class="booking-container">
        <!-- Include the calendar component -->
        <div class="calendar-container">
        <div class="calendar-top">
            <!-- <i class="fa fa-calendar-check" aria-hidden="true"></i> -->
             <p class="current-date">27 Tuesday</p><span> , </span><p class="current-monthyear">January 2024</p> 
        </div>
        <div class="calendar-header">
        <button id="prev-month" aria-label="Previous Month">&lt;</button>
            <p id="current-month" aria-live="polite">July 2024</p>
            <button id="next-month" aria-label="Next Month">&gt;</button>
        </div>
        <div class="calendar-body">
            <div class="calendar-weekdays" role="rowgroup">
                <div role="columnheader">Sun</div>
                <div role="columnheader">Mon</div>
                <div role="columnheader">Tue</div>
                <div role="columnheader">Wed</div>
                <div role="columnheader">Thu</div>
                <div role="columnheader">Fri</div>
                <div role="columnheader">Sat</div>
                
            </div>
            <div class="calendar-grid" id="calendar-grid" role="grid"></div>
        </div>
        <div class="time-slots" id="time-slots" role="group"></div>
    </div>

        <!-- Booking Details -->
        <div class="booking-details-section">
            <h3>Booking Details</h3>
            <ul id="booking-details-list"></ul>
            <div class="total-price">
                <span>Total Price:</span>
                <span id="total-price-value">Rs. 0.00</span>
            </div>
            <button id="request-button">Continue</button>
        </div>
    </div>
    <div id="requestModal" style="display: none;" >
        <div id="request-content">
            <p>Are you sure you want to book the following session(s)?</p>
            <div id="request-booking-details" class="booking-details"></div> <!-- Add this container -->
            <div class="refund-details">
                <ul>
                <li>Note: Cancellations must be made at least 2 days in advance for a full refund. </li>
                    
                </ul>
            </div>
                <div class="buttons">
                    <button id="confirmYes" class="confirm-button yes-button">Yes</button>
                    <button id="confirmNo" class="confirm-button no-button">No</button>
                </div>
        </div>
    </div>        
        <!--  General Popup Modal 
        <div id="messageModal" class="popup" style="display: none;">
            <div id="content">
                <p>Request sent!</p>
                <p>Your request for private coaching session(s) has been sent successfully. 
                    We will notify you once the coach confirms availability.</p>
                    <button id="modalOkButton" class="modalOkButton">OK</button>
            </div>
        </div> -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
    const coachSelect = document.getElementById('coach-select');
    const coachCard = document.querySelector('.coach-card');

    coachSelect.addEventListener('change', () => {
        const selectedOption = coachSelect.options[coachSelect.selectedIndex];
        const coachValue = selectedOption.value;

        if (!coachValue) {
            // If no coach is selected, display a placeholder message
            coachCard.innerHTML = `
                <h4>No coach is selected yet</h4>
            `;
        } else {
            // Display the selected coach's details
            const coachName = selectedOption.getAttribute('data-name');
            const coachSpecialties = selectedOption.getAttribute('data-specialties');
            const coachRate = selectedOption.getAttribute('data-rate');
            const coachImage = selectedOption.getAttribute('data-image');

            coachCard.innerHTML = `
                <img src="${coachImage}" alt="${coachName}">
                <div class="coach-card-details">
                    <h4>${coachName}</h4>
                    <p><strong>Specialty:</strong> ${coachSpecialties}</p>
                    <p><strong>Charge:</strong> Rs. ${coachRate}/hr</p>
                </div>
            `;
        }
    });

    // Trigger change event on page load to set the initial coach card details
    coachSelect.dispatchEvent(new Event('change'));
});

</script>
    <script>
        // Ensure the JavaScript is executed after the DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            initializePrivateCoaching(); 
        });
    </script>
    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time(); ?>"></script>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js?v=<?php echo time(); ?>"></script>
    <script src="/GPA-FrontEnd/public/js/general-player/sessions/privateCoaching.js?v=<?php echo time(); ?>"></script>
</body>

</html>