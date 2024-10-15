// NetBooking-Specific Logic

// Define the available time slots for each day (customize as needed)
const allTimeSlots = [
    "08:00 - 09:00",
    "09:00 - 10:00",
    "10:00 - 11:00",
    "11:00 - 12:00",
    "12:00 - 13:00",
    "13:00 - 14:00",
    "14:00 - 15:00",
    "15:00 - 16:00",
    "16:00 - 17:00",
    "18:00 - 19:00",
    "19:00 - 20:00"
];

// Fetching net booking data
async function fetchNetBookingData() {
    try {
        const response = await fetch('../../../../app/views/general-player/sessions/schedule.json'); // Update with your actual endpoint
        if (!response.ok) throw new Error('Failed to fetch data');
        const data = await response.json();
        // Return data directly, we will filter in the update functions
        return data;
    } catch (error) {
        console.error('Error fetching data:', error);
        return [];
    }
}

let bookingData = [];

// Initialize the booking system
async function initializeNetBooking() {
    bookingData = await fetchNetBookingData();
    renderCalendar(); // Render the calendar after data is loaded
}

// Update the state of the calendar based on selected venue and date
function updateCalendarState() {
    const venue = venueSelect.value;
    const filteredData = bookingData.filter(session => session.venue === venue);

    const dayElements = calendarGrid.querySelectorAll('.calendar-day');
    dayElements.forEach(dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            const dateSessions = filteredData.filter(session => session.date === dateString);

            // Initialize available slots for the current date
            let availableSlots = [...allTimeSlots];
            dateSessions.forEach(session => {
                availableSlots = availableSlots.filter(slot => slot !== session.timeSlots);
            });

            // Disable the day if all time slots are booked
            if (availableSlots.length === 0) {
                dayElement.classList.add('disabled');
            } else {
                dayElement.classList.remove('disabled');
            }

            // Highlight the selected date if it's currently selected
            if (selectedDate && date.toDateString() === selectedDate.toDateString()) {
                dayElement.classList.add('selected');
            } else {
                dayElement.classList.remove('selected');
            }
        }
    });

    renderTimeSlots();
}

function renderTimeSlots() {
    // Clear previous slots
    timeSlots.innerHTML = '';

    if (selectedDate) {
        const venue = venueSelect.value;
        const dateString = formatDate(selectedDate);
        const venueData = bookingData.filter(session => session.venue === venue && session.date === dateString);

        let availableSlots = [...allTimeSlots];

        // Filter out booked slots
        venueData.forEach(session => {
            availableSlots = availableSlots.filter(slot => slot !== session.timeSlots);
        });

        // Check if any slots are available
        if (availableSlots.length > 0) {
            availableSlots.forEach(slot => {
                const slotButton = document.createElement('button');
                slotButton.classList.add('time-slot');
                slotButton.textContent = slot;

                // Attach event listener
                slotButton.addEventListener('click', () => handleSlotSelection(slot));

                // Append the button to the timeSlots container
                timeSlots.appendChild(slotButton);
            });
        } else {
            const noSlots = document.createElement('p');
            noSlots.textContent = 'No available time slots for this date.';
            timeSlots.appendChild(noSlots);
        }
    }
}


// Initialize selected bookings array
let selectedBookings = [];

// Handle slot selection, update the booking details box
function handleSlotSelection(slot) {
    const selectedDateFormatted = formatDate(selectedDate);

    // Log the selected slot for debugging
    console.log(`Slot selected: ${slot} on ${selectedDateFormatted}`);

    const selectedBooking = {
        date: selectedDateFormatted,
        timeSlot: slot,
        venue: venueSelect.value,
        price: 3000 // Example price
    };

    const existingBooking = selectedBookings.find(booking =>
        booking.date === selectedBooking.date && 
        booking.timeSlot === selectedBooking.timeSlot && 
        booking.venue === selectedBooking.venue
    );

    if (!existingBooking) {
        selectedBookings.push(selectedBooking);
        updateBookingDetails();
    } else {
        alert('This time slot is already selected.');
    }
}


// Update the booking details in the UI
function updateBookingDetails() {
    const bookingDetailsList = document.getElementById('booking-details-list');
    bookingDetailsList.innerHTML = ''; // Clear previous details

    if (selectedBookings.length === 0) {
        bookingDetailsList.innerHTML = '<li>No sessions booked</li>';
    } else {
        selectedBookings.forEach((booking, index) => {
            const bookingItem = document.createElement('li');
            bookingItem.classList.add('booking-item');
            bookingItem.innerHTML = `
                <div class="booking-detail">
                    <i class="fas fa-calendar-day icon"></i><span>${booking.date}</span> - 
                    <i class="fas fa-clock icon"></i><span>${booking.timeSlot}</span> 
                    <i class="fas fa-location-dot icon"></i><span>${booking.venue}</span>
                    <span> Rs. ${booking.price}</span>
                    <a href="#" class="remove-booking" data-index="${index}">Remove</a>
                </div>

            `;
            bookingDetailsList.appendChild(bookingItem);
        });

        // Add event listeners to remove buttons
        const removeButtons = document.querySelectorAll('.remove-booking');
        removeButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                const index = button.getAttribute('data-index');
                removeBooking(index);
            });
        });
    }

    // Update total price
    updateTotalPrice();
}

// Function to remove a booking from the list
function removeBooking(index) {
    selectedBookings.splice(index, 1);
    updateBookingDetails();
}

// Update total price based on selected bookings
function updateTotalPrice() {
    const totalPriceElement = document.getElementById('total-price-value');
    const totalPrice = selectedBookings.reduce((total, booking) => total + booking.price, 0);
    totalPriceElement.textContent = `Rs. ${totalPrice.toFixed(2)}`;

    // Enable or disable the continue button based on bookings
    const continueButton = document.getElementById('button-container');
    continueButton.disabled = selectedBookings.length === 0;
}

// Button event for showing payment section
document.querySelector('.button-data').addEventListener('click', function() {
    // Display the payment section when the Continue button is clicked
    document.getElementById('payment-section').style.display = 'block';

    // Optionally, scroll to the payment section
    document.getElementById('payment-section').scrollIntoView({ behavior: 'smooth' });
});