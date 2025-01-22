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

async function fetchNetBookingData() {
    try {
        const response = await fetch('/GPA-FrontEnd/app/views/general-player/sessions/schedule.json');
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
    const continueButton = document.getElementById('continue-button');
    continueButton.disabled = true;

    addBookedSlotsIndicators();
}

function addBookedSlotsIndicators() {
    // This function will add visual indicators for already booked slots
    const dayElements = calendarGrid.querySelectorAll('.calendar-day');
    const venue = venueSelect.value;

    dayElements.forEach(dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            
            // Find all sessions for this date and venue
            const dateSessions = bookingData.filter(session => 
                session.venue === venue && session.date === dateString
            );

            // If all time slots are booked, add a 'fully-booked' class
            if (dateSessions.length === allTimeSlots.length) {
                dayElement.classList.add('fully-booked');
            }
        }
    });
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
    const continueButton = document.getElementById('continue-button');

    if (selectedBookings.length === 0) {
        bookingDetailsList.innerHTML = '<li>No sessions booked</li>';
        continueButton.disabled = true;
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
        continueButton.disabled = false;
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

function validatePaymentAmount() {
    const amountInput = document.getElementById('amount-pay-input');
    const totalAmount = parseFloat(document.getElementById('total-amount').textContent.replace('Rs. ', ''));
    const dueAmount = totalAmount * 0.4; // 40% minimum payment requirement
    const enteredAmount = parseFloat(amountInput.value);
    const errorMessage = document.getElementById('amount-error');
    const payButton = document.getElementById('pay-now-button');

    // Validate the entered amount
    const isValid = !isNaN(enteredAmount) && 
                   enteredAmount >= dueAmount && 
                   enteredAmount <= totalAmount;

    // Update UI elements
    errorMessage.style.visibility = isValid ? 'hidden' : 'visible';
    payButton.disabled = !isValid;

    // Optionally add visual feedback on the input
    amountInput.classList.toggle('invalid-amount', !isValid);
    
    return isValid;
}

// Add event listeners
document.getElementById('amount-pay-input').addEventListener('input', validatePaymentAmount);
document.getElementById('amount-pay-input').addEventListener('blur', validatePaymentAmount);
// Handle Continue button click
document.getElementById('continue-button').addEventListener('click', () => {
    handleContinueClick();
});

document.getElementById('amount-pay-input').addEventListener('input', validatePaymentAmount);

function handleContinueClick() {
    if (selectedBookings.length === 0) {
        alert('Please select at least one booking to continue.');
        return;
    }

    // Calculate total amount and due amount
    const totalAmountValue = selectedBookings.reduce((total, booking) => total + booking.price, 0);
    const amountDueNow = totalAmountValue * 0.4;

    // Update the display fields for total amount and due amount
    document.getElementById('total-amount').textContent = `Rs. ${totalAmountValue.toFixed(2)}`;
    document.getElementById('due-now-amount').textContent = `Rs. ${amountDueNow.toFixed(2)}`;
    document.getElementById('amount-pay-input').value = amountDueNow.toFixed(2);

    // Display the payment section and scroll into view
    const paymentModal = document.getElementById('payment-modal');
    paymentModal.style.display = 'flex';  // Show the payment modal

    validatePaymentAmount();
    // Optional: Scroll to the payment modal for better UX
    paymentModal.scrollIntoView({ behavior: 'smooth' });

}

document.getElementById('continue-button').addEventListener('click', handleContinueClick);

// Handle Pay Now button click
document.getElementById('pay-now-button').addEventListener('click', () => {
    handlePayNow();
});

function handlePayNow() {
    const isValid = validatePaymentAmount(); // Call the validation function
    if (!isValid) {
        alert("Please enter a valid amount to proceed."); // Optional user feedback
        return; // Stop execution if validation fails
    }
    
    const amountToPay = parseFloat(document.getElementById('amount-pay-input').value);
    console.log(`Processing payment of Rs. ${amountToPay.toFixed(2)}`);
    
    // Send booking details to backend
    const bookingDetails = selectedBookings.map(booking => {
        // Validate required fields
        if (!booking.date || !booking.timeSlot || !booking.venue) {
            throw new Error('Missing required booking information');
        }

        return {
            playerId: userId, // Ensure userId is defined globally
            coachId: "-",
            date: booking.date,
            startTime: booking.timeSlot, // Extract start time only
            venue: booking.venue,
            status: amountToPay >= totalAmount ? "Fully Paid" : "Partially Paid",
            type: "Net Booking",
            totalAmount: booking.price,
            amountPaid: amountToPay
        };
    });

    // Send data to the server using Fetch API
    fetch('/GPA-FrontEnd/netBooking/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ bookings: bookingDetails,totalPayment: amountToPay, })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Store booking reference before redirect
            sessionStorage.setItem('bookingReference', data.bookingReference);
            window.location.href = '/GPA-FrontEnd/pages/paymentChechout.php';
        } else {
            alert('Failed to book session.');
        }
    })
    .catch(error => console.error('Error:', error));

}

   

document.getElementById('pay-now-button').addEventListener('click', handlePayNow);
