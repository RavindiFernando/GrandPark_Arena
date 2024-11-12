// Define available time slots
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

// Fetch net booking data
async function fetchNetBookingData() {
    try {
        const response = await fetch('../../../../app/views/general-player/sessions/schedule.json');
        if (!response.ok) throw new Error('Failed to fetch data');
        return await response.json();
    } catch (error) {
        console.error('Error fetching data:', error);
        return [];
    }
}

let bookingData = [];

// Initialize booking system
async function initializeNetBooking() {
    bookingData = await fetchNetBookingData();
    renderCalendar();
    // Initially hide the payment section
    document.getElementById('payment-section').style.display = 'none';
}

// Update calendar state based on venue and date selection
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

            let availableSlots = [...allTimeSlots];
            dateSessions.forEach(session => {
                availableSlots = availableSlots.filter(slot => slot !== session.timeSlots);
            });

            dayElement.classList.toggle('disabled', availableSlots.length === 0);
            dayElement.classList.toggle('selected', selectedDate && date.toDateString() === selectedDate.toDateString());
        }
    });

    renderTimeSlots();
}

function renderTimeSlots() {
    timeSlots.innerHTML = '';

    if (selectedDate) {
        const venue = venueSelect.value;
        const dateString = formatDate(selectedDate);
        const venueData = bookingData.filter(session => session.venue === venue && session.date === dateString);

        let availableSlots = [...allTimeSlots];
        venueData.forEach(session => {
            availableSlots = availableSlots.filter(slot => slot !== session.timeSlots);
        });

        if (availableSlots.length > 0) {
            availableSlots.forEach(slot => {
                const slotButton = document.createElement('button');
                slotButton.classList.add('time-slot');
                slotButton.textContent = slot;
                slotButton.addEventListener('click', () => handleSlotSelection(slot));
                timeSlots.appendChild(slotButton);
            });
        } else {
            const noSlots = document.createElement('p');
            noSlots.textContent = 'No available time slots for this date.';
            timeSlots.appendChild(noSlots);
        }
    }
}

let selectedBookings = [];

function handleSlotSelection(slot) {
    const selectedDateFormatted = formatDate(selectedDate);
    const selectedBooking = {
        date: selectedDateFormatted,
        timeSlot: slot,
        venue: venueSelect.value,
        price: 3000
    };

    if (!selectedBookings.find(booking => booking.date === selectedBooking.date && booking.timeSlot === selectedBooking.timeSlot && booking.venue === selectedBooking.venue)) {
        selectedBookings.push(selectedBooking);
        updateBookingDetails();
    } else {
        alert('This time slot is already selected.');
    }
}

function updateBookingDetails() {
    const bookingDetailsList = document.getElementById('booking-details-list');
    bookingDetailsList.innerHTML = '';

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

        document.querySelectorAll('.remove-booking').forEach(button => {
            button.addEventListener('click', event => {
                event.preventDefault();
                const index = button.getAttribute('data-index');
                removeBooking(index);
            });
        });
    }

    updateTotalPrice();
}

function removeBooking(index) {
    selectedBookings.splice(index, 1);
    updateBookingDetails();
}

function updateTotalPrice() {
    const totalPriceElement = document.getElementById('total-price-value');
    const totalPrice = selectedBookings.reduce((total, booking) => total + booking.price, 0);
    totalPriceElement.textContent = `Rs. ${totalPrice.toFixed(2)}`;

    const continueButton = document.getElementById('continue-button');
    continueButton.disabled = selectedBookings.length === 0;
}

// Handle Continue button click
document.getElementById('continue-button').addEventListener('click', function() {
    console.log("Continue button clicked");

    // Calculate total amount and due amount
    const totalAmountValue = selectedBookings.reduce((total, booking) => total + booking.price, 0);
    const amountDueNow = totalAmountValue * 0.4;

    // Update the display fields for total amount and due amount
    document.getElementById('total-amount').textContent = `Rs. ${totalAmountValue.toFixed(2)}`;
    document.getElementById('due-now-amount').textContent = `Rs. ${amountDueNow.toFixed(2)}`;
    document.getElementById('amount-pay-input').value = amountDueNow.toFixed(2);

    // Display the payment section and scroll into view
    const paymentSection = document.getElementById('payment-section');
    paymentSection.style.display = 'block';
    paymentSection.scrollIntoView({ behavior: 'smooth' });
});

