// All required DOM elements
const venueSelect = document.getElementById('venue-select');
const calendarGrid = document.getElementById('calendar-grid');
const timeSlots = document.getElementById('time-slots');
const currentMonthElement = document.getElementById('current-month');
const prevMonthButton = document.getElementById('prev-month');
const nextMonthButton = document.getElementById('next-month');
const currentDateElement = document.querySelector('.current-date');
const currentMonthYearElement = document.querySelector('.current-monthyear');

// State variables
let currentDate = new Date();
let selectedDate = null;
let selectedBookings = [];
let bookingData = [];

// Available time slots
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
    "19:00 - 20:00",
    "20:00 - 21:00",
    "21:00 - 22:00"
];

function showCustomAlert(message, callback) {
    const overlay = document.createElement('div');
    overlay.className = 'custom-alert-overlay';

    const alertBox = document.createElement('div');
    alertBox.className = 'custom-alert-box';

    const messageElement = document.createElement('div');
    messageElement.className = 'custom-alert-message';
    messageElement.textContent = message;

    const okButton = document.createElement('button');
    okButton.className = 'custom-alert-button';
    okButton.textContent = 'OK';
    okButton.addEventListener('click', function() {
        document.body.removeChild(overlay);
        if (typeof callback === 'function') {
            callback();
        }
    });
    
    alertBox.appendChild(messageElement);
    alertBox.appendChild(okButton);
    overlay.appendChild(alertBox);
    
    document.body.appendChild(overlay);

    okButton.focus();
}

// API functions
async function fetchBookedSlots(venue) {
    try {
        const response = await fetch(`/GPA-FrontEnd/netBooking/getBookedSlots?venue=${venue}`);
        if (!response.ok) throw new Error('Failed to fetch booked slots');
        
        const data = await response.json();
        
        // Log the received data
        console.log('Fetched booked slots for venue:', venue, data);
        
        return data;
    } catch (error) {
        console.error('Error fetching booked slots:', error);
        return [];
    }
}

async function fetchNetBookingData() {
    try {
        const venue = document.getElementById('venue-select').value;
        if (!venue) {
            console.log('No venue selected, returning empty booking data');
            return [];
        }
        
        const response = await fetch(`/GPA-FrontEnd/netBooking/getBookedSlots?venue=${venue}`);
        if (!response.ok) throw new Error('Failed to fetch net booking data');
        
        const data = await response.json();
        console.log('Fetched booking data for venue:', venue, data);
        
        return data;
    } catch (error) {
        console.error('Error fetching net booking data:', error);
        return [];
    }
}

// Helper function to check if a date is within the 30-day booking window
function isDateWithinBookingWindow(date) {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    const thirtyDaysFromNow = new Date(today);
    thirtyDaysFromNow.setDate(today.getDate() + 30);
    
    // Convert to timestamps for more reliable comparison
    const dateTimestamp = date.getTime();
    const todayTimestamp = today.getTime();
    const futureTimestamp = thirtyDaysFromNow.getTime();
    
    return dateTimestamp >= todayTimestamp && dateTimestamp <= futureTimestamp;
}

// Calendar rendering functions
function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const today = new Date();
    
    today.setHours(0, 0, 0, 0);

    currentMonthElement.textContent = new Date(year, month, 1).toLocaleString('default', { month: 'long', year: 'numeric' });
    
    // Update the current date and month/year display
    if (selectedDate) {
        currentDateElement.textContent = selectedDate.toLocaleString('default', {  weekday: 'long' });
        const day = selectedDate.getDate();
        const suffix = (day % 10 === 1 && day !== 11) ? 'st' :
                   (day % 10 === 2 && day !== 12) ? 'nd' :
                   (day % 10 === 3 && day !== 13) ? 'rd' : 'th';
        currentMonthYearElement.textContent = `${day}${suffix} ${selectedDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`;
    } else {
        currentDateElement.textContent = today.toLocaleString('default', {  weekday: 'long' });
        currentMonthYearElement.textContent = `${today.getDate()}${(today.getDate() % 10 === 1 && today.getDate() !== 11) ? 'st' : (today.getDate() % 10 === 2 && today.getDate() !== 12) ? 'nd' : (today.getDate() % 10 === 3 && today.getDate() !== 13) ? 'rd' : 'th'} ${today.toLocaleString('default', { month: 'long', year: 'numeric' })}`;
    } 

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

        // Create a date object for this day
        const currentDay = new Date(year, month, day);
        currentDay.setHours(0, 0, 0, 0);
        
        // Debug output - log the date being evaluated
        console.log(`Evaluating date: ${currentDay.toISOString().split('T')[0]}, Within window: ${isDateWithinBookingWindow(currentDay)}`);

        // Check if the date is outside the valid booking window (today + 30 days)
        if (!isDateWithinBookingWindow(currentDay)) {
            dayElement.classList.add('past-date');
            dayElement.classList.add('disabled');
            
            // Add a title to explain why the date is disabled
            if (currentDay < today) {
                dayElement.title = 'Past date - not available for booking';
            } else {
                dayElement.title = 'Date beyond 30-day booking window';
            }
        } else {
            dayElement.addEventListener('click', () => selectDate(currentDay));
        }        
        calendarGrid.appendChild(dayElement);
    }
    
    // Select the current date at the beginning if no date is selected
    if (!selectedDate) {
        selectDate(today);
    } else if (!isDateWithinBookingWindow(selectedDate)) {
        // If the previously selected date is no longer valid, select today
        selectDate(today);
    }

    updateCalendarState();
}

// Select date and fetch booked slots
function selectDate(date) {
    // Ensure the date is within the booking window
    if (!isDateWithinBookingWindow(date)) {
        showCustomAlert('You can only book slots within the next 30 days.');
        return;
    }
    
    selectedDate = date;
    currentDateElement.textContent = selectedDate.toLocaleString('default', { weekday: 'long' });
    const day = selectedDate.getDate();
    const suffix = (day % 10 === 1 && day !== 11) ? 'st' :
                   (day % 10 === 2 && day !== 12) ? 'nd' :
                   (day % 10 === 3 && day !== 13) ? 'rd' : 'th';
    currentMonthYearElement.textContent = `${day}${suffix} ${selectedDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`;
    
    // Get booked slots for the current venue when a date is selected
    const venue = document.getElementById('venue-select').value;
    if (venue) {
        fetchBookedSlots(venue).then(bookedSlots => {
            renderTimeSlots(bookedSlots);
        });
    }
    
    updateCalendarState();
}

// Format date helper
function formatDate(date) {
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
}

// Utility functions for checking slot availability
async function isSlotAvailable(date, timeSlot, bookedSlots, venue) {
    const [slotStart, slotEnd] = timeSlot.split(' - ');
    
    // Convert all times to minutes for easier comparison
    const getMinutes = (timeStr) => {
        const [hours, minutes] = timeStr.split(':').map(Number);
        return hours * 60 + minutes;
    };

    const slotStartMins = getMinutes(slotStart);
    const slotEndMins = getMinutes(slotEnd);

    // Check if the slot overlaps with any booked slots (from both private and academy sessions)
    // Now filtering by venue as well
    const isOverlapping = bookedSlots.some(booking => {
        // Only consider bookings for the selected venue
        if (booking.venue !== venue) {
            return false;
        }
        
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
    const venue = document.getElementById('venue-select').value;
    const bookedSlots = await fetchBookedSlots(venue);
    const dayElements = document.querySelectorAll('.calendar-day');

    dayElements.forEach(dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            
            // Filter sessions by date AND venue
            const dateSessions = bookedSlots.filter(session => 
                session.date === dateString && session.venue === venue
            );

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

            // Check both if it's outside the booking window and if all slots are booked
            const isOutsideBookingWindow = !isDateWithinBookingWindow(date);
            dayElement.classList.toggle('disabled', isOutsideBookingWindow || availableSlots.length === 0);
            
            // Apply past-date class to dates outside booking window
            dayElement.classList.toggle('past-date', isOutsideBookingWindow);
            
            // Highlight selected date
            dayElement.classList.toggle('selected', selectedDate && 
                date.toDateString() === selectedDate.toDateString());
        }
    });

    renderTimeSlots(bookedSlots);
}

// Render time slots for the selected day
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

            // Pass the venue to isSlotAvailable
            const isAvailable = await isSlotAvailable(dateString, slot, bookedSlots, venue);
            const isPast = isDateTimePast(selectedDate, slot);

            // Check if this slot is already in selectedBookings
            const isSelected = selectedBookings.some(booking => 
                booking.date === dateString && 
                booking.timeSlot === slot && 
                booking.venue === venue
            );

            if (isSelected) {
                slotButton.classList.add('selected-slot');
                slotButton.disabled = true; // Make selected slots non-clickable
            }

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
                               booking.startTime === slotStart && 
                               booking.venue === venue;  // Add venue check
                    })?.sessionType || 'Booked';
                    
                    slotButton.title = `${bookingType.charAt(0).toUpperCase() + bookingType.slice(1)} Session`;
                }
            } else if (!isSelected) { // Only add click handlers if not selected
                slotButton.addEventListener('click', () => handleSlotSelection(slot));
            }

            timeSlots.appendChild(slotButton);
        }
    }
}

// Add indicators for booked slots on the calendar
function addBookedSlotsIndicators() {
    const dayElements = document.querySelectorAll('.calendar-day');
    const venue = document.getElementById('venue-select').value;
    
    if (!venue) {
        console.log('No venue selected, skipping booked slot indicators');
        return;
    }

    dayElements.forEach(async dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            
            // Skip days that are outside the booking window
            if (!isDateWithinBookingWindow(date)) {
                return;
            }
            
            // Remove any previous booking indicators
            dayElement.classList.remove('fully-booked', 'partially-booked');
            
            // Get all booked slots for this date and venue
            const dateSessions = bookingData.filter(session => 
                session.venue === venue && session.date === dateString
            );

            if (dateSessions.length === 0) {
                return; // No bookings for this date and venue
            }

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
            if (bookedHours.size >= allTimeSlots.length) {
                dayElement.classList.add('fully-booked');
            } else if (bookedHours.size > 0) {
                dayElement.classList.add('partially-booked');
            }
        }
    });
}

// Handle time slot selection
function handleSlotSelection(slot) {
    console.log('Handling slot selection:', slot);
    
    if (!selectedDate) {
        console.error('No date selected');
        showCustomAlert('Please select a date first');
        return;
    }

    // Double-check the date is still within the booking window
    if (!isDateWithinBookingWindow(selectedDate)) {
        showCustomAlert('You can only book slots within the next 30 days.');
        return;
    }

    const venue = document.getElementById('venue-select').value;
    if (!venue) {
        console.error('No venue selected');
        showCustomAlert('Please select a venue first');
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
        showCustomAlert('This time slot is already selected.');
        return;
    }

    // Add the booking to our selections
    selectedBookings.push(selectedBooking);
    console.log('Updated selectedBookings array:', selectedBookings);
    
    // Highlight the selected time slot in red and make it non-clickable
    const slotButtons = document.querySelectorAll('.time-slot');
    slotButtons.forEach(button => {
        if (button.textContent === slot) {
            button.classList.add('selected-slot');
            button.disabled = true; // Make the button non-clickable
            // Remove the click event listener to prevent any accidental clicks
            button.replaceWith(button.cloneNode(true));
        }
    });
    
    updateBookingDetails();
}

// Update booking details in the UI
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
                    <div class="booking-detail-item">
                        <i class="fas fa-calendar-day icon"></i>
                        <span>${booking.date}</span>
                    </div>
                    <div class="booking-detail-item">
                        <i class="fas fa-clock icon"></i>
                        <span>${booking.timeSlot}</span>
                    </div>
                    <div class="booking-detail-item">
                        <i class="fas fa-map-marker-alt icon"></i>
                        <span>${booking.venue}</span>
                    </div>
                    <div class="price">Rs. ${booking.price.toFixed(2)}</div>
                    <a href="#" class="remove-booking" data-index="${index}">
                        <i class="fas fa-times-circle"></i> Remove
                    </a>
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

// Remove a booking
function removeBooking(index) {
    const removedBooking = selectedBookings[index];
    selectedBookings.splice(index, 1);
    
    // Re-render the time slots to restore clickability of the removed slot
    if (removedBooking && selectedDate && 
        formatDate(selectedDate) === removedBooking.date) {
        // If we're currently viewing the date that had the removed booking,
        // fetch the booked slots and re-render the time slots
        const venue = document.getElementById('venue-select').value;
        if (venue === removedBooking.venue) {
            fetchBookedSlots(venue).then(bookedSlots => {
                renderTimeSlots(bookedSlots);
            });
        }
    }
    
    updateBookingDetails();
}

// Update the total price display
function updateTotalPrice() {
    const totalPriceElement = document.getElementById('total-price-value');
    const totalPrice = selectedBookings.reduce((total, booking) => total + booking.price, 0);
    totalPriceElement.textContent = `Rs. ${totalPrice.toFixed(2)}`;

    const continueButton = document.getElementById('continue-button');
    continueButton.disabled = selectedBookings.length === 0;
}

// Payment validation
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

// Handle continue button click
function handleContinueClick() {
    if (selectedBookings.length === 0) {
        showCustomAlert('Please select at least one booking to continue.');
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

// Handle payment submission
function handlePayNow() {
    if (!selectedBookings || selectedBookings.length === 0) {
        console.error('No bookings selected');
        showCustomAlert('Please select at least one time slot before proceeding.');
        return;
    }

    const isValid = validatePaymentAmount();
    if (!isValid) {
        console.error('Payment validation failed');
        showCustomAlert('Please enter a valid payment amount.');
        return;
    }

    const amountToPay = parseFloat(document.getElementById('amount-pay-input').value);
    const totalAmount = parseFloat(document.getElementById('total-amount').textContent.replace('Rs. ', ''));

    try {
        console.log('Creating booking details for selected bookings:', selectedBookings);
        
        // Calculate per-booking amount paid (distribute payment across bookings)
        const perBookingAmountPaid = amountToPay / selectedBookings.length;
        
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
                endTime: endTime, // Add the end time to ensure complete booking data
                venue: booking.venue,
                status: "Upcoming",
                type: "Net Booking",
                totalAmount: booking.price,
                amountPaid: perBookingAmountPaid // Distribute payment equally among bookings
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
            showCustomAlert(`Failed to process booking: ${error.message}`);
        });
    } catch (error) {
        console.error('Error preparing booking details:', error);
        showCustomAlert(`Booking creation failed: ${error.message}`);
    }
}

// Helper function to add user ID meta tag
function addUserIdMeta() {
    const meta = document.createElement('meta');
    meta.name = 'user-id';
    meta.content = '<?php echo $_SESSION["user_id"]; ?>';
    document.head.appendChild(meta);
}

// Initialize the net booking system
async function initializeNetBooking() {
    try {
        // Initially disable the continue button
        const continueButton = document.getElementById('continue-button');
        continueButton.disabled = true;
        
        // Add event listener for venue selection change
        const venueSelect = document.getElementById('venue-select');
        venueSelect.addEventListener('change', async () => {
            // If a date is already selected, we need to update the time slots for the new venue
            const venue = venueSelect.value;
            
            // Reset selected bookings when venue changes
            selectedBookings = [];
            updateBookingDetails();
            
            // Don't reset the selected date when venue changes
            // Only clear time slots if no date is selected
            const timeSlots = document.getElementById('time-slots');
            timeSlots.innerHTML = '';
            
            // Fetch booking data for the selected venue
            bookingData = await fetchNetBookingData();
            
            // Update calendar and time slots
            renderCalendar();
            addBookedSlotsIndicators();
            
            // If a date is already selected, update the time slots for the new venue
            if (selectedDate) {
                const bookedSlots = await fetchBookedSlots(venue);
                renderTimeSlots(bookedSlots);
            }
        });
        
        // Set up event listeners
        document.getElementById('amount-pay-input').addEventListener('input', validatePaymentAmount);
        document.getElementById('amount-pay-input').addEventListener('blur', validatePaymentAmount);
        document.getElementById('continue-button').addEventListener('click', handleContinueClick);
        document.getElementById('pay-now-button').addEventListener('click', (e) => {
            e.preventDefault(); // Prevent default form submission
            handlePayNow();
        });
        

prevMonthButton.onclick = function() {
    const targetMonth = currentDate.getMonth() - 1;
    const targetYear = currentDate.getFullYear() + (targetMonth < 0 ? -1 : 0);
    const normalizedTargetMonth = targetMonth < 0 ? 11 : targetMonth;

    currentDate = new Date(targetYear, normalizedTargetMonth, 1);

    const hadSelectedDate = !!selectedDate;
    
    const oldSelectedDate = selectedDate;
    selectedDate = null;
    
    const originalRenderCalendar = renderCalendar;
    renderCalendar = function() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const today = new Date();
        
        today.setHours(0, 0, 0, 0);
        
        currentMonthElement.textContent = new Date(year, month, 1).toLocaleString('default', { month: 'long', year: 'numeric' });
        
        if (oldSelectedDate) {
            currentDateElement.textContent = oldSelectedDate.toLocaleString('default', {  weekday: 'long' });
            const day = oldSelectedDate.getDate();
            const suffix = (day % 10 === 1 && day !== 11) ? 'st' :
                       (day % 10 === 2 && day !== 12) ? 'nd' :
                       (day % 10 === 3 && day !== 13) ? 'rd' : 'th';
            currentMonthYearElement.textContent = `${day}${suffix} ${oldSelectedDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`;
        } else {
            currentDateElement.textContent = today.toLocaleString('default', {  weekday: 'long' });
            currentMonthYearElement.textContent = `${today.getDate()}${(today.getDate() % 10 === 1 && today.getDate() !== 11) ? 'st' : (today.getDate() % 10 === 2 && today.getDate() !== 12) ? 'nd' : (today.getDate() % 10 === 3 && today.getDate() !== 13) ? 'rd' : 'th'} ${today.toLocaleString('default', { month: 'long', year: 'numeric' })}`;
        }
        
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        calendarGrid.innerHTML = '';
        
        for (let i = 0; i < firstDay; i++) {
            calendarGrid.appendChild(document.createElement('div'));
        }
        
        for (let day = 1; day <= daysInMonth; day++) {
            const dayElement = document.createElement('div');
            dayElement.classList.add('calendar-day');
            dayElement.textContent = day;
    
            const currentDay = new Date(year, month, day);
            currentDay.setHours(0, 0, 0, 0);
            
            if (!isDateWithinBookingWindow(currentDay)) {
                dayElement.classList.add('past-date');
                dayElement.classList.add('disabled');
                
                if (currentDay < today) {
                    dayElement.title = 'Past date - not available for booking';
                } else {
                    dayElement.title = 'Date beyond 30-day booking window';
                }
            } else {
                dayElement.addEventListener('click', () => selectDate(currentDay));
            }        
            calendarGrid.appendChild(dayElement);
        }
        
        updateCalendarState();
    };
    
    renderCalendar();
    
    renderCalendar = originalRenderCalendar;
    selectedDate = oldSelectedDate;
    
    console.log("Month after complete navigation:", currentDate.toLocaleString('default', { month: 'long', year: 'numeric' }));
};

nextMonthButton.onclick = function() {
    const targetMonth = currentDate.getMonth() + 1;
    const targetYear = currentDate.getFullYear() + (targetMonth > 11 ? 1 : 0);
    const normalizedTargetMonth = targetMonth > 11 ? 0 : targetMonth;
    
    currentDate = new Date(targetYear, normalizedTargetMonth, 1);
    
    const hadSelectedDate = !!selectedDate;
    const oldSelectedDate = selectedDate;
    selectedDate = null;
    

    const originalRenderCalendar = renderCalendar;

    renderCalendar();
    
    renderCalendar = originalRenderCalendar;
    selectedDate = oldSelectedDate;
    
    console.log("Month after complete navigation:", currentDate.toLocaleString('default', { month: 'long', year: 'numeric' }));
};
        renderCalendar();
        
    } catch (error) {
        console.error('Error initializing net booking:', error);
    }
}

// Run initialization when the document is fully loaded
document.addEventListener('DOMContentLoaded', () => {
    addUserIdMeta();
    initializeNetBooking();
});