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
    "17:00 - 18:00",
    "18:00 - 19:00",
    "19:00 - 20:00"
];

function debugBookingData() {
    console.group('Booking System Debug Info');
    console.log('Selected Date:', selectedDate);
    console.log('Selected Bookings Array:', selectedBookings);
    console.log('Venue:', document.getElementById('venue-select').value);
    console.log('Payment Amount:', document.getElementById('amount-pay-input').value);
    console.log('User ID:', document.querySelector('meta[name="user-id"]')?.content);
    console.groupEnd();
}

async function fetchBookedSlots(venue) {
    try {
        const response = await fetch(`/GPA-FrontEnd/netBooking/getBookedSlots?venue=${venue}`);
        if (!response.ok) throw new Error('Failed to fetch booked slots');
        return await response.json();
    } catch (error) {
        console.error('Error fetching booked slots:', error);
        return [];
    }
}

async function fetchNetBookingData() {
    const venue = document.getElementById('venue-select').value;
    const response = await fetch(`/GPA-FrontEnd/netBooking/getBookedSlots?venue=${venue}`);
    if (!response.ok) throw new Error('Failed to fetch net booking data');
    return await response.json();
}

let bookingData = [];

// Initialize booking system
async function initializeNetBooking() {
    try {
        bookingData = await fetchNetBookingData();
        renderCalendar();
        // Initially hide the payment section
        document.getElementById('payment-section').style.display = 'none';
        const continueButton = document.getElementById('continue-button');
        continueButton.disabled = true;

        addBookedSlotsIndicators();
    } catch (error) {
        console.error('Error initializing net booking:', error);
    }
}



async function isSlotAvailable(date, timeSlot, bookedSlots) {
    const [slotStart, slotEnd] = timeSlot.split(' - ');
    
    // Convert all times to minutes for easier comparison
    const getMinutes = (timeStr) => {
        const [hours, minutes] = timeStr.split(':').map(Number);
        return hours * 60 + minutes;
    };

    const slotStartMins = getMinutes(slotStart);
    const slotEndMins = getMinutes(slotEnd);

    // Check if the slot overlaps with any booked slots (from both private and academy sessions)
    const isOverlapping = bookedSlots.some(booking => {
        const bookingStartMins = getMinutes(booking.startTime);
        const bookingEndMins = getMinutes(booking.endTime);

        // Check if dates match and times overlap
        return (
            booking.date === date && 
            (
                (slotStartMins >= bookingStartMins && slotStartMins < bookingEndMins) || // Slot start is within booking
                (slotEndMins > bookingStartMins && slotEndMins <= bookingEndMins) || // Slot end is within booking
                (slotStartMins <= bookingStartMins && slotEndMins >= bookingEndMins) // Slot completely encompasses booking
            )
        );
    });

    return !isOverlapping;
}

function isDateTimePast(date, timeSlot) {
    const now = new Date();
    const selectedDateTime = new Date(date);
    
    // Parse time slot
    const [startTime] = timeSlot.split(' - ');
    const [hours, minutes] = startTime.split(':').map(Number);
    
    // Set time for the selected date
    selectedDateTime.setHours(hours, minutes, 0, 0);
    
    // Compare with current time
    return selectedDateTime < now;
}

// Update calendar state based on venue and date selection
async function updateCalendarState() {
    const venue = venueSelect.value;
    const bookedSlots = await fetchBookedSlots(venue);
    const dayElements = calendarGrid.querySelectorAll('.calendar-day');

    dayElements.forEach(dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            const dateSessions = bookedSlots.filter(session => session.date === dateString);

            let availableSlots = [...allTimeSlots];
            dateSessions.forEach(session => {
                availableSlots = availableSlots.filter(slot => {
                    const [slotStart, slotEnd] = slot.split(' - ');
                    // Convert times to comparable format
                    const formatTime = (time) => time.split(':').slice(0, 2).join(':');
                    return !(formatTime(session.startTime) <= formatTime(slotStart) && 
                            formatTime(session.endTime) >= formatTime(slotEnd));
                });
            });

            const isPastDate = date < new Date(new Date().setHours(0, 0, 0, 0));
            dayElement.classList.toggle('disabled', isPastDate || availableSlots.length === 0);
            dayElement.classList.toggle('past-date', isPastDate);
            dayElement.classList.toggle('selected', selectedDate && 
                date.toDateString() === selectedDate.toDateString());
        }
    });

    renderTimeSlots(bookedSlots);
}

async function renderTimeSlots(bookedSlots) {
    const timeSlots = document.getElementById('time-slots');
    timeSlots.innerHTML = '';

    if (selectedDate) {
        const venue = document.getElementById('venue-select').value;
        const dateString = formatDate(selectedDate);

        for (const slot of allTimeSlots) {
            const slotButton = document.createElement('button');
            slotButton.classList.add('time-slot');
            slotButton.textContent = slot;

            const isAvailable = await isSlotAvailable(dateString, slot, bookedSlots);
            const isPast = isDateTimePast(selectedDate, slot);

            if (!isAvailable || isPast) {
                slotButton.classList.add('disabled');
                slotButton.disabled = true;
                if (isPast) {
                    slotButton.classList.add('past-slot');
                } else {
                    slotButton.classList.add('booked-slot');
                    // Add tooltip to show what type of session has booked this slot
                    const bookingType = bookedSlots.find(booking => {
                        const [slotStart] = slot.split(' - ');
                        return booking.date === dateString && 
                               booking.startTime === slotStart;
                    })?.sessionType || 'Booked';
                    slotButton.title = `${bookingType.charAt(0).toUpperCase() + bookingType.slice(1)} Session`;
                }
            } else {
                slotButton.addEventListener('click', () => handleSlotSelection(slot));
            }

            timeSlots.appendChild(slotButton);
        }
    }
}

function addBookedSlotsIndicators() {
    const dayElements = document.querySelectorAll('.calendar-day');
    const venue = document.getElementById('venue-select').value;

    dayElements.forEach(async dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            
            // Get all booked slots for this date
            const dateSessions = bookingData.filter(session => 
                session.venue === venue && session.date === dateString
            );

            // Count how many unique hours are booked
            const bookedHours = new Set();
            dateSessions.forEach(session => {
                const startHour = parseInt(session.startTime);
                const endHour = parseInt(session.endTime);
                for (let hour = startHour; hour < endHour; hour++) {
                    bookedHours.add(hour);
                }
            });

            // If all time slots are booked, add fully-booked class
            if (bookedHours.size === allTimeSlots.length) {
                dayElement.classList.add('fully-booked');
            } else if (bookedHours.size > 0) {
                dayElement.classList.add('partially-booked');
            }
        }
    });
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

// Update handlePayNow with detailed logging
function handlePayNow() {
    debugBookingData(); // Log debug info

    if (!selectedBookings || selectedBookings.length === 0) {
        console.error('No bookings selected');
        alert('Please select at least one time slot before proceeding.');
        return;
    }

    const isValid = validatePaymentAmount();
    if (!isValid) {
        console.error('Payment validation failed');
        alert('Please enter a valid payment amount.');
        return;
    }

    const amountToPay = parseFloat(document.getElementById('amount-pay-input').value);
    const totalAmount = parseFloat(document.getElementById('total-amount').textContent.replace('Rs. ', ''));

    try {
        console.log('Creating booking details for selected bookings:', selectedBookings);
        
        const bookingDetails = selectedBookings.map(booking => {
            // Log each booking as we process it
            console.log('Processing booking:', booking);

            if (!booking.date) throw new Error('Booking date is missing');
            if (!booking.timeSlot) throw new Error('Time slot is missing');
            if (!booking.venue) throw new Error('Venue is missing');
            if (!booking.price) throw new Error('Price is missing');

            const [startTime, endTime] = booking.timeSlot.split(' - ');
            const userId = document.querySelector('meta[name="user-id"]')?.content;

            if (!userId) {
                throw new Error('User ID not found - please ensure you are logged in');
            }

            const bookingDetail = {
                playerId: userId,
                coachId: "-",
                date: booking.date,
                startTime: startTime,
                venue: booking.venue,
                status: amountToPay >= totalAmount ? "Fully Paid" : "Partially Paid",
                type: "Net Booking",
                totalAmount: booking.price,
                amountPaid: amountToPay
            };

            console.log('Created booking detail:', bookingDetail);
            return bookingDetail;
        });

        console.log('Final booking details to be sent:', bookingDetails);

        // Send data to the server
        fetch('/GPA-FrontEnd/netBooking/create', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                bookings: bookingDetails, 
                amountPaid: amountToPay 
            })
        })
        .then(async response => {
            const responseText = await response.text();
            console.log('Server response:', responseText);
            
            try {
                const data = JSON.parse(responseText);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return data;
            } catch (e) {
                throw new Error(`Failed to parse server response: ${responseText}`);
            }
        })
        .then(data => {
            console.log('Successful response:', data);
            if (data.success) {
                sessionStorage.setItem('bookingReference', data.bookingReference);
                window.location.href = '/GPA-FrontEnd/pages/netBookingConfirmation';
            } else {
                throw new Error(data.message || 'Unknown error occurred');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            alert(`Failed to process booking: ${error.message}`);
        });
    } catch (error) {
        console.error('Error preparing booking details:', error);
        alert(`Booking creation failed: ${error.message}`);
    }
}

// Update handleSlotSelection to ensure data integrity
function handleSlotSelection(slot) {
    console.log('Handling slot selection:', slot);
    
    if (!selectedDate) {
        console.error('No date selected');
        alert('Please select a date first');
        return;
    }

    const venue = document.getElementById('venue-select').value;
    if (!venue) {
        console.error('No venue selected');
        alert('Please select a venue first');
        return;
    }

    const selectedDateFormatted = formatDate(selectedDate);
    console.log('Formatted date:', selectedDateFormatted);

    const selectedBooking = {
        date: selectedDateFormatted,
        timeSlot: slot,
        venue: venue,
        price: 3000
    };

    console.log('New booking to be added:', selectedBooking);

    // Check for duplicates
    const isDuplicate = selectedBookings.some(booking => 
        booking.date === selectedBooking.date && 
        booking.timeSlot === selectedBooking.timeSlot && 
        booking.venue === selectedBooking.venue
    );

    if (isDuplicate) {
        console.log('Duplicate booking detected');
        alert('This time slot is already selected.');
        return;
    }

    selectedBookings.push(selectedBooking);
    console.log('Updated selectedBookings array:', selectedBookings);
    updateBookingDetails();
}

// Add this to your PHP file's head section
function addUserIdMeta() {
    const meta = document.createElement('meta');
    meta.name = 'user-id';
    meta.content = '<?php echo $_SESSION["user_id"]; ?>';
    document.head.appendChild(meta);
}

// Call this when the document loads
document.addEventListener('DOMContentLoaded', () => {
    addUserIdMeta();
    initializeNetBooking();
});

// Update the click handler
document.getElementById('pay-now-button').addEventListener('click', (e) => {
    e.preventDefault(); // Prevent default form submission
    handlePayNow();
});

document.addEventListener('DOMContentLoaded', initializeNetBooking);

