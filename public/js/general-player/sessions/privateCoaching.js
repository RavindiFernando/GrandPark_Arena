// Calendar and Booking System
const venueSelect = document.getElementById('venue-select');
const calendarGrid = document.getElementById('calendar-grid');
const timeSlots = document.getElementById('time-slots');
const currentMonthElement = document.getElementById('current-month');
const prevMonthButton = document.getElementById('prev-month');
const nextMonthButton = document.getElementById('next-month');
const currentDateElement = document.querySelector('.current-date');
const currentMonthYearElement = document.querySelector('.current-monthyear');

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

let currentDate = new Date();
let selectedDate = null;
let bookingData = [];
let selectedBookings = [];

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

// Utility function to normalize time strings (remove seconds if present)
function normalizeTime(timeString) {
    if (!timeString) return '';
    
    // If the time includes seconds (HH:MM:SS format)
    if (timeString.split(':').length > 2) {
        const parts = timeString.split(':');
        return `${parts[0]}:${parts[1]}`;
    }
    
    return timeString;
}

async function initializePrivateCoaching() {
    bookingData = await fetchPrivateCoachingData();
    renderCalendar();
    // Initially hide the payment section
    document.getElementById('payment-section').style.display = 'none';
    const requestButton = document.getElementById('request-button');
    requestButton.disabled = true;
    addBookedSlotsIndicators();
}


async function fetchCoachAvailability(coachId, date) {
    try {
        // Skip if no coach selected
        if (!coachId || coachId === "0" || coachId === "") {
            console.log('No coach selected, skipping availability fetch');
            return [];
        }
        
        const formattedDate = typeof date === 'string' ? date : formatDate(date);
        
        console.log(`Fetching availability for coach ${coachId} on ${formattedDate}`);
        
        // Using PrivateCoaching controller instead of Coach controller
        const response = await fetch(`/GPA-FrontEnd/privateCoaching/getCoachAvailability?coachId=${coachId}&date=${formattedDate}`);
        if (!response.ok) throw new Error('Failed to fetch coach availability');
        
        const data = await response.json();
        console.log('Coach availability data:', data);
        return data;
    } catch (error) {
        console.error('Error fetching coach availability:', error);
        return [];
    }
}


// Fetch booking data from server
async function fetchPrivateCoachingData() {
    try {
        const venue = venueSelect.value;
        const response = await fetch(`/GPA-FrontEnd/privateCoaching/getBookedSlots?venue=${venue}`);
        if (!response.ok) throw new Error('Failed to fetch data');
        const data = await response.json();
        console.log('Fetched booked slots for venue:', venue, data);
        return data;
    } catch (error) {
        console.error('Error fetching data:', error);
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

        const currentDay = new Date(year, month, day);
        currentDay.setHours(0, 0, 0, 0);

        // Check if the date is outside the booking window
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
    
    // Select the current date at the beginning
    if (!selectedDate) {
        selectDate(today);
    } else if (!isDateWithinBookingWindow(selectedDate)) {
        // If the previously selected date is no longer valid, select today
        selectDate(today);
    }

    updateCalendarState();
}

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
    
    updateCalendarState();
}

// Date utility functions
function formatDate(date) {
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
}

// Utility function to check if a slot is available
async function isSlotAvailable(date, timeSlot, bookedSlots, venue) {
    const [slotStart, slotEnd] = timeSlot.split(' - ');
    
    // Convert all times to minutes for easier comparison
    const getMinutes = (timeStr) => {
        const [hours, minutes] = timeStr.split(':').map(Number);
        return hours * 60 + minutes;
    };

    const slotStartMins = getMinutes(slotStart);
    const slotEndMins = getMinutes(slotEnd);

    const isOverlapping = bookedSlots.some(booking => {
        // Only consider bookings for the selected venue
        if (booking.venue !== venue) {
            return false;
        }
        
        // For private coaching, we might need to extract time from timeSlots field
        let bookingStartTime, bookingEndTime;
        
        if (booking.startTime && booking.endTime) {
            bookingStartTime = booking.startTime;
            bookingEndTime = booking.endTime;
        } else if (booking.timeSlots) {
            const [bookingStart, bookingEnd] = booking.timeSlots.split(' - ');
            bookingStartTime = bookingStart;
            bookingEndTime = bookingEnd;
        } else {
            return false; // Skip if no valid time data
        }
        
        const bookingStartMins = getMinutes(bookingStartTime);
        const bookingEndMins = getMinutes(bookingEndTime);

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
    
    // Create a date object for 24 hours from now
    const twentyFourHoursFromNow = new Date();
    twentyFourHoursFromNow.setHours(now.getHours() + 24);
    
    // Compare with time 24 hours from now (instead of current time)
    return selectedDateTime < twentyFourHoursFromNow;
}

async function updateCalendarState() {
    const venue = venueSelect.value;
    const coachId = document.getElementById('coach-select').value;
    const bookedSlots = await fetchPrivateCoachingData();
    const dayElements = calendarGrid.querySelectorAll('.calendar-day');

    // Only fetch availability calendar data if a coach is selected
    let monthAvailability = [];
    if (coachId && coachId !== "0" && coachId !== "") {
        try {
            // Get the first and last day of the current month
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            
            const fromDate = formatDate(firstDay);
            const toDate = formatDate(lastDay);
            
            // Using PrivateCoaching controller instead of Coach controller
            const response = await fetch(`/GPA-FrontEnd/privateCoaching/getMonthlyAvailability?coachId=${coachId}&fromDate=${fromDate}&toDate=${toDate}`);
            if (response.ok) {
                monthAvailability = await response.json();
                console.log('Monthly availability:', monthAvailability);
            }
        } catch (error) {
            console.error('Error fetching monthly availability:', error);
        }
    }

    dayElements.forEach(async dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            
            // Filter sessions by date AND venue
            const dateSessions = bookedSlots.filter(session => 
                session.date === dateString && session.venue === venue
            );

            // Check if coach has any availability on this day
            let hasCoachAvailability = true; // Default to true if no coach selected
            
            if (coachId && coachId !== "0" && coachId !== "") {
                // Check if there's any availability for this coach on this date
                hasCoachAvailability = monthAvailability.some(a => 
                    a.date === dateString && a.coachId === coachId
                );
            }

            // Check if date is outside the booking window
            const isOutsideBookingWindow = !isDateWithinBookingWindow(date);
            const isFullyBooked = dateSessions.length === allTimeSlots.length;
            
            // Disable dates that are outside booking window, fully booked, or where coach isn't available
            dayElement.classList.toggle('disabled', isOutsideBookingWindow || isFullyBooked || !hasCoachAvailability);
            
            // Apply past-date class to dates outside booking window
            dayElement.classList.toggle('past-date', isOutsideBookingWindow);
            
            // Mark days as unavailable if coach has no availability
            if (!hasCoachAvailability && coachId && coachId !== "0" && coachId !== "") {
                dayElement.classList.add('unavailable-date');
                dayElement.title = 'Coach is not available on this date';
            } else {
                dayElement.classList.remove('unavailable-date');
                dayElement.removeAttribute('title');
            }
            
            // Highlight selected date
            dayElement.classList.toggle('selected', selectedDate && 
                date.toDateString() === selectedDate.toDateString());
            
            // Mark days as fully or partially booked
            if (isFullyBooked) {
                dayElement.classList.add('fully-booked');
                dayElement.title = 'All slots are booked';
            } else if (dateSessions.length > 0) {
                dayElement.classList.add('partially-booked');
            }
        }
    });

    // If a date is selected, update time slots
    if (selectedDate) {
        renderTimeSlots(bookedSlots);
    }
}

function addBookedSlotsIndicators() {
    // This is now handled in updateCalendarState to be consistent with net booking
    updateCalendarState();
}

// Final fixed renderTimeSlots function with exact time comparison
async function renderTimeSlots(bookedSlots) {
    timeSlots.innerHTML = '';

    if (!selectedDate) {
        console.log('No date selected, cannot render time slots');
        return;
    }

    const venue = venueSelect.value;
    const dateString = formatDate(selectedDate);
    const coachSelect = document.getElementById('coach-select');
    const coachId = coachSelect.value;
    
    console.log('Rendering time slots for date:', dateString, 'venue:', venue, 'coach:', coachId);

    // Get available time slots for the coach if selected
    let availableStartTimes = [];
    if (coachId && coachId !== "0" && coachId !== "") {
        try {
            const response = await fetch(`/GPA-FrontEnd/privateCoaching/getCoachAvailability?coachId=${coachId}&date=${dateString}`);
            if (response.ok) {
                const data = await response.json();
                console.log('Coach availability data:', data);
                
                // Extract just the start times for easier comparison, and normalize them
                availableStartTimes = data.map(slot => {
                    // Some databases might return times with seconds, so we'll normalize by removing seconds
                    const timeParts = slot.startTime.split(':');
                    return `${timeParts[0]}:${timeParts[1]}`;
                });
                console.log('Available start times (normalized):', availableStartTimes);
            } else {
                console.error('Failed to fetch coach availability:', response.status);
            }
        } catch (error) {
            console.error('Error fetching coach availability:', error);
        }
    }

    // Create a time slot button for each time slot in the allTimeSlots array
    allTimeSlots.forEach(slot => {
        const slotButton = document.createElement('button');
        slotButton.classList.add('time-slot');
        slotButton.textContent = slot;
        
        // Extract and normalize the start time from the slot (format: "HH:MM - HH:MM")
        const slotStart = slot.split(' - ')[0];
        
        console.log(`Processing slot: ${slot}, start time: ${slotStart}`);
        
        // Check if this slot is in the past
        const isPast = isDateTimePast(selectedDate, slot);
        
        // Check if this venue is already booked for this slot
        const isVenueBooked = bookedSlots.some(booking => {
            // Normalize booking start time if it has seconds
            let bookingStart = booking.startTime;
            if (bookingStart && bookingStart.split(':').length > 2) {
                const parts = bookingStart.split(':');
                bookingStart = `${parts[0]}:${parts[1]}`;
            }
            
            return booking.date === dateString && 
                   booking.venue === venue &&
                   bookingStart === slotStart;
        });
        
        // If a coach is selected, check if this slot's start time matches any available start time
        let isAvailableForCoach = true;
        
        if (coachId && coachId !== "0" && coachId !== "") {
            isAvailableForCoach = availableStartTimes.includes(slotStart);
            console.log(`Slot ${slotStart} available for coach: ${isAvailableForCoach}`);
        }
        
        // Check if this slot is already in our selected bookings
        const isSelected = selectedBookings.some(booking => 
            booking.date === dateString && 
            booking.timeSlot === slot && 
            booking.venue === venue
        );

        // Apply appropriate classes and event handlers
        if (isSelected) {
            slotButton.classList.add('selected-slot');
            slotButton.disabled = true;
            // Use both regular title and custom data attribute
            slotButton.title = 'You have selected this time slot';
            slotButton.setAttribute('data-tooltip', 'You have selected this time slot');
        } else if (isPast) {
            slotButton.classList.add('disabled', 'past-slot');
            slotButton.disabled = true;
            // Use both regular title and custom data attribute
            slotButton.title = 'Bookings require 24-hour advance notice';
            slotButton.setAttribute('data-tooltip', 'Bookings require 24-hour advance notice');
        } else if (isVenueBooked) {
            slotButton.classList.add('disabled', 'booked-slot');
            slotButton.disabled = true;
            // Use both regular title and custom data attribute
            slotButton.title = 'This venue is already booked for this time slot';
            slotButton.setAttribute('data-tooltip', 'This venue is already booked for this time slot');
        } else if (!isAvailableForCoach) {
            slotButton.classList.add('disabled', 'unavailable-slot');
            slotButton.disabled = true;
            // Use both regular title and custom data attribute
            slotButton.title = 'Coach is not available during this time slot';
            slotButton.setAttribute('data-tooltip', 'Coach is not available during this time slot');
        } else {
            slotButton.addEventListener('click', () => handleSlotSelection(slot));
            
        }

        timeSlots.appendChild(slotButton);
    });
    
    console.log('Time slots rendered:', timeSlots.children.length);
}
// Booking functionality
function updateBookingPrice() {
    const coachSelect = document.getElementById('coach-select');
    const selectedOption = coachSelect.options[coachSelect.selectedIndex];
    const chargePerHour = parseFloat(selectedOption.getAttribute('data-rate'));
    
    return chargePerHour;
}

function handleSlotSelection(slot) {
    const coachSelect = document.getElementById('coach-select');
    const coachId = coachSelect.value;
    
    // Check if a coach is selected
    if (coachId === "" || coachId === "0") {
        showCustomAlert('Please select a coach before booking a time slot.');
        return;
    }
    
    // Check if venue is selected
    if (venueSelect.value === "" || venueSelect.value === "0") {
        showCustomAlert('Please select a venue before booking a time slot.');
        return;
    }
    
    // Double-check the date is still within the booking window
    if (!isDateWithinBookingWindow(selectedDate)) {
        showCustomAlert('You can only book slots within the next 30 days.');
        return;
    }

    // Double-check the slot isn't within 24 hours
    if (isDateTimePast(selectedDate, slot)) {
        showCustomAlert('Bookings require at least 24-hour advance notice.');
        return;
    }
    
    const selectedDateFormatted = formatDate(selectedDate);
    const selectedCoach = coachSelect.options[coachSelect.selectedIndex].text;
    const chargePerHour = updateBookingPrice();

    // Extract the start time from the slot (format: "HH:MM - HH:MM")
    const slotStart = slot.split(' - ')[0];
    console.log(`Selected slot: ${slot}, start time: ${slotStart}`);
    
    // Check if the slot is already selected
    const isDuplicate = selectedBookings.some(booking => 
        booking.date === selectedDateFormatted && 
        booking.timeSlot === slot && 
        booking.venue === venueSelect.value
    );

    if (isDuplicate) {
        showCustomAlert('This time slot is already selected.');
        return;
    }
    
    // Since the slot was clickable, it should be available
    // If we're seeing issues, let's just double-check with the server
    fetch(`/GPA-FrontEnd/privateCoaching/getCoachAvailability?coachId=${coachId}&date=${selectedDateFormatted}`)
        .then(response => response.json())
        .then(data => {
            console.log('Availability data for final check:', data);
            
            // Simple check - does the slot start time match any available start time?
            const isAvailable = data.some(item => {
                // Normalize the time from the server
                const availStartTime = normalizeTime(item.startTime);
                const matches = availStartTime === slotStart;
                
                console.log(`Comparing ${slotStart} with ${availStartTime}: ${matches ? 'MATCH' : 'no match'}`);
                return matches;
            });
            
            if (!isAvailable) {
                console.log(`Slot ${slotStart} is not available despite being clickable. UI/server mismatch.`);
                showCustomAlert('This coach is not available for the selected time slot.');
                return;
            }
            
            // If we get here, the slot is available - add the booking
            const selectedBooking = {
                date: selectedDateFormatted,
                timeSlot: slot,
                venue: venueSelect.value,
                coach: selectedCoach,
                coachId: coachId,
                price: chargePerHour
            };
            
            console.log('Adding booking:', selectedBooking);
            selectedBookings.push(selectedBooking);
            
            // Highlight the selected time slot and make it non-clickable
            const slotButtons = document.querySelectorAll('.time-slot');
            slotButtons.forEach(button => {
                if (button.textContent === slot) {
                    button.classList.add('selected-slot');
                    button.disabled = true;
                    // Remove the click event listener to prevent any accidental clicks
                    button.replaceWith(button.cloneNode(true));
                }
            });
            
            updateBookingDetails();
        })
        .catch(error => {
            console.error('Error checking availability:', error);
            showCustomAlert('Error verifying availability. Please try again.');
        });
}

document.getElementById('coach-select').addEventListener('change', async (event) => {
    const coachId = event.target.value;
    
    // Display coach details
    if (typeof displayCoachDetails === 'function') {
        displayCoachDetails(coachId);
    }

    updateBookingPrice();

    await updateCalendarState();

    /* if (selectedDate) {
        const bookedSlots = await fetchPrivateCoachingData();
        await renderTimeSlots(bookedSlots);
    } */
});

function updateBookingDetails() {
    const bookingDetailsList = document.getElementById('booking-details-list');
    bookingDetailsList.innerHTML = '';
    const requestButton = document.getElementById('request-button');

    if (selectedBookings.length === 0) {
        bookingDetailsList.innerHTML = '<li>No sessions booked</li>';
        requestButton.disabled = true;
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
                    <div class="booking-detail-item">
                        <i class="fas fa-user icon"></i>
                        <span>${booking.coach}</span>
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
        requestButton.disabled = false;
    }
    updateTotalPrice();
}

function removeBooking(index) {
    const removedBooking = selectedBookings[index];
    selectedBookings.splice(index, 1);
    
    // Re-render the time slots to restore clickability of the removed slot
    if (removedBooking && selectedDate && 
        formatDate(selectedDate) === removedBooking.date) {
        // If we're currently viewing the date that had the removed booking,
        // fetch the booked slots and re-render the time slots
        const venue = venueSelect.value;
        if (venue === removedBooking.venue) {
            fetchPrivateCoachingData().then(bookedSlots => {
                renderTimeSlots(bookedSlots);
            });
        }
    }
    
    updateBookingDetails();
}

function updateTotalPrice() {
    const totalPriceElement = document.getElementById('total-price-value');
    const totalPrice = selectedBookings.reduce((total, booking) => total + booking.price, 0);
    totalPriceElement.textContent = `Rs. ${totalPrice.toFixed(2)}`;

    const requestButton = document.getElementById('request-button');
    requestButton.disabled = selectedBookings.length === 0;
}

// Event listeners
prevMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
});

nextMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
});

venueSelect.addEventListener('change', () => {
    updateCalendarState();
    // No need to call addBookedSlotsIndicators() as it's now included in updateCalendarState
});

document.getElementById('request-button').addEventListener('click', () => {
    if (selectedBookings.length === 0) {
        showCustomAlert('Please select at least one booking to continue.');
        return;
    }
    
    const requestModal = document.getElementById('requestModal');
    const requestBookingDetails = document.getElementById('request-booking-details');
    requestBookingDetails.innerHTML = ''; // Clear any previous details

    // Populate the booking details
    selectedBookings.forEach(booking => {
        const bookingItem = document.createElement('div');
        bookingItem.classList.add('booking-detail-item');
        bookingItem.innerHTML = `
            <i class="fas fa-calendar-day"></i><span>${booking.date}</span>
            <i class="fas fa-clock"></i><span>${booking.timeSlot}</span>
            <i class="fas fa-map-marker-alt"></i><span>${booking.venue}</span>
            <i class="fas fa-user"></i><span>${booking.coach}</span>
            <span style="margin-left: auto; font-weight: 600;">Rs. ${booking.price}</span>
        `;
        requestBookingDetails.appendChild(bookingItem);
    });

    // Show the confirmation modal
    requestModal.style.display = 'flex';
});

// Add this code before your fetch call in the confirmYes event handler
document.getElementById('confirmYes').addEventListener('click', () => {
    const requestModal = document.getElementById('requestModal');
    requestModal.style.display = 'none';

    const bookingDetails = selectedBookings.map(booking => {
        const [startTime, endTime] = booking.timeSlot.split(' - ');
        return {
            playerId: userId,
            coachId: booking.coachId,
            date: booking.date,
            startTime: startTime,
            endTime: endTime,
            venue: booking.venue,
            status: "Upcoming", 
            type: "Private Coaching", 
            totalAmount: booking.price,
            amountPaid: booking.price
        };
    });

    // DEBUGGING: Log the details of all bookings being sent
    console.log('------- BOOKING DETAILS BEING SENT TO SERVER -------');
    console.log('Total bookings:', bookingDetails.length);
    bookingDetails.forEach((booking, index) => {
        console.log(`Booking ${index + 1}:`, JSON.stringify(booking, null, 2));
    });
    console.log('----------------------------------------------------');

    // Send data to the server to create Stripe checkout session
    fetch('/GPA-FrontEnd/sessionPayment/createCheckoutSession', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ bookings: bookingDetails })
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Server response:', data);
        if (data.success) {
            // Log before redirect
            console.log('Redirecting to Stripe:', data.url);
            window.location.href = data.url;
        } else {
            console.error('Payment processing failed:', data.message);
            showCustomAlert('Failed to process payment: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showCustomAlert('An error occurred while processing payment. Please try again later.');
    });
});

// Handle the 'No' button in the confirmation modal
document.getElementById('confirmNo').addEventListener('click', () => {
    const requestModal = document.getElementById('requestModal');
    requestModal.style.display = 'none'; // Hide the confirmation modal
});

// Handle the 'OK' button in the message modal
document.getElementById('modalOkButton').addEventListener('click', () => {
    const messageModal = document.getElementById('messageModal');
    messageModal.style.display = 'none'; // Hide the message modal

    // Redirect to the player sessions page
    location.reload();
});

// Initialize the application
initializePrivateCoaching();