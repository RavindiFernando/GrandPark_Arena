<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player','General-Player'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page2/style.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/calendar.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/events/page2/booking.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css?v=<?php echo time();?>">
    <title>Booking Event Form</title>
</head>
<body>
<style>
.error-message {
    color: red;
    font-weight: bold;
    margin-bottom: 10px;
    padding: 1px;
    background-color: #646262;
    
    border-radius: 5px;
}

.request1{

    background-color: #606060;
    color: whitesmoke;
    padding: 8px 5px;
    margin-top: 20px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 1px 1px 1px #000000;
    transition: background-color 0.3s, box-shadow 0.3s;
    align-items: center;


}
.request1:hover {
    background-color: #515151;
    box-shadow: 0 4px 6px rgb(134, 134, 134);
}

.request1:active {
    background-color: #707070;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}


/* calander css*/

</style>

<?php include APPROOT. '/views/components/navbar.php'; ?>
<!-- <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script> -->
<!--
<script>
    // Common Calendar Functions
const venueSelect = document.getElementById('venue-select');
const calendarGrid = document.getElementById('calendar-grid');
const timeSlots = document.getElementById('time-slots');
const currentMonthElement = document.getElementById('current-month');
const prevMonthButton = document.getElementById('prev-month');
const nextMonthButton = document.getElementById('next-month');

let currentDate = new Date();
let selectedDate = null;

function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    
    currentMonthElement.textContent = new Date(year, month, 1).toLocaleString('default', { month: 'long', year: 'numeric' });
    
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    
    calendarGrid.innerHTML = '';
    
    // Pad empty divs for days before the 1st of the month
    for (let i = 0; i < firstDay; i++) {
        calendarGrid.appendChild(document.createElement('div'));
    }
    
    // Render days of the month
    for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.classList.add('calendar-day');
        dayElement.textContent = day;
        dayElement.addEventListener('click', () => selectDate(new Date(year, month, day)));
        calendarGrid.appendChild(dayElement);
    }
    
    updateCalendarState();
}

function selectDate(date) {
    selectedDate = date;
    updateCalendarState();
}

function updateCalendarState() {
    renderTimeSlots(); // Render time slots based on the selected date and venue
}

function renderTimeSlots() {
    timeSlots.innerHTML = '';
    
    if (selectedDate) {
        const venue = venueSelect.value;
        const formattedDate = formatDate(selectedDate);
        
        // Fetch and display available time slots for the selected venue and date
        // You would typically make an AJAX call or fetch request to your backend here.
        // Example: fetch(`/api/timeslots?date=${formattedDate}&venue=${venue}`).then(...)
    }
}

function formatDate(date) {
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
}

// Navigate to the previous or next month
prevMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
});
nextMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
});

// Initial calendar render
renderCalendar();

    </script>-->

    
<!--
    <div id="banner-section"></div>

<script src="../../../../../public/js/components/banner.js"></script>
<script>
    // Example usage
    const homeBannerItems = [
        { text: "Welcome to Our Platform", src: "../../../../../public/images/image3.jpg", type: "image" },
        { text: "Discover Our Services", src: "../../../../../public/images/image2.jpg", type: "image" },
        { text: "Experience the Best", src: "../../../../../public/videos/video1.mp4", type: "video" }
    ];

    const bannerElement = createBanner(homeBannerItems, false);
    document.getElementById('banner-section').appendChild(bannerElement);
</script>
-->
    
    <div class="venue-select-container">
        <div id="venue-select">
        Indoor Ground
</div>
    </div>

    <div class="booking-container">
        <!-- Include the calendar component -->

            <?php include APPROOT.'/views/components/calendar.php'; ?>

        <!-- Booking Details -->
         
        <div class="booking-details-section" style="visibility: hidden;">
            
        <ul id="booking-details-list" style="display: none;"></ul>
            <div class="total-price">
 
            </div>

        </div>
    </div>


    


    <div class="booking-form-container">
        <div class="booking-form">
            <h2>Booking Event</h2>

                   

            
            <form id="booking-form" action="<?php echo URLROOT;?>/EventController/bookEvent" method="POST">

            
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" placeholder="Name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="event-type">Type of event</label>
                    <input type="text" id="event-type" placeholder="Type of event" name="event_type" required>
                </div>
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" id="date"  name="date" required>
                    <div class="error-message">
    <p><?php echo isset($data['date_err']) ? $data['date_err'] : ''; ?></p>
</div>
                </div>
                <br>
                <div class="form-group time-group">
                    <label for="time-from">Time *</label>
                    <div class="time-selects">
                        <select id="time-from"  name="time_from" required>
                            <option value="" disabled selected>From</option> 
                            <option value="08:00">8.00 </option>
                            
                            <option value="10:00">10.00</option>
                            
                            <option value="12:00">12.00</option>
                            
                            <!--<option value="14:00">14.00</option>
                            
                            <option value="16:00">16.00</option>
                           
                            <option value="18:00">18.00</option>
                            
                            <option value="20:00">20.00</option>-->
                        </select>
                        <select id="time-to" name="time_to" required>
                            <option value="" disabled selected>To</option> 
                            <!--<option value="08:00">8.00 </option>
                            
                            <option value="10:00">10.00</option>
                            
                            <option value="12:00">12.00</option>
                            
                            <option value="14:00">14.00</option>-->
                            
                            <option value="16:00">16.00</option>
                           
                            <option value="18:00">18.00</option>
                            
                            <option value="20:00">20.00</option>
                        </select>
                    </div>
                    <div class="error-message">
    <p><?php echo isset($data['time_err']) ? $data['time_err'] : ''; ?></p>
    <p><?php echo isset($data['timeslot_err']) ? $data['timeslot_err'] : ''; ?></p>
</div>

                </div>
                
                <div class="form-group">
                    <label for="contact">Contact no</label>
                    <input type="tel" id="contact" placeholder="Contact No" name="contact" required>
                    <div class="error-message">
    <p><?php echo isset($data['contact_err']) ? $data['contact_err'] : ''; ?></p>
</div>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" placeholder="Email"  name="email" required>
                </div>
                <!--<button type="submit" id="submit-button" class="submit-button">Request booking</button>-->
                <!--<div class="button-container">
                    
                    <div class="button-data" data-text="Send Request" data-variant="secondary" type='submit'></div>
                    
                   
                </div>-->
                <script  src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
                <button type="submit" class="request1">Send Request</button>
            </form>
        </div>
    </div>


     

    <script src="/GPA-FrontEnd/public/js/general-player/events/page2/page2.js"></script>
    <!--<script src="/GPA-FrontEnd/public/js/components/navbar.js"></script>-->
   
    <script src="/GPA-FrontEnd/public/js/general-player/events/page2/booking.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
    

</body>

</html>