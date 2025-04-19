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

// Constants
/* const NET_BOOKING_PRICE = 1500; // Rs. 1500 per slot */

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
        if (!venue) {
            console.log('No venue selected, returning empty booking data');
            return [];
        }
        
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
    return fetchBookedSlots(venueSelect.value);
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
    const venue = venueSelect.value;
    // Render time slots regardless of whether a venue is selected
    renderTimeSlots(venue ? bookingData : []);
    
    updateCalendarState();
}

// Format date helper
function formatDate(date) {
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
}

// Utility functions for checking slot availability
async function isSlotAvailable(date, timeSlot, bookedSlots, venue) {
    // If no venue is selected, all slots are "available" but will show warning on click
    if (!venue) return true;
    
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
    const venue = venueSelect.value;
    const bookedSlots = venue ? await fetchBookedSlots(venue) : [];
    const dayElements = document.querySelectorAll('.calendar-day');

    dayElements.forEach(async dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            
            // Filter sessions by date AND venue
            const dateSessions = bookedSlots.filter(session => 
                session.date === dateString && session.venue === venue
            );

            // Count available slots for this day - if no venue selected, all slots are technically "available"
            let availableSlotCount = venue ? 0 : allTimeSlots.length;
            if (venue) {
                for (const slot of allTimeSlots) {
                    if (await isSlotAvailable(dateString, slot, bookedSlots, venue) && 
                        !isDateTimePast(date, slot)) {
                        availableSlotCount++;
                    }
                }
            }

            // Check both if it's outside the booking window and if all slots are booked
            const isOutsideBookingWindow = !isDateWithinBookingWindow(date);
            const isFullyBooked = venue && availableSlotCount === 0;
            
            // Apply appropriate classes
            dayElement.classList.toggle('disabled', isOutsideBookingWindow || isFullyBooked);
            dayElement.classList.toggle('past-date', isOutsideBookingWindow);
            
            // Mark days as fully or partially booked
            dayElement.classList.remove('fully-booked', 'partially-booked');
            if (isFullyBooked && !isOutsideBookingWindow) {
                dayElement.classList.add('fully-booked');
                dayElement.title = 'All slots are booked';
            } else if (dateSessions.length > 0 && !isOutsideBookingWindow) {
                dayElement.classList.add('partially-booked');
            }
            
            // Highlight selected date
            dayElement.classList.toggle('selected', selectedDate && 
                date.toDateString() === selectedDate.toDateString());
        }
    });

    // Render time slots even if no venue is selected
    if (selectedDate) {
        renderTimeSlots(bookedSlots);
    }
}

// Render time slots for the selected day
async function renderTimeSlots(bookedSlots) {
    timeSlots.innerHTML = '';

    if (!selectedDate) {
        console.log('No date selected, cannot render time slots');
        return;
    }

    const venue = venueSelect.value;
    const dateString = formatDate(selectedDate);

    for (const slot of allTimeSlots) {
        const slotButton = document.createElement('button');
        slotButton.classList.add('time-slot');
        slotButton.textContent = slot;

        // Check if time is in the past
        const isPast = isDateTimePast(selectedDate, slot);

        // Check if this slot is already in selectedBookings
        const isSelected = selectedBookings.some(booking => 
            booking.date === dateString && 
            booking.timeSlot === slot && 
            booking.venue === venue
        );

        // If a venue is selected, check availability
        let isAvailable = true;
        if (venue) {
            isAvailable = await isSlotAvailable(dateString, slot, bookedSlots, venue);
        }

        if (isSelected) {
            slotButton.classList.add('selected-slot');
            slotButton.disabled = true; // Make selected slots non-clickable
        } else if (isPast) {
            slotButton.classList.add('disabled', 'past-slot');
            slotButton.disabled = true;
            slotButton.title = 'This time slot is in the past';
        } else if (venue && !isAvailable) {
            slotButton.classList.add('disabled', 'booked-slot');
            slotButton.disabled = true;
            
            // Add tooltip to show what type of session has booked this slot
            const bookingType = bookedSlots.find(booking => {
                const [slotStart] = slot.split(' - ');
                return booking.date === dateString && 
                       booking.startTime === slotStart && 
                       booking.venue === venue;  // Add venue check
            })?.sessionType || 'Booked';
            
            slotButton.title = `${bookingType.charAt(0).toUpperCase() + bookingType.slice(1)} Session`;
        } else {
            // Clickable slot - handle selection, but check for venue first
            slotButton.addEventListener('click', () => {
                if (!venue) {
                    showCustomAlert('Please select a net first before booking a time slot.');
                } else {
                    handleSlotSelection(slot);
                }
            });
        }

        timeSlots.appendChild(slotButton);
    }
}

// Update the handleSlotSelection function to get the price from the venue select option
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

    const venueSelect = document.getElementById('venue-select');
    const venue = venueSelect.value;
    if (!venue) {
        console.error('No venue selected');
        showCustomAlert('Please select a net first before booking a time slot.');
        return;
    }

    // Get the selected option element
    const selectedOption = venueSelect.options[venueSelect.selectedIndex];
    
    // Get the price from the data-price attribute, or use default if not available
    let netPrice = parseFloat(selectedOption.getAttribute('data-price'));
    
    // If price is not available or not a valid number, use the default price
    if (isNaN(netPrice) || netPrice <= 0) {
        console.log('Using default NET_BOOKING_PRICE as venue price is not available or invalid');
        netPrice = NET_BOOKING_PRICE;
    } else {
        console.log(`Using venue specific price: Rs. ${netPrice}`);
    }

    const selectedDateFormatted = formatDate(selectedDate);
    console.log('Formatted date:', selectedDateFormatted);

    const selectedBooking = {
        date: selectedDateFormatted,
        timeSlot: slot,
        venue: venue,
        price: netPrice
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
    console.log('Updating booking details...');
    const bookingDetailsList = document.getElementById('booking-details-list');
    if (!bookingDetailsList) {
        console.error('booking-details-list element not found');
        return;
    }
    
    bookingDetailsList.innerHTML = '';
    
    // Find the appropriate button - could be either request-button or continue-button
    const requestButton = document.getElementById('request-button') || document.getElementById('continue-button');
    if (!requestButton) {
        console.error('Neither request-button nor continue-button found');
        return;
    }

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

// Remove a booking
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
            fetchBookedSlots(venue).then(bookedSlots => {
                renderTimeSlots(bookedSlots);
            });
        } else {
            // If no venue selected or different venue, still re-render
            renderTimeSlots([]);
        }
    }
    
    updateBookingDetails();
}

// Update the total price display
function updateTotalPrice() {
    const totalPriceElement = document.getElementById('total-price-value');
    if (!totalPriceElement) {
        console.error('total-price-value element not found');
        return;
    }
    
    const totalPrice = selectedBookings.reduce((total, booking) => total + booking.price, 0);
    totalPriceElement.textContent = `Rs. ${totalPrice.toFixed(2)}`;

    // Find the appropriate button
    const requestButton = document.getElementById('request-button') || document.getElementById('continue-button');
    if (requestButton) {
        requestButton.disabled = selectedBookings.length === 0;
    }
}

// Setup event listeners
function setupEventListeners() {
    console.log('Setting up event listeners...');
    
    // Continue/Request button event listener
    const requestButton = document.getElementById('request-button') || document.getElementById('continue-button');
    if (requestButton) {
        console.log('Found request/continue button:', requestButton.id);
        requestButton.addEventListener('click', () => {
            console.log('Request/continue button clicked');
            if (selectedBookings.length === 0) {
                showCustomAlert('Please select at least one booking to continue.');
                return;
            }
            
            const requestModal = document.getElementById('requestModal');
            if (!requestModal) {
                console.error('requestModal element not found');
                return;
            }
            
            const requestBookingDetails = document.getElementById('request-booking-details');
            if (!requestBookingDetails) {
                console.error('request-booking-details element not found');
                return;
            }
            
            requestBookingDetails.innerHTML = ''; // Clear any previous details

            // Populate the booking details
            selectedBookings.forEach(booking => {
                const bookingItem = document.createElement('div');
                bookingItem.classList.add('booking-detail-item');
                bookingItem.innerHTML = `
                    <i class="fas fa-calendar-day"></i><span>${booking.date}</span>
                    <i class="fas fa-clock"></i><span>${booking.timeSlot}</span>
                    <i class="fas fa-map-marker-alt"></i><span>${booking.venue}</span>
                    <span style="margin-left: auto; font-weight: 600;">Rs. ${booking.price}</span>
                `;
                requestBookingDetails.appendChild(bookingItem);
            });

            // Show the confirmation modal
            requestModal.style.display = 'flex';
        });
    } else {
        console.error('No request/continue button found');
    }

    // Confirm Yes button
    const confirmYesButton = document.getElementById('confirmYes');
    if (confirmYesButton) {
        confirmYesButton.addEventListener('click', () => {
            console.log('Confirm Yes clicked');
            const requestModal = document.getElementById('requestModal');
            requestModal.style.display = 'none';

            const bookingDetails = selectedBookings.map(booking => {
                const [startTime, endTime] = booking.timeSlot.split(' - ');
                return {
                    playerId: userId,
                    date: booking.date,
                    startTime: startTime,
                    endTime: endTime,
                    venue: booking.venue,
                    status: "Upcoming", 
                    type: "Net Booking", 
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
            fetch('/GPA-FrontEnd/netPayment/createCheckoutSession', {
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
    }

    // Confirm No button
    const confirmNoButton = document.getElementById('confirmNo');
    if (confirmNoButton) {
        confirmNoButton.addEventListener('click', () => {
            console.log('Confirm No clicked');
            const requestModal = document.getElementById('requestModal');
            requestModal.style.display = 'none'; // Hide the confirmation modal
        });
    }

    
    // Month navigation buttons - use a more robust approach to avoid multiple listeners
if (prevMonthButton) {
    // Remove all existing click event listeners
    const prevClone = prevMonthButton.cloneNode(true);
    if (prevMonthButton.parentNode) {
        prevMonthButton.parentNode.replaceChild(prevClone, prevMonthButton);
    }
    
    // Add the event listener to the new button
    prevClone.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        console.log(`Navigating to previous month: ${currentDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`);
        renderCalendar();
    });
}

if (nextMonthButton) {
    // Remove all existing click event listeners
    const nextClone = nextMonthButton.cloneNode(true);
    if (nextMonthButton.parentNode) {
        nextMonthButton.parentNode.replaceChild(nextClone, nextMonthButton);
    }
    
    // Add the event listener to the new button
    nextClone.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        console.log(`Navigating to next month: ${currentDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`);
        renderCalendar();
    });
}

    // Venue selection change
    // Update the venueSelect change event handler
if (venueSelect) {
    venueSelect.addEventListener('change', async () => {
        const venue = venueSelect.value;
        
        // Log the selected venue and its price
        const selectedOption = venueSelect.options[venueSelect.selectedIndex];
        const venuePrice = parseFloat(selectedOption.getAttribute('data-price'));
        
        if (!isNaN(venuePrice) && venuePrice > 0) {
            console.log(`Selected venue: ${venue}, Price: Rs. ${venuePrice}`);
        } else {
            console.log(`Selected venue: ${venue}, Using default price: Rs. ${NET_BOOKING_PRICE}`);
        }
        
        // Fetch booking data for the selected venue
        bookingData = await fetchNetBookingData();
        
        // Update calendar and time slots
        renderCalendar();
        
        // If a date is already selected, update the time slots
        if (selectedDate) {
            renderTimeSlots(venue ? bookingData : []);
        }
        
        // Update any existing bookings for this venue with the correct price
        if (selectedBookings.length > 0) {
            let priceUpdated = false;
            
            // Only update prices for bookings of the newly selected venue
            selectedBookings.forEach(booking => {
                if (booking.venue === venue) {
                    const oldPrice = booking.price;
                    booking.price = !isNaN(venuePrice) && venuePrice > 0 ? venuePrice : NET_BOOKING_PRICE;
                    
                    if (oldPrice !== booking.price) {
                        priceUpdated = true;
                    }
                }
            });
            
            // If any prices were updated, refresh the booking details display
            if (priceUpdated) {
                updateBookingDetails();
            }
        }
    });
}
}

// Initialize the net booking system
async function initializeNetBooking() {
    try {
        console.log('Initializing net booking system...');
        
        // Setup all event listeners
        setupEventListeners();
        
        // Initially render the calendar
        renderCalendar();
        
        // Find the appropriate button to initially disable
        const requestButton = document.getElementById('request-button') || document.getElementById('continue-button');
        if (requestButton) {
            requestButton.disabled = true;
        }
        
        console.log('Net booking system initialized successfully');
    } catch (error) {
        console.error('Error initializing net booking:', error);
    }
}

// Make sure the function is called when the document is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded, initializing net booking...');
    initializeNetBooking();
});